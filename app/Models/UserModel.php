<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'name', 'phone', 'email', 'password', 'role', 'village_block',
        'is_verified', 'is_active', 'must_change_password', 'last_login_at',
    ];

    protected $beforeInsert = ['normalizePhone', 'hashPassword'];
    protected $beforeUpdate = ['normalizePhone', 'hashPassword'];

    public const ROLES = ['admin', 'user'];
    public const TYPES = ['petani', 'buruh', 'penyedia_alat'];

    protected function normalizePhone(array $data): array
    {
        if (isset($data['data']['phone'])) {
            $data['data']['phone'] = normalize_phone($data['data']['phone']);
        }
        return $data;
    }

    /** Kirim kata sandi biasa hanya saat ingin mengubahnya; selain itu jangan sertakan kunci 'password'. */
    protected function hashPassword(array $data): array
    {
        if (isset($data['data']['password']) && $data['data']['password'] !== '') {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['data']['password']);
        }
        return $data;
    }

    public function findByPhone(string $phone): ?array
    {
        return $this->where('phone', normalize_phone($phone))->first();
    }

    /** @return string[] daftar kategori usaha milik pengguna */
    public function typesOf(int $userId): array
    {
        $rows = model(UserTypeModel::class)->where('user_id', $userId)->findAll();
        return array_column($rows, 'type');
    }

    /** Ganti seluruh kategori usaha pengguna (hanya nilai yang diizinkan). */
    public function setTypes(int $userId, array $types): void
    {
        $types = array_values(array_intersect(self::TYPES, $types));
        $typeModel = model(UserTypeModel::class);
        $typeModel->where('user_id', $userId)->delete();
        foreach ($types as $type) {
            $typeModel->insert(['user_id' => $userId, 'type' => $type]);
        }
    }
}