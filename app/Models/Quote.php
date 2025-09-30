<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    protected $fillable = [
        'client_name',
        'company_name',
        'client_contact',
        'client_email',
        'area_of_operation',
        'lat',
        'lng',
        'quote_amount',
        'quote_tax',
        'quote_total',
    ];
}
