<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class MakeAdmin extends Command
{
    protected $signature = 'make:admin {name} {email} {password}';

    protected $description = 'Membuat user baru dengan role admin, atau mengupgrade user yang sudah ada menjadi admin';

    public function handle()
    {
        $name     = $this->argument('name');
        $email    = $this->argument('email');
        $password = $this->argument('password');

        $user = User::where('email', $email)->first();

        if ($user) {
            $user->role = 'admin';
            $user->save();
            $this->info("User dengan email {$email} berhasil diupgrade menjadi admin.");
            return;
        }

        User::create([
            'name'     => $name,
            'email'    => $email,
            'password' => Hash::make($password),
            'role'     => 'admin',
        ]);

        $this->info("Admin baru berhasil dibuat: {$email}");
    }
}