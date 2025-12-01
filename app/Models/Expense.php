<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $guarded = [];
    
    // Kita casting tanggal biar enak diolah Carbon
    protected $casts = [
        'transaction_date' => 'date',
    ];
}