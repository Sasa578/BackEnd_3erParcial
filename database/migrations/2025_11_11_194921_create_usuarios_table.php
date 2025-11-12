<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    // database/migrations/..._create_usuarios_table.php

    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            // Tu PK personalizada
            $table->id('id_usuario');

            // El nombre de usuario para el login, debe ser único
            $table->string('usuario')->unique();

            // La contraseña. Laravel se encargará de hashearla
            $table->string('contrasena');

            // Opcional pero recomendado por Laravel
            $table->rememberToken();

            $table->timestamps(); // Crea created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
