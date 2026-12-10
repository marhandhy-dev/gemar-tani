<?php

namespace App\Models;

use CodeIgniter\Model;

class SitePageModel extends Model
{
    protected $table         = 'site_pages';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['slug', 'title', 'content', 'updated_by'];

    /** Ambil halaman berdasarkan slug, isi JSON dikembalikan sebagai array. */
    public function bySlug(string $slug): ?array
    {
        $row = $this->where('slug', $slug)->first();
        if ($row) {
            $row['data'] = json_decode($row['content'] ?? '[]', true) ?: [];
        }
        return $row;
    }
}