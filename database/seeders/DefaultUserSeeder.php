<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DefaultUserSeeder extends Seeder
{
    public function run(): void
    {
        // Create default company
        $company = Company::firstOrCreate(
            ['slug' => 'laor-media'],
            [
                'name' => 'Laor Media',
                'is_active' => true,
            ]
        );

        // Create super admin
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@laormedia.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'company_id' => null,
                'role' => 'super_admin',
            ]
        );
        
        if (!$superAdmin->hasRole('super_admin')) {
            $superAdmin->assignRole('super_admin');
        }

        // Create company admin
        $companyAdmin = User::firstOrCreate(
            ['email' => 'company@laormedia.com'],
            [
                'name' => 'Company Admin',
                'password' => Hash::make('password'),
                'company_id' => $company->id,
                'role' => 'company_admin',
            ]
        );
        
        if (!$companyAdmin->hasRole('company_admin')) {
            $companyAdmin->assignRole('company_admin');
        }

        // Create regular user
        $regularUser = User::firstOrCreate(
            ['email' => 'user@laormedia.com'],
            [
                'name' => 'Regular User',
                'password' => Hash::make('password'),
                'company_id' => $company->id,
                'role' => 'user',
            ]
        );
        
        if (!$regularUser->hasRole('user')) {
            $regularUser->assignRole('user');
        }

        $this->command->info('Default users created/updated successfully!');
        $this->command->info('Super Admin: admin@laormedia.com / password');
        $this->command->info('Company Admin: company@laormedia.com / password');
        $this->command->info('User: user@laormedia.com / password');
    }
}
