<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table      = 'orders';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'user_id',
        'order_date',
        'status',
        'total_amount',
        'shipping_address',
        'notes',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public const STATUSES = ['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'];

    protected $validationRules = [
        'user_id'      => 'required|is_natural_no_zero',
        'status'       => 'required|in_list[pending,confirmed,shipped,delivered,cancelled]',
        'total_amount' => 'required|decimal|greater_than_equal_to[0]',
    ];

    protected $validationMessages = [
        'user_id' => [
            'required'           => 'A user must be associated with the order.',
            'is_natural_no_zero' => 'A valid user ID is required.',
        ],
        'status' => [
            'required' => 'Order status is required.',
            'in_list'  => 'Status must be pending, confirmed, shipped, delivered, or cancelled.',
        ],
        'total_amount' => [
            'required'              => 'Total amount is required.',
            'decimal'               => 'Total amount must be a valid decimal number.',
            'greater_than_equal_to' => 'Total amount cannot be negative.',
        ],
    ];

    /**
     * Return an order with its line items.
     */
    public function findWithItems(int $orderId): array|null
    {
        $order = $this->find($orderId);

        if ($order === null) {
            return null;
        }

        $order['items'] = $this->db->table('order_items')
            ->where('order_id', $orderId)
            ->get()
            ->getResultArray();

        return $order;
    }

    /**
     * Return all orders for a given user, newest first.
     */
    public function getByUser(int $userId): array
    {
        return $this->where('user_id', $userId)
            ->orderBy('order_date', 'DESC')
            ->findAll();
    }

    /**
     * Return all orders filtered by status.
     */
    public function getByStatus(string $status): array
    {
        return $this->where('status', $status)
            ->orderBy('order_date', 'DESC')
            ->findAll();
    }
}
