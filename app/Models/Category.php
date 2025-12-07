<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'type',
    ];

    // ความสัมพันธ์กับ Transactions (ถ้ามี)
    public function transactions()
    {
        return $this->hasMany(Transactions::class, 'category_id');
    }
}