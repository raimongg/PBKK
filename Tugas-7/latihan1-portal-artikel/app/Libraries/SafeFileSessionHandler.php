<?php

namespace App\Libraries;

use CodeIgniter\Session\Exceptions\SessionException;
use CodeIgniter\Session\Handlers\FileHandler;

/**
 * Windows-safe session file handler that uses CodeIgniter's is_really_writable()
 * instead of PHP's is_writable() which can report false negatives under Windows ACLs.
 */
class SafeFileSessionHandler extends FileHandler
{
    public function open($path, $name): bool
    {
        if (! is_dir($path) && ! mkdir($path, 0700, true)) {
            throw SessionException::forInvalidSavePath($this->savePath);
        }

        if (! is_really_writable($path)) {
            throw SessionException::forWriteProtectedSavePath($this->savePath);
        }

        $this->savePath = $path;
        $this->filePath = $this->savePath . '/' . $name . ($this->matchIP ? md5($this->ipAddress) : '');

        return true;
    }
}
