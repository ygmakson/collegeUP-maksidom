<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function executorServices()
    {
        return $this->hasMany(ExecutorService::class);
    }

    public function portfolio()
    {
        return $this->hasMany(Portfolio::class);
    }

    // заявки заказчика
    public function orders()
    {
        return $this->hasMany(Order::class, 'customer_id');
    }

    // заказы исполнителя
    public function works()
    {
        return $this->hasMany(Order::class, 'executor_id');
    }

    public function doneOrders()
    {
        return $this->hasMany(Order::class, 'executor_id')->where('status', 'Завершена');
    }

    public function offers()
    {
        return $this->hasMany(Offer::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    // отзывы об исполнителе (скрытые администратором не считаются)
    public function reviews()
    {
        return $this->hasMany(Review::class, 'executor_id')->where('is_hidden', false);
    }
}
