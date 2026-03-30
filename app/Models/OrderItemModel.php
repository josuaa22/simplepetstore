<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table      = 'order_items';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'order_id',
        'item_type',
        'pet_id',
        'product_id',
        'quantity',
        'unit_price',
    ];

    // order_items only has created_at (no updated_at in the schema)
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    public const ITEM_TYPES = ['pet', 'product'];

    protected $validationRules = [
        'order_id'   => 'required|is_natural_no_zero',
        'item_type'  => 'required|in_list[pet,product]',
        'pet_id'     => 'permit_empty|is_natural_no_zero',
        'product_id' => 'permit_empty|is_natural_no_zero',
        'quantity'   => 'required|is_natural_no_zero',
        'unit_price' => 'required|decimal|greater_than[0]',
    ];

    protected $validationMessages = [
        'order_id' => [
            'required'           => 'An order must be associated with this item.',
            'is_natural_no_zero' => 'A valid order ID is required.',
        ],
        'item_type' => [
            'required' => 'Item type is required.',
            'in_list'  => 'Item type must be pet or product.',
        ],
        'quantity' => [
            'required'           => 'Quantity is required.',
            'is_natural_no_zero' => 'Quantity must be at least 1.',
        ],
        'unit_price' => [
            'required'     => 'Unit price is required.',
            'decimal'      => 'Unit price must be a valid decimal number.',
            'greater_than' => 'Unit price must be greater than 0.',
        ],
    ];

    /**
     * Return all items for a given order, with pet/product details joined.
     */
    public function getByOrder(int $orderId): array
    {
        return $this->where('order_id', $orderId)->findAll();
    }

    /**
     * Return order items that reference a specific pet.
     */
    public function getByPet(int $petId): array
    {
        return $this->where('item_type', 'pet')
            ->where('pet_id', $petId)
            ->findAll();
    }

    /**
     * Return order items that reference a specific product.
     */
    public function getByProduct(int $productId): array
    {
        return $this->where('item_type', 'product')
            ->where('product_id', $productId)
            ->findAll();
    }

    /**
     * Validate that exactly one of pet_id / product_id is set,
     * consistent with item_type, before insert or update.
     */
    protected function validate($data): bool
    {
        if (! parent::validate($data)) {
            return false;
        }

        $row = is_array($data) ? $data : (array) $data;

        $itemType  = $row['item_type']  ?? null;
        $petId     = $row['pet_id']     ?? null;
        $productId = $row['product_id'] ?? null;

        if ($itemType === 'pet' && ($petId === null || $productId !== null)) {
            $this->validation->setError('pet_id', 'A pet item must have pet_id set and product_id empty.');

            return false;
        }

        if ($itemType === 'product' && ($productId === null || $petId !== null)) {
            $this->validation->setError('product_id', 'A product item must have product_id set and pet_id empty.');

            return false;
        }

        return true;
    }
}
