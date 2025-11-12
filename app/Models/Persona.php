<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    use HasFactory;

    /**
     * La tabla asociada con el modelo.
     *
     * @var string
     */
    protected $table = 'personas';

    /**
     * La llave primaria asociada con la tabla.
     *
     * @var string
     */
    protected $primaryKey = 'id_persona';

    /**
     * Los atributos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'id_usuario',
        'nombres',
        'apellidos',
        'fecha_nacimiento',
        'telefono',
        'email',
    ];

    /**
     * Relación 1 a 1 (inversa): Una Persona pertenece a un Usuario
     */
    public function usuario()
    {
        // belongsTo(Modelo, foreign_key, owner_key)
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }
}