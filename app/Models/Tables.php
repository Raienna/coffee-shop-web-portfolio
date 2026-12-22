<?php

namespace App\Models;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasUuid;

class Tables extends Model
{
    /** @use HasFactory<\Database\Factories\TablesFactory> */
    use HasFactory, HasUuid;

    protected $fillable = ['uuid', 'name', 'code', 'status'];
    protected $guarded = [];
    public function Order()
    {
        return $this->hasMany(Order::class);
    }
}
