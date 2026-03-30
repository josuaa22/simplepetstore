<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'username',
        'email',
        'password_hash',
        'role',
        'first_name',
        'last_name',
        'phone',
        'address',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Strips password_hash from all find/findAll results (requires CI4 4.7+).
    // On earlier versions, unset $hiddenFields and filter the field manually.
    protected $hiddenFields = ['password_hash'];

    public const ROLES = ['customer', 'admin'];

    protected $validationRules = [
        'username'      => 'required|max_length[50]|is_unique[users.username,id,{id}]',
        'email'         => 'required|valid_email|max_length[150]|is_unique[users.email,id,{id}]',
        'password_hash' => 'required|max_length[255]',
        'role'          => 'required|in_list[customer,admin]',
        'first_name'    => 'permit_empty|max_length[80]',
        'last_name'     => 'permit_empty|max_length[80]',
        'phone'         => 'permit_empty|max_length[20]',
    ];

    protected $validationMessages = [
        'username' => [
            'required'   => 'Username is required.',
            'max_length' => 'Username must not exceed 50 characters.',
            'is_unique'  => 'This username is already taken.',
        ],
        'email' => [
            'required'    => 'Email address is required.',
            'valid_email' => 'A valid email address is required.',
            'is_unique'   => 'This email address is already registered.',
        ],
        'password_hash' => [
            'required' => 'Password is required.',
        ],
        'role' => [
            'required' => 'Role is required.',
            'in_list'  => 'Role must be customer or admin.',
        ],
    ];

    /**
     * Find a user by their email address.
     */
    public function findByEmail(string $email): array|null
    {
        return $this->where('email', $email)->first();
    }

    /**
     * Find a user by username.
     */
    public function findByUsername(string $username): array|null
    {
        return $this->where('username', $username)->first();
    }

    /**
     * Return all orders belonging to a user.
     */
    public function getOrders(int $userId): array
    {
        return $this->db->table('orders')
            ->where('user_id', $userId)
            ->orderBy('order_date', 'DESC')
            ->get()
            ->getResultArray();
    }
}
