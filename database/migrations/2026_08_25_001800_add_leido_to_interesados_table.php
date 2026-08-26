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
        Schema::table('interesados', function (Blueprint $table) {
            $table->boolean('leido')->default(false)->after('nombres_empresa');
            $table->timestamp('leido_at')->nullable()->after('leido');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('interesados', function (Blueprint $table) {
            $table->dropColumn(['leido', 'leido_at']);
        });
    }
};
