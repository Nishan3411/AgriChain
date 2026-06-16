<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProduceTracking extends Model {
    protected $table = 'produce_tracking';

    protected $fillable = ['order_id','stage','date'];

    public function order() {
        return $this->belongsTo(Order::class);
    }
}
