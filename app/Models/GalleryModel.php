<?php

namespace App\Models;

use CodeIgniter\Model;

class GalleryModel extends Model
{
    protected $table         = 'galleries';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['uploaded_by', 'title', 'caption', 'category', 'image_path', 'taken_at', 'sort_order'];

    public const CATEGORIES = ['Panen Raya', 'Pelatihan Tani', 'Alat & Mesin', 'Lahan Desa'];

    public function ordered(): static
    {
        return $this->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC');
    }
}