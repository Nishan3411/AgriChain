<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Farmer extends Model {
    protected $fillable = ['name','email','phone','password'];
    protected $hidden = ['password'];

    // A farmer has many products
    public function products() {
        return $this->hasMany(Product::class, 'farmer_id');
    }

    public function messages() {
        return $this->hasMany(ContactMessage::class, 'farmer_id');
    }

}
