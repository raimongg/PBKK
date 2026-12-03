-- ============================================================================
-- Student Registration Database Script (PostgreSQL 18)
-- Langkah 1: Buat database (jalankan saat terhubung ke database 'postgres'):
--     CREATE DATABASE student_registration_db;
-- Langkah 2: Sambungkan ke 'student_registration_db', lalu jalankan skrip ini.
-- ============================================================================

CREATE TABLE IF NOT EXISTS students
(
    student_id       INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    student_code     VARCHAR(20)  NOT NULL UNIQUE,
    full_name        VARCHAR(100) NOT NULL,
    email            VARCHAR(120) NOT NULL UNIQUE,
    phone            VARCHAR(25)  NULL,
    date_of_birth    DATE         NOT NULL,
    gender           VARCHAR(20)  NOT NULL CHECK (gender IN ('Laki-laki', 'Perempuan')),
    major            VARCHAR(80)  NOT NULL,
    address          VARCHAR(250) NULL,
    enrollment_date  DATE         NOT NULL DEFAULT CURRENT_DATE,
    status           VARCHAR(20)  NOT NULL DEFAULT 'Aktif' CHECK (status IN ('Aktif', 'Cuti', 'Lulus', 'Non-Aktif')),
    created_at       TIMESTAMP    NOT NULL DEFAULT (NOW() AT TIME ZONE 'utc'),
    updated_at       TIMESTAMP    NULL
);

CREATE INDEX IF NOT EXISTS ix_students_full_name ON students (full_name);
CREATE INDEX IF NOT EXISTS ix_students_major     ON students (major);
CREATE INDEX IF NOT EXISTS ix_students_status    ON students (status);

-- Seed data contoh (hanya diisi jika tabel masih kosong)
INSERT INTO students
    (student_code, full_name, email, phone, date_of_birth, gender, major, address, enrollment_date, status)
SELECT * FROM (VALUES
    ('5025241104', 'Andi Pratama',   'andi.pratama@kampus.ac.id',  '081234567890', DATE '2004-03-14', 'Laki-laki', 'Teknik Informatika',       'Jl. Merdeka No. 12, Jakarta',       DATE '2026-08-18', 'Aktif'),
    ('5025241237', 'Siti Rahmawati', 'siti.rahma@kampus.ac.id',    '081345678901', DATE '2005-07-22', 'Perempuan', 'Sistem Informasi',         'Jl. Sudirman No. 45, Bandung',      DATE '2026-08-18', 'Aktif'),
    ('5025241482', 'Budi Santoso',   'budi.santoso@kampus.ac.id',  '082198765432', DATE '2003-11-05', 'Laki-laki', 'Manajemen',                'Jl. Diponegoro No. 8, Surabaya',    DATE '2025-08-20', 'Cuti'),
    ('5025241619', 'Dewi Lestari',   'dewi.lestari@kampus.ac.id',  '085612349876', DATE '2004-01-30', 'Perempuan', 'Akuntansi',                'Jl. Malioboro No. 21, Yogyakarta',  DATE '2026-08-19', 'Aktif'),
    ('5025241853', 'Rizky Hidayat',  'rizky.hidayat@kampus.ac.id', '087855667788', DATE '2002-09-10', 'Laki-laki', 'Desain Komunikasi Visual', 'Jl. Gatot Subroto No. 9, Semarang', DATE '2022-08-22', 'Lulus')
) AS seed_data
WHERE NOT EXISTS (SELECT 1 FROM students);
