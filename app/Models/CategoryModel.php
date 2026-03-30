<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table      = 'categories';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'name',
        'description',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'name' => 'required|max_length[50]|is_unique[categories.name,id,{id}]',
    ];

    protected $validationMessages = [
        'name' => [
            'required'   => 'Category name is required.',
            'max_length' => 'Category name must not exceed 50 characters.',
            'is_unique'  => 'A category with this name already exists.',
        ],
    ];

    /**
     * Return all pets that belong to a given category.
     */
    public function getPets(int $categoryId): array
    {
        return $this->db->table('pets')
            ->where('category_id', $categoryId)
            ->get()
            ->getResultArray();
    }
}
