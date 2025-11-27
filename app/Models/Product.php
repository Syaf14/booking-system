<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Product extends Model
{
    use HasFactory;

    protected $table = 'product';
    protected $fillable = [
        'uuid',
        'title',
        'description',
    ];
    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';
}
