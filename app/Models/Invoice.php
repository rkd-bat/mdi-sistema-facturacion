<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'client',
        'email',
        'tel',
        'address',
        'city',
        'zip',
        'unitPrice',
        'qty',
        'total',
        'grandTotal',
        'id_item'
    ];

    public function items()
    {
        return $this->belongsTo(Item::class, 'id_item');
    }
}
