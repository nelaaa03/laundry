<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'package_id',
        'weight',
        'total_price',
        'status',
    ];

    
    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

   
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}