<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends Model
{
    //
    use SoftDeletes;

    protected $table = 'roles';

    //definimos a  los campos que puede llamar  ORM
    protected $fillable = [
        'id',
        'nombre_rol',
        'descripcion',
        'estado',
    ];
    protected $casts = [
        'estado' => 'boolean',
    ];
    public function users()
    {
        return $this->hasMany(User::class);
    }
}
