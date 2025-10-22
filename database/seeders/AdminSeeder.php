<?php

namespace Database\Seeders;

use App\Models\Core\Admin;
use App\Models\Core\Role;
use App\Models\Core\Vendor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class  AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = Admin::query()->create([
            'username' => 'admin',
            'email'    => 'admin@no-limits.com',
            'password' => bcrypt(12345678),
            'phone'    => '12345678',
            'role_id'  => Role::query()->where('name', 'administrator')->value('id')
        ]);

       $developer = Admin::query()->create([
            'username' => 'developer',
            'email'    => 'hatem_mohamed_elsheref@yahoo.com',
            'password' => bcrypt(12345678),
            'phone'    => '01090703457',
            'role_id'  => Role::query()->where('name', 'developer')->value('id')
        ]);

        User::query()->create([
            'name'              => 'customer type user',
            'email_verified_at' => now(),
            'email'             => 'customer@app.com',
            'password'          => bcrypt(12345678),
            'phone'             => '01090703457',
        ]);

        Vendor::query()->create([
            'name'              => 'customer type vendor',
            'email_verified_at' => now(),
            'email'             => 'vendor@app.com',
            'password'          => bcrypt(12345678),
            'phone'             => '01090703457',
            'code'              => fake()->numerify('##########'),
        ]);

        $developer->markEmailAsVerified();
        $admin->markEmailAsVerified();
    }
}
