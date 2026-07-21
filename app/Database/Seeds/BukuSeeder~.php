<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'titlle' => 'Atomic Habits',
                'author' => 'James Clear',
                'publisher' => 'Penguin',
                'year' => 2018
            ],
            [
                'titlle' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'publisher' => 'Prentice Hall',
                'year' => 2008
            ],
            [
                'titlle' => 'Rich Dad Poor Dad',
                'author' => 'Robert Kiyosaki',
                'publisher' => 'Warner Books',
                'year' => 1997
            ]
        ];

        $this->db->table('buku')->insertBatch($data);
    }
}