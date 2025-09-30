<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceOffered extends Model
{
    protected $table = "service_offered";
    protected $fillable = ["user_id", "service_offered"];

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
