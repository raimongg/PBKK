<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'name',
        'email',
        'password',
        'role',
        'member_code',
        'phone',
        'photo',
    ];

    public function findByEmail(string $email): ?array
    {
        return $this->where('email', $email)->first();
    }

    public function getMembers(?string $keyword = null, int $perPage = 8): array
    {
        $this->where('role', 'member');

        if ($keyword !== null && trim($keyword) !== '') {
            $kw = trim($keyword);
            $this->groupStart()
                ->like('name', $kw)
                ->orLike('email', $kw)
                ->orLike('member_code', $kw)
                ->orLike('phone', $kw)
                ->groupEnd();
        }

        return $this->orderBy('id', 'DESC')->paginate($perPage, 'members');
    }

    public function generateMemberCode(): string
    {
        $year  = date('Y');
        $count = $this->where('role', 'member')->countAllResults() + 1;

        do {
            $code   = sprintf('LIB-%s-%03d', $year, $count);
            $exists = $this->where('member_code', $code)->first();
            $count++;
        } while ($exists !== null);

        return $code;
    }
}
