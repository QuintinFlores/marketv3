<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DetalleVenta extends Model
{
    use SoftDeletes;
    
    protected $table = 'detalle_ventas';

    protected $fillable = [
        
        'venta_id', 
        'producto_id', 
        'cantidad', 
        'precio_venta', 
        'descuento', 
        'subtotal'
        ];
    
    public function venta()
    {
        return $this->belongsTo(Venta::class);
    }
    
    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}