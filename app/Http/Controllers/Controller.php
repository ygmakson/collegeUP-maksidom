<?php

namespace App\Http\Controllers;

abstract class Controller
{
    // правило проверки картинок: JPG, JPEG, PNG, WEBP, до 5 МБ (проверка на сервере)
    const IMG = 'image|mimes:jpg,jpeg,png,webp|max:5120';
}
