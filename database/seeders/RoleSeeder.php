<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'super-admin',
                'roleCode' => 'SUP001',
                'description' => 'Full system access, including configuration and user management.',
            ],
            [
                'name' => 'admin',
                'roleCode' => 'ADM001',
                'description' => 'Manages application content, users, and standard settings.',
            ],
            [
                'name' => 'moderator',
                'roleCode' => 'MOD001',
                'description' => 'Reviews, approves, or removes user-generated content and reports.',
            ],
            [
                'name' => 'editor',
                'roleCode' => 'EDT001',
                'description' => 'Creates, edits, and publishes posts, pages, or catalog items.',
            ],
            [
                'name' => 'support',
                'roleCode' => 'SUP002',
                'description' => 'Handles customer tickets, account lookups, and basic inquiries.',
            ],
            [
                'name' => 'user',
                'roleCode' => 'USR001',
                'description' => 'Default authenticated member with basic account permissions.',
            ],
            [
                'name' => 'reeder',
                'roleCode' => 'RED001',
                'description' => 'Default authenticated member with basic account permissions.',
            ],
            [
                'name' => 'author',
                'roleCode' => 'AUT001',
                'description' => 'Default authenticated member with basic account permissions.',
            ],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(
                ['name' => $role['name']],
                [
                    'roleCode' => $role['roleCode'],
                    'description' => $role['description'],
                ]
            );
        }
    }
}
