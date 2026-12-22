<?php

namespace App\Models;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    /** @use HasFactory<\Database\Factories\OrderFactory> */
    use HasFactory;
    protected $guarded = [];

    protected $fillable = [
        'customer_name', 'total_price', 'status', 'note', 'table_id'
    ];

    public function table()
    {
        return $this->belongsTo(Tables::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
    public function isCompleted()
    {
        return $this->items->every(fn ($item) => $item->status === 'done');
    }


}
