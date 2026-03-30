<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table      = 'products';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'name',
        'description',
        'price',
        'stock_quantity',
        'image_url',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'name'           => 'required|max_length[150]',
        'price'          => 'required|decimal|greater_than[0]',
        'stock_quantity' => 'permit_empty|is_natural',
        'image_url'      => 'permit_empty|max_length[255]',
    ];

    protected $validationMessages = [
        'name' => [
            'required'   => 'Product name is required.',
            'max_length' => 'Product name must not exceed 150 characters.',
        ],
        'price' => [
            'required'     => 'Price is required.',
            'decimal'      => 'Price must be a valid decimal number.',
            'greater_than' => 'Price must be greater than 0.',
        ],
        'stock_quantity' => [
            'is_natural' => 'Stock quantity must be a non-negative integer.',
        ],
    ];

    /**
     * Return only products with stock available.
     */
    public function getInStock(): array
    {
        return $this->where('stock_quantity >', 0)->findAll();
    }

    /**
     * Atomically decrease stock by the given quantity.
     * Returns false if stock is insufficient or the product does not exist.
     */
    public function decrementStock(int $productId, int $qty = 1): bool
    {
        $this->db->table('products')
            ->where('id', $productId)
            ->where('stock_quantity >=', $qty)
            ->set('stock_quantity', "stock_quantity - {$qty}", false)
            ->update();

        return $this->db->affectedRows() > 0;
    }
}
