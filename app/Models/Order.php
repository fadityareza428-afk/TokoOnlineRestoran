<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\OrderItem;

class Order extends Model
{
    use HasFactory;

    protected $fillable = ['total', 'status', 'reference_code'];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
