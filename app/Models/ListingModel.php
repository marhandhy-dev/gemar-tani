<?php

namespace App\Models;

use CodeIgniter\Model;

class ListingModel extends Model
{
    protected $table          = 'listings';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'user_id', 'listing_type', 'commodity', 'title', 'description', 'price', 'price_unit',
        'location_note', 'availability_status', 'moderation_status', 'moderation_note',
        'is_sponsored', 'expired_at',
    ];

    public const TYPES        = ['alat', 'buruh'];
    public const COMMODITIES  = ['padi', 'jagung', 'sawi', 'kacang_hijau', 'wijen', 'umum'];
    public const UNITS        = ['per_hektar', 'per_ru', 'per_hari', 'per_kg', 'per_unit'];
    public const AVAILABILITY = ['tersedia', 'penuh', 'habis'];
    public const MODERATION   = ['menunggu', 'disetujui', 'ditolak'];

    /** Hanya iklan yang disetujui dan belum kedaluwarsa (aturan BR-04). */
    public function visible(): static
    {
        return $this->where('listings.moderation_status', 'disetujui')
            ->groupStart()
                ->where('listings.expired_at', null)
                ->orWhere('listings.expired_at >', date('Y-m-d H:i:s'))
            ->groupEnd();
    }

    public function withOwner(): static
    {
        return $this->select('listings.*, users.name AS owner_name, users.phone AS owner_phone, users.village_block AS owner_block')
                    ->join('users', 'users.id = listings.user_id');
    }

    public function images(int $listingId): array
    {
        return model(ListingImageModel::class)->where('listing_id', $listingId)->orderBy('sort_order')->findAll();
    }
}