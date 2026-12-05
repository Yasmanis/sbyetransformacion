<?php

namespace App\Http\Middleware;

use Illuminate\Cookie\Middleware\EncryptCookies as Middleware;

class EncryptCookies extends Middleware
{
    /**
     * The names of the cookies that should not be encrypted.
     *
     * @var array<int, string>
     */
    protected $except = [
        // Idioma elegido por el usuario. La escribe el frontend y debe
        // poder leerla SetLocale sin pasar por el descifrado de Laravel.
        'locale',
    ];
}
