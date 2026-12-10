<?php

namespace App\Models;

use CodeIgniter\Model;

class CommunityUpdateModel extends Model
{
    protected $table         = 'community_updates';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['author_id', 'type', 'commodity', 'title', 'body', 'price', 'price_unit', 'published_at'];

    public function latest(int $limit = 5): array
    {
        return $this->orderBy('published_at', 'DESC')->findAll($limit);
    }
}