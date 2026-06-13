<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Producto extends Model
{
    //
    use SoftDeletes;
    
    protected $table = 'productos';

    protected $fillable = [
        'categoria_id', 
        'proveedor_id',
        'codigo_barra', 
        'nombre', 
        'descripcion', 
        'precio_compra',
        'precio_venta', 
        'stock', 
        'stock_minimo',
        'unidad_medida', 
        'imagen', 
        'estado'
    ];
    protected $casts = ['estado' => 'boolean'];
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
    
    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class);
    }
    
    public function detalleCompras()
    {
        return $this->hasMany(DetalleCompra::class);
    }
    
    public function detalleVentas()
    {
        return $this->hasMany(DetalleVenta::class);
    }
    
    public function movimientosStock()
    {
        return $this->hasMany(MovimientoStock::class);
    }
    
    // Scope para productos con stock bajo
    public function scopeStockBajo($query)
    {
        return $query->whereRaw('stock <= stock_minimo');
    }
    
    // Scope para productos activos
    public function scopeActivos($query)
    {
        return $query->where('estado', true);
    }
}
