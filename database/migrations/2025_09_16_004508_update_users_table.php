<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('users', function (Blueprint $table) {
        // Cambiar campo name -> nombre
        $table->renameColumn('name', 'nombre');

        // Agregar los campos nuevos
        $table->string('apellido')->after('nombre');
        $table->string('rut')->unique()->after('id');
    });
}


    /**
     * Reverse the migrations.
     */
public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->renameColumn('nombre', 'name');
        $table->dropColumn(['apellido', 'rut']);
    });
}

};
