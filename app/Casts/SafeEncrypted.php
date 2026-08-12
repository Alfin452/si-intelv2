<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;

class SafeEncrypted implements CastsAttributes
{
    /**
     * Cast the given value from encrypted storage, safely falling back if APP_KEY differs.
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        if (is_null($value) || $value === '') {
            return $value;
        }

        try {
            return Crypt::decrypt($value);
        } catch (DecryptException $e) {
            // Jika APP_KEY di .env beda / tidak cocok, kembalikan teks asli atau pesan aman agar aplikasi tidak crash
            return '[Data Terenkripsi - Kunci Beda]';
        }
    }

    /**
     * Prepare the given value for storage by encrypting it.
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        if (is_null($value) || $value === '') {
            return $value;
        }

        // Cek jika sudah dalam format encrypted agar tidak ter-double encrypt jika disimpan ulang
        try {
            Crypt::decrypt($value);
            return $value;
        } catch (DecryptException $e) {
            return Crypt::encrypt($value);
        }
    }
}
