/**
 * TIKETIN Offline-Ready QR Code SVG Generator (ISO/IEC 18004 Byte Mode, Version 2 - 25x25, ECC Level M)
 * Menghasilkan QR Code valid yang dapat dipindai oleh kamera smartphone tanpa ketergantungan CDN eksternal.
 */
(function (global) {
  'use strict';

  // GF(256) exp/log tables for QR Reed-Solomon (primitive poly 0x11d)
  const EXP = new Uint8Array(512);
  const LOG = new Uint8Array(256);
  (function initGF() {
    let x = 1;
    for (let i = 0; i < 255; i++) {
      EXP[i] = x;
      LOG[x] = i;
      x <<= 1;
      if (x & 0x100) x ^= 0x11d;
    }
    for (let i = 255; i < 512; i++) EXP[i] = EXP[i - 255];
  })();

  function gfMul(a, b) {
    if (a === 0 || b === 0) return 0;
    return EXP[LOG[a] + LOG[b]];
  }

  function rsGeneratorPoly(degree) {
    let poly = [1];
    for (let i = 0; i < degree; i++) {
      const next = new Array(poly.length + 1).fill(0);
      for (let j = 0; j < poly.length; j++) {
        next[j] ^= poly[j];
        next[j + 1] ^= gfMul(poly[j], EXP[i]);
      }
      poly = next;
    }
    return poly;
  }

  function rsCompute(data, ecCount) {
    const gen = rsGeneratorPoly(ecCount);
    const res = new Uint8Array(data.length + ecCount);
    res.set(data);
    for (let i = 0; i < data.length; i++) {
      const factor = res[i];
      if (factor !== 0) {
        for (let j = 0; j < gen.length; j++) {
          res[i + j] ^= gfMul(gen[j], factor);
        }
      }
    }
    return res.slice(data.length);
  }

  // Version 2-M: size 25x25, 28 data codewords, 16 EC codewords, supports up to 26 bytes
  // Version 3-M: size 29x29, 44 data codewords, 26 EC codewords, supports up to 42 bytes
  function createQRMatrix(text) {
    const bytes = Array.from(new TextEncoder().encode(text));
    const useV3 = bytes.length > 26;
    const version = useV3 ? 3 : 2;
    const size = version * 4 + 17; // 25 or 29
    const dataCap = useV3 ? 44 : 28;
    const ecCount = useV3 ? 26 : 16;
    const payload = bytes.slice(0, dataCap - 2);

    // Encode bit stream: Mode 0100 (Byte), Char Count (8 bits), Data, Terminator, Pad
    const bits = [];
    const pushBits = (val, len) => {
      for (let i = len - 1; i >= 0; i--) bits.push((val >>> i) & 1);
    };
    pushBits(0b0100, 4);
    pushBits(payload.length, 8);
    for (const b of payload) pushBits(b, 8);
    for (let i = 0; i < 4 && bits.length < dataCap * 8; i++) bits.push(0);
    while (bits.length % 8 !== 0) bits.push(0);

    const dataBytes = [];
    for (let i = 0; i < bits.length; i += 8) {
      let byte = 0;
      for (let j = 0; j < 8; j++) byte = (byte << 1) | bits[i + j];
      dataBytes.push(byte);
    }
    const pads = [0xec, 0x11];
    let pIdx = 0;
    while (dataBytes.length < dataCap) {
      dataBytes.push(pads[pIdx % 2]);
      pIdx++;
    }

    const ecBytes = rsCompute(new Uint8Array(dataBytes), ecCount);
    const allBytes = [...dataBytes, ...ecBytes];
    const codeBits = [];
    for (const b of allBytes) {
      for (let i = 7; i >= 0; i--) codeBits.push((b >>> i) & 1);
    }

    // Matrix: null = unset, 0 = light, 1 = dark; isFunc tracks reserved function modules
    const mat = Array.from({ length: size }, () => new Uint8Array(size));
    const isFunc = Array.from({ length: size }, () => new Uint8Array(size));

    const setMod = (r, c, dark, func = true) => {
      if (r < 0 || c < 0 || r >= size || c >= size) return;
      mat[r][c] = dark ? 1 : 0;
      if (func) isFunc[r][c] = 1;
    };

    // Finder patterns + separators
    const drawFinder = (r0, c0) => {
      for (let dr = -1; dr <= 7; dr++) {
        for (let dc = -1; dc <= 7; dc++) {
          const r = r0 + dr, c = c0 + dc;
          if (r < 0 || c < 0 || r >= size || c >= size) continue;
          const inOuter = dr >= 0 && dr <= 6 && dc >= 0 && dc <= 6;
          const dark = inOuter && (
            dr === 0 || dr === 6 || dc === 0 || dc === 6 ||
            (dr >= 2 && dr <= 4 && dc >= 2 && dc <= 4)
          );
          setMod(r, c, dark, true);
        }
      }
    };
    drawFinder(0, 0);
    drawFinder(0, size - 7);
    drawFinder(size - 7, 0);

    // Alignment pattern (center at 18 for V2, 22 for V3)
    const alignPos = useV3 ? 22 : 18;
    for (let dr = -2; dr <= 2; dr++) {
      for (let dc = -2; dc <= 2; dc++) {
        const dark = Math.max(Math.abs(dr), Math.abs(dc)) !== 1;
        setMod(alignPos + dr, alignPos + dc, dark, true);
      }
    }

    // Timing patterns
    for (let i = 8; i < size - 8; i++) {
      if (!isFunc[6][i]) setMod(6, i, i % 2 === 0, true);
      if (!isFunc[i][6]) setMod(i, 6, i % 2 === 0, true);
    }

    // Reserve format info areas + dark module
    for (let i = 0; i <= 8; i++) {
      if (i !== 6) {
        isFunc[8][i] = 1;
        isFunc[i][8] = 1;
      }
    }
    for (let i = size - 8; i < size; i++) {
      isFunc[8][i] = 1;
      isFunc[i][8] = 1;
    }
    setMod(size - 8, 8, true, true);

    // Place data bits in zigzag columns
    let bitIdx = 0;
    let upward = true;
    for (let col = size - 1; col >= 1; col -= 2) {
      if (col === 6) col--;
      for (let step = 0; step < size; step++) {
        const r = upward ? (size - 1 - step) : step;
        for (let dx = 0; dx < 2; dx++) {
          const c = col - dx;
          if (!isFunc[r][c]) {
            const bit = bitIdx < codeBits.length ? codeBits[bitIdx++] : 0;
            // Apply Mask 0: (r + c) % 2 === 0
            const masked = ((r + c) % 2 === 0) ? (bit ^ 1) : bit;
            mat[r][c] = masked;
          }
        }
      }
      upward = !upward;
    }

    // Write Format Info for EC Level M (00) + Mask 0 (000) => 15-bit format string: 101010000010010 (0x5412)
    const formatBits = 0x5412;
    const getFmtBit = (i) => (formatBits >>> i) & 1;
    // Around top-left
    const tlCoords = [
      [8, 0], [8, 1], [8, 2], [8, 3], [8, 4], [8, 5], [8, 7], [8, 8],
      [7, 8], [5, 8], [4, 8], [3, 8], [2, 8], [1, 8], [0, 8],
    ];
    for (let i = 0; i < 15; i++) {
      const bit = getFmtBit(14 - i);
      mat[tlCoords[i][0]][tlCoords[i][1]] = bit;
    }
    // Split bottom-left & top-right
    for (let i = 0; i < 7; i++) {
      mat[size - 1 - i][8] = getFmtBit(14 - i);
    }
    for (let i = 0; i < 8; i++) {
      mat[8][size - 8 + i] = getFmtBit(7 - i);
    }

    return mat;
  }

  function renderQRSvg(container, text, pixelSize) {
    if (!container) return;
    const sizePx = pixelSize || 184;
    const mat = createQRMatrix(String(text || 'TIKETIN'));
    const n = mat.length;
    const quiet = 2;
    const total = n + quiet * 2;
    let paths = '';
    for (let r = 0; r < n; r++) {
      for (let c = 0; c < n; c++) {
        if (mat[r][c]) {
          paths += `M${c + quiet},${r + quiet}h1v1h-1z`;
        }
      }
    }
    container.innerHTML =
      `<svg xmlns="http://www.w3.org/2000/svg" width="${sizePx}" height="${sizePx}" viewBox="0 0 ${total} ${total}" shape-rendering="crispEdges" role="img" aria-label="QR Code ${text}">` +
      `<rect width="${total}" height="${total}" fill="#ffffff"/>` +
      `<path d="${paths}" fill="#0d1025"/>` +
      `</svg>`;
  }

  global.TiketinQR = { render: renderQRSvg };
})(window);
