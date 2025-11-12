<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    // database/migrations/..._create_personas_table.php

    public function up(): void
    {
        Schema::create('personas', function (Blueprint $table) {
            // PK para la tabla personas
            $table->id('id_persona');

            // --- Aquí está la magia ---
            // Esta es la Foreign Key que conecta con la tabla 'usuarios'
            // La hacemos 'unique' para asegurar una relación 1 a 1
            $table->unsignedBigInteger('id_usuario')->unique();

            // El resto de tus campos de perfil
            $table->string('nombres');
            $table->string('apellidos');
            $table->date('fecha_nacimiento')->nullable();
            $table->string('telefono')->nullable();
            $table->string('email')->unique(); // El email también debería ser único

            $table->timestamps();

            // --- Definición de la Llave Foránea ---
            $table->foreign('id_usuario')
                ->references('id_usuario') // El campo en la tabla 'usuarios'
                ->on('usuarios')           // El nombre de la tabla 'usuarios'
                ->onDelete('cascade'); // Si se borra un usuario, se borra su perfil
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personas');
    }
};
