<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'consumer_id',
        'farmer_id',
        'name',
        'email',
        'message',
    ];

    public function consumer()
    {
        return $this->belongsTo(Consumer::class);
    }

    public function farmer()
    {
        return $this->belongsTo(Farmer::class);
    }

    public function scopeConversationMessages($query)
    {
        return $query->whereNotNull('consumer_id')->whereNotNull('farmer_id');
    }

    public function scopeContactFormMessages($query)
    {
        return $query->whereNull('consumer_id')->whereNull('farmer_id');
    }
}
