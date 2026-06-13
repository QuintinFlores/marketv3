<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Caja extends Model
{
    use SoftDeletes;
    
    protected $table = 'cajas';
    protected $fillable = [
        'user_id', 
        'fecha_apertura',
        'fecha_cierre', 
        'monto_inicial',
        'monto_final', 
        'estado', 
        'observacion'
    ];
    
    protected $casts = [
        'fecha_apertura' => 'datetime',
        'fecha_cierre' => 'datetime'
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    // Scope para cajas abiertas
    public function scopeAbiertas($query)
    {
        return $query->where('estado', 'abierta');
    }
}