<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Compra extends Model
{
    use SoftDeletes;
    
    protected $table = 'compras';
    protected $fillable = [
        'proveedor_id',
        'user_id',
        'fecha',
        'tipo_comprobante', 
        'numero_comprobante',
        'subtotal',
        'descuento', 
        'total', 
        'estado', 
        'observacion'
    ];
    
    protected $casts = [
        'fecha' => 'datetime'
    ];
    
    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class);
    }
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function detalleCompras()
    {
        return $this->hasMany(DetalleCompra::class);
    }
}