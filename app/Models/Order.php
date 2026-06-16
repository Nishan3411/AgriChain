<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model {
    protected $fillable = ['consumer_id','product_id','status'];

    public function consumer() {
        return $this->belongsTo(Consumer::class, 'consumer_id');
    }

    public function product() {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function tracking() {
    return $this->hasMany(ProduceTracking::class, 'order_id');
    }
    

}
