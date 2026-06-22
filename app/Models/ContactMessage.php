<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'service_id',
        'event_date',
        'message',
        'status',
    ];

    protected $casts = [
        'event_date' => 'date',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}