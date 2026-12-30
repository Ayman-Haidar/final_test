<?php

namespace App\Models;

use App\OrderStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['customer_id', 'status' , 'total_amount'])]
class orders extends Model
{
    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',

            'status' => OrderStatus::class
            ];
    }

    public function customer()
    {
        return $this->belongsTo(customers::class);
    }

    public function orderItems()
    {
        return $this->hasMany(order_items::class);
    }
}
