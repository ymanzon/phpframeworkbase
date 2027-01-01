<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Asignación de prospectos a agentes:
     * - leads.agente_id: agente responsable de atender el lead.
     * - inmuebles.agente_id: agente captador/responsable de la propiedad.
     * - leads.correo pasa a nullable: el asistente puede crear leads
     *   solo con nombre y teléfono.
     */
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->foreignId('agente_id')->nullable()->after('inmueble_id')
                ->constrained('users')->nullOnDelete();
            $table->string('correo', 150)->nullable()->change();
        });

        Schema::table('inmuebles', function (Blueprint $table) {
            $table->foreignId('agente_id')->nullable()
                ->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropConstrainedForeignId('agente_id');
        });

        Schema::table('inmuebles', function (Blueprint $table) {
            $table->dropConstrainedForeignId('agente_id');
        });
    }
};
