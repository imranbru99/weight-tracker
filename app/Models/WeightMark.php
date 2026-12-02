<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeightMark extends Model
{
    protected $table = 'weight_marks';

    protected $fillable = ['for_date', 'kilos', 'fasted', 'note'];

    protected $casts = ['for_date' => 'date', 'kilos' => 'decimal:2', 'fasted' => 'boolean'];
}
