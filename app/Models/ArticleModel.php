<?php

namespace App\Models;

use CodeIgniter\Model;

class ArticleModel extends Model
{
    protected $table         = 'articles';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['author_id', 'title', 'slug', 'category', 'thumbnail', 'content', 'status', 'published_at'];

    public function published(): static
    {
        return $this->where('status', 'terbit')
                    ->where('published_at <=', date('Y-m-d H:i:s'))
                    ->orderBy('published_at', 'DESC');
    }
}