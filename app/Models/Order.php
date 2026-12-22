<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function executor()
    {
        return $this->belongsTo(User::class, 'executor_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function offers()
    {
        return $this->hasMany(Offer::class);
    }

    public function stages()
    {
        return $this->hasMany(Stage::class)->orderBy('planned_date');
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function histories()
    {
        return $this->hasMany(OrderHistory::class)->latest('id');
    }
}
