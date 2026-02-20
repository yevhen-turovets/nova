<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class SmtpAccount extends Model
{
    protected $fillable = ['host', 'port', 'username', 'password', 'encryption', 'sender_name', 'email_address'];

    public static function getEncryptionOptions()
    {
        return [
            'tls' => 'TLS',
            'starttls' => 'STARTTLS',
            'ssl' => 'SSL',
        ];
    }
 
    public function setPasswordAttribute($value)
    {
        if (!empty($value)) {
            $this->attributes['password'] = Crypt::encryptString($value);
        }
    }

    public function getPasswordAttribute($value)
    {
        if (empty($value)) {
            return null;
        }
    
        return Crypt::decryptString($value);
    }
}