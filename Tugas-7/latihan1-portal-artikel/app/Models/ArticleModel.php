<?php

namespace App\Models;

use CodeIgniter\Model;

class ArticleModel extends Model
{
    protected $table            = 'articles';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'category_id',
        'user_id',
        'title',
        'slug',
        'summary',
        'content',
        'thumbnail',
        'status',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'id'          => 'permit_empty|is_natural_no_zero',
        'category_id' => 'required|is_natural_no_zero',
        'title'       => 'required|min_length[5]|max_length[180]',
        'slug'        => 'required|max_length[200]|is_unique[articles.slug,id,{id}]',
        'summary'     => 'required|min_length[10]',
        'content'     => 'required|min_length[20]',
        'status'      => 'required|in_list[draft,published]',
    ];

    protected $validationMessages = [
        'category_id' => [
            'required' => 'Kategori artikel wajib dipilih.',
        ],
        'title' => [
            'required'   => 'Judul artikel wajib diisi.',
            'min_length' => 'Judul artikel minimal 5 karakter.',
            'max_length' => 'Judul artikel maksimal 180 karakter.',
        ],
        'summary' => [
            'required'   => 'Ringkasan artikel wajib diisi.',
            'min_length' => 'Ringkasan artikel minimal 10 karakter.',
        ],
        'content' => [
            'required'   => 'Isi konten artikel wajib diisi.',
            'min_length' => 'Isi konten artikel minimal 20 karakter.',
        ],
        'status' => [
            'required' => 'Status publikasi wajib dipilih.',
            'in_list'  => 'Status harus bernilai draft atau published.',
        ],
    ];

    public function getArticlesWithRelations(
        ?string $keyword = null,
        ?int $categoryId = null,
        ?string $status = null,
        ?int $userId = null,
        int $perPage = 6
    ): array {
        $this->select('articles.*, categories.name as category_name, categories.slug as category_slug, users.name as author_name, users.avatar as author_avatar')
            ->join('categories', 'categories.id = articles.category_id')
            ->join('users', 'users.id = articles.user_id');

        if ($keyword !== null && trim($keyword) !== '') {
            $kw = trim($keyword);
            $this->groupStart()
                ->like('articles.title', $kw)
                ->orLike('articles.summary', $kw)
                ->orLike('articles.content', $kw)
                ->orLike('categories.name', $kw)
                ->groupEnd();
        }

        if ($categoryId !== null && $categoryId > 0) {
            $this->where('articles.category_id', $categoryId);
        }

        if ($status !== null && in_array($status, ['draft', 'published'], true)) {
            $this->where('articles.status', $status);
        }

        if ($userId !== null && $userId > 0) {
            $this->where('articles.user_id', $userId);
        }

        return $this->orderBy('articles.created_at', 'DESC')
            ->orderBy('articles.id', 'DESC')
            ->paginate($perPage, 'articles');
    }

    public function getArticleDetail(int $id): ?array
    {
        $row = $this->select('articles.*, categories.name as category_name, categories.slug as category_slug, users.name as author_name, users.email as author_email, users.avatar as author_avatar')
            ->join('categories', 'categories.id = articles.category_id')
            ->join('users', 'users.id = articles.user_id')
            ->where('articles.id', $id)
            ->first();

        return $row ?: null;
    }

    public function getRecentArticles(int $limit = 5, ?int $userId = null): array
    {
        $builder = $this->select('articles.*, categories.name as category_name, users.name as author_name')
            ->join('categories', 'categories.id = articles.category_id')
            ->join('users', 'users.id = articles.user_id')
            ->orderBy('articles.created_at', 'DESC')
            ->orderBy('articles.id', 'DESC');

        if ($userId !== null && $userId > 0) {
            $builder->where('articles.user_id', $userId);
        }

        return $builder->findAll($limit);
    }

    public function getRelatedArticles(int $categoryId, int $excludeArticleId, int $limit = 3): array
    {
        return $this->select('articles.*, categories.name as category_name, users.name as author_name')
            ->join('categories', 'categories.id = articles.category_id')
            ->join('users', 'users.id = articles.user_id')
            ->where('articles.category_id', $categoryId)
            ->where('articles.id !=', $excludeArticleId)
            ->where('articles.status', 'published')
            ->orderBy('articles.created_at', 'DESC')
            ->findAll($limit);
    }

    public function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        helper('text');
        $baseSlug = url_title($title, '-', true);
        if ($baseSlug === '') {
            $baseSlug = 'artikel';
        }
        $baseSlug = substr($baseSlug, 0, 180);

        $slug  = $baseSlug;
        $index = 2;

        while (true) {
            $builder = $this->builder()->where('slug', $slug);
            if ($ignoreId !== null) {
                $builder->where('id !=', $ignoreId);
            }
            if ($builder->countAllResults() === 0) {
                return $slug;
            }
            $slug = $baseSlug . '-' . $index;
            $index++;
        }
    }
}
