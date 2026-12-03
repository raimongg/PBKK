<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table            = 'categories';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'name',
        'slug',
        'description',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'id'   => 'permit_empty|is_natural_no_zero',
        'name' => 'required|min_length[2]|max_length[100]',
        'slug' => 'required|max_length[120]|is_unique[categories.slug,id,{id}]',
    ];

    protected $validationMessages = [
        'name' => [
            'required'   => 'Nama kategori wajib diisi.',
            'min_length' => 'Nama kategori minimal 2 karakter.',
            'max_length' => 'Nama kategori maksimal 100 karakter.',
        ],
        'slug' => [
            'required'  => 'Slug kategori wajib diisi.',
            'is_unique' => 'Slug kategori sudah digunakan.',
        ],
    ];

    public function getWithArticleCount(): array
    {
        return $this->select('categories.*, COUNT(articles.id) as article_count')
            ->join('articles', 'articles.category_id = categories.id', 'left')
            ->groupBy('categories.id')
            ->orderBy('categories.name', 'ASC')
            ->findAll();
    }

    public function getPublishedWithArticleCount(): array
    {
        return $this->select("categories.*, COUNT(CASE WHEN articles.status = 'published' THEN articles.id END) as article_count", false)
            ->join('articles', 'articles.category_id = categories.id', 'left')
            ->groupBy('categories.id')
            ->orderBy('categories.name', 'ASC')
            ->findAll();
    }

    public function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        helper('text');
        $baseSlug = url_title($name, '-', true);
        if ($baseSlug === '') {
            $baseSlug = 'kategori';
        }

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
