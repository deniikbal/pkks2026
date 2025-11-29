<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Technical Documentation',
                'slug' => 'technical-documentation',
                'description' => 'Technical guides, API documentation, and system architecture documents',
                'order' => 1,
            ],
            [
                'name' => 'User Manuals',
                'slug' => 'user-manuals',
                'description' => 'Comprehensive user manuals and how-to guides for end users',
                'order' => 2,
            ],
            [
                'name' => 'Reports',
                'slug' => 'reports',
                'description' => 'Annual reports, financial statements, and business analytics',
                'order' => 3,
            ],
            [
                'name' => 'Policies & Procedures',
                'slug' => 'policies-procedures',
                'description' => 'Company policies, standard operating procedures, and compliance documents',
                'order' => 4,
            ],
            [
                'name' => 'Training Materials',
                'slug' => 'training-materials',
                'description' => 'Training guides, educational resources, and learning materials',
                'order' => 5,
            ],
        ];

        foreach ($categories as $category) {
            $cat = \App\Models\Category::create($category);
            
            \App\Models\Document::factory()
                ->count(rand(5, 10))
                ->for($cat)
                ->withLink()
                ->create();
        }
    }
}
