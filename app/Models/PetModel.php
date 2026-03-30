<?php

namespace App\Models;

use CodeIgniter\Model;

class PetModel extends Model
{
    protected $table      = 'pets';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'category_id',
        'name',
        'breed',
        'age_years',
        'age_months',
        'gender',
        'price',
        'description',
        'status',
        'image_url',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Valid enum values mirroring the DB schema
    public const GENDERS  = ['male', 'female', 'unknown'];
    public const STATUSES = ['available', 'pending', 'sold', 'adopted'];

    protected $validationRules = [
        'category_id' => 'required|is_natural_no_zero',
        'name'        => 'required|max_length[100]',
        'breed'       => 'permit_empty|max_length[100]',
        'age_years'   => 'permit_empty|is_natural',
        'age_months'  => 'permit_empty|is_natural',
        'gender'      => 'required|in_list[male,female,unknown]',
        'price'       => 'permit_empty|decimal',
        'status'      => 'required|in_list[available,pending,sold,adopted]',
        'image_url'   => 'permit_empty|max_length[255]',
    ];

    protected $validationMessages = [
        'category_id' => [
            'required'           => 'A category is required.',
            'is_natural_no_zero' => 'A valid category must be selected.',
        ],
        'name' => [
            'required'   => 'Pet name is required.',
            'max_length' => 'Pet name must not exceed 100 characters.',
        ],
        'gender' => [
            'required' => 'Gender is required.',
            'in_list'  => 'Gender must be male, female, or unknown.',
        ],
        'status' => [
            'required' => 'Status is required.',
            'in_list'  => 'Status must be available, pending, sold, or adopted.',
        ],
    ];

    /**
     * Return only pets that are currently available for purchase/adoption.
     */
    public function getAvailable(): array
    {
        return $this->where('status', 'available')->findAll();
    }

    /**
     * Return pets for a specific category.
     */
    public function getByCategory(int $categoryId): array
    {
        return $this->where('category_id', $categoryId)->findAll();
    }

    /**
     * Return pet record joined with its category name.
     */
    public function findWithCategory(int $petId): array|null
    {
        return $this->db->table('pets p')
            ->select('p.*, c.name AS category_name')
            ->join('categories c', 'c.id = p.category_id')
            ->where('p.id', $petId)
            ->get()
            ->getRowArray();
    }
}
