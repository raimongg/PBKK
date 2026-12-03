<?php

namespace App\Libraries;

use CodeIgniter\Session\Exceptions\SessionException;
use CodeIgniter\Session\Handlers\FileHandler;

/**
 * FileHandler subclass that falls back to a real write probe when PHP's
 * is_writable() returns a false negative on Windows NTFS ACLs.
 */
class SafeFileHandler extends FileHandler
{
    public function open($path, $name): bool
    {
        if (! is_dir($path) && ! mkdir($path, 0700, true)) {
            throw SessionException::forInvalidSavePath($this->savePath);
        }

        if (! is_writable($path)) {
            $probe = rtrim($path, '/\\') . DIRECTORY_SEPARATOR . '.ci_write_probe_' . getmypid();
            if (@file_put_contents($probe, '') === false) {
                throw SessionException::forWriteProtectedSavePath($this->savePath);
            }
            @unlink($probe);
        }

        $this->savePath = $path;
        $this->filePath = $this->savePath . '/' . $name . ($this->matchIP ? md5($this->ipAddress) : '');

        return true;
    }
}
