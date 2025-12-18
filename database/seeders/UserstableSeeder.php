<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserstableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    // public function run()
    // {
    //     $imagePath = 'https://i.ibb.co/1sspJdY/Akik-Hossain.jpg';

    //     User::create([
    //         'name' => 'Aarush GOC Pvt Ltd',
    //         'role' => 'Admin',
    //         'email' => 'poonam@gmail.com',
    //         'password' => bcrypt('poonam'),
    //         'image' => $imagePath,
    //     ]);
    // }


    public function run()
        {
        $userEmail = 'poonam@gmail.com';

        $exists = DB::table('users')->where('email', $userEmail)->exists();

        if (!$exists) {
            DB::table('users')->insert([
                'name' => 'Aarush GOC Pvt Ltd',
                'role' => 'Admin',
                'email' => $userEmail,
                'password' => bcrypt('poonam'), // use a strong password!
                'image' => 'https://i.ibb.co/1sspJdY/Akik-Hossain.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
