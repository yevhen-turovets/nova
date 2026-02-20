<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SmtpAccount;

class SmtpAccountSeeder extends Seeder
{
    public function run()
    {
        SmtpAccount::create([
            'host' => 'smtp.migadu.com',
            'port' => '587',
            'username' => 'info@example.com',
            'password' => 'Mozgi999!', // This will be encrypted
            'encryption' => 'tls',
            'sender_name' => 'NC One',
            'email_address' => 'info@example.com',
        ]);
    }
}