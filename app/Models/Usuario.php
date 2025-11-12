<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // Importante
use Illuminate\Notifications\Notifiable;

// Extendemos de Authenticatable para que este modelo sirva para el login
class Usuario extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * La tabla asociada con el modelo.
     *
     * @var string
     */
    protected $table = 'usuarios';

    /**
     * La llave primaria asociada con la tabla.
     *
     * @var string
     */
    protected $primaryKey = 'id_usuario';

    /**
     * Los atributos que se pueden asignar masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'usuario',
        'contrasena',
    ];

    /**
     * Los atributos que deben ocultarse para la serialización.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'contrasena',
        'remember_token',
    ];

    /**
     * ¡MUY IMPORTANTE!
     * Sobrescribe el método para que Laravel sepa
     * que tu columna de contraseña se llama 'contrasena'.
     */
    public function getAuthPassword()
    {
        return $this->contrasena;
    }

    /**
     * Relación 1 a 1: Un Usuario tiene un Perfil (Persona)
     */
    public function persona()
    {
        // hasOne(Modelo, foreign_key, local_key)
        return $this->hasOne(Persona::class, 'id_usuario', 'id_usuario');
    }
}