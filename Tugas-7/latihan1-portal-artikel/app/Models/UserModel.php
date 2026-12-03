<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'name',
        'email',
        'password',
        'role',
        'avatar',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'id'    => 'permit_empty|is_natural_no_zero',
        'name'  => 'required|min_length[3]|max_length[100]',
        'email' => 'required|valid_email|max_length[120]|is_unique[users.email,id,{id}]',
        'role'  => 'permit_empty|in_list[admin,user]',
    ];

    protected $validationMessages = [
        'name' => [
            'required'   => 'Nama lengkap wajib diisi.',
            'min_length' => 'Nama lengkap minimal 3 karakter.',
            'max_length' => 'Nama lengkap maksimal 100 karakter.',
        ],
        'email' => [
            'required'    => 'Alamat email wajib diisi.',
            'valid_email' => 'Format alamat email tidak valid.',
            'is_unique'   => 'Alamat email ini sudah terdaftar.',
        ],
    ];

    public function getUsersWithArticleCount(?string $keyword = null): array
    {
        $builder = $this->select('users.*, COUNT(articles.id) as article_count')
            ->join('articles', 'articles.user_id = users.id', 'left')
            ->groupBy('users.id')
            ->orderBy('users.created_at', 'DESC');

        if ($keyword !== null && trim($keyword) !== '') {
            $kw = trim($keyword);
            $builder->groupStart()
                ->like('users.name', $kw)
                ->orLike('users.email', $kw)
                ->groupEnd();
        }

        return $builder->findAll();
    }
}
