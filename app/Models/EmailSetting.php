<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class EmailSetting extends Model
{
    protected $fillable = [
        'smtp_host',
        'smtp_port',
        'smtp_username',
        'smtp_password',
        'smtp_encryption',
        'from_email',
        'from_name',
        'admin_email',
        'use_gmail',
        'is_active'
    ];

    protected $casts = [
        'use_gmail' => 'boolean',
        'is_active' => 'boolean',
        'smtp_port' => 'integer'
    ];

    // Criptografar a senha antes de salvar
    public function setSmtpPasswordAttribute($value)
    {
        $this->attributes['smtp_password'] = Crypt::encryptString($value);
    }

    // Descriptografar a senha ao acessar
    public function getSmtpPasswordAttribute($value)
    {
        try {
            return Crypt::decryptString($value);
        } catch (\Exception $e) {
            return $value; // Retorna o valor original se não conseguir descriptografar
        }
    }

    // Método estático para obter configurações ativas
    public static function getActiveConfig()
    {
        return static::where('is_active', true)->first();
    }
}
