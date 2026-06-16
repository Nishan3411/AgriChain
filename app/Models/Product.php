<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model {
    protected $fillable = ['farmer_id','name','description','price','quantity'];

    public function farmer() {
        return $this->belongsTo(Farmer::class, 'farmer_id');
    }

    public function orders() {
        return $this->hasMany(Order::class, 'product_id');
    }
}
