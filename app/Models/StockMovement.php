<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function dentalSupply()
    {
        return $this->belongsTo(DentalSupply::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
