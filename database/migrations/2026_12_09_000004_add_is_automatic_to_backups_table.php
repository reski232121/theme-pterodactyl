<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('backups', function (Blueprint $table) {
            $table->boolean('is_automatic')->default(false)->after('is_locked');
            $table->index(['server_id', 'is_automatic'], 'backups_server_id_is_automatic_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('backups', function (Blueprint $table) {
            $table->dropIndex('backups_server_id_is_automatic_index');
            $table->dropColumn('is_automatic');
        });
    }
};
