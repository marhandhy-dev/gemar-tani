<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table         = 'bookings';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'code', 'listing_id', 'requester_id', 'provider_id', 'target_date',
        'quantity_or_area', 'location_note', 'status', 'wa_opened_at',
    ];
    protected $afterInsert   = ['makeCode'];

    public const STATUSES = ['menunggu', 'dikonfirmasi', 'selesai', 'batal', 'kedaluwarsa'];

    /** Isi kode BK-0001 setelah baris dibuat. */
    protected function makeCode(array $data): array
    {
        if (! empty($data['id'])) {
            $this->db->table($this->table)
                ->where('id', $data['id'])
                ->update(['code' => 'BK-' . str_pad((string) $data['id'], 4, '0', STR_PAD_LEFT)]);
        }
        return $data;
    }

    /** Aturan BR-07: satu iklan hanya boleh punya satu booking "dikonfirmasi" per tanggal. */
    public function hasConfirmedConflict(int $listingId, string $date, ?int $exceptId = null): bool
    {
        $builder = $this->where('listing_id', $listingId)
                        ->where('target_date', $date)
                        ->where('status', 'dikonfirmasi');
        if ($exceptId !== null) {
            $builder->where('id !=', $exceptId);
        }
        return $builder->countAllResults() > 0;
    }

    /** Daftar lengkap dengan nama pemesan, penyedia, dan judul iklan (untuk admin dan riwayat). */
    public function detailed(): static
    {
        return $this->select('bookings.*, l.title AS listing_title, l.listing_type, '
                . 'r.name AS requester_name, r.village_block AS requester_block, p.name AS provider_name')
            ->join('listings l', 'l.id = bookings.listing_id')
            ->join('users r', 'r.id = bookings.requester_id')
            ->join('users p', 'p.id = bookings.provider_id');
    }
}