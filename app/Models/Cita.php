<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    protected $fillable = [
        'mascota_id',
        'doctor_id',
        'created_by',
        'fecha_hora',
        'estado'
    ];

    public function mascota()
    {
        return $this->belongsTo(Mascota::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function creador()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

