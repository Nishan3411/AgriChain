<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consumer extends Model {
    protected $fillable = ['name','email','phone','password'];
    protected $hidden = ['password'];

    // A consumer has many orders
    public function orders() {
        return $this->hasMany(Order::class, 'consumer_id');
    }

    public function messages() {
        return $this->hasMany(ContactMessage::class, 'consumer_id');
    }

}
