<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('layups', function (Blueprint $table) {
            //
            $table->string('species');
            $table->string('grade');
            $table->string('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('layups', function (Blueprint $table) {
            //
            $table->dropColumn('species');
            $table->dropColumn('grade');
            $table->dropColumn('status');
        });
    }
};
