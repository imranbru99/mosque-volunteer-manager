<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KhidmahShift extends Model
{
    protected $table = 'khidmah_shifts';

    protected $fillable = ['volunteer', 'shift_on', 'duty', 'masjid_name', 'confirmed', 'hours', 'note'];

    protected $casts = ['shift_on' => 'date', 'confirmed' => 'boolean'];
}
