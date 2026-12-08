<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    /**
     * Servers gain private admin notes, free-form tags for grouping, and an
     * optional subdomain that can be synced to DNS by the subdomain service.
     */
    public function up(): void
    {
        Schema::table('servers', function (Blueprint $table) {
            $table->text('notes')->nullable();
            $table->json('tags')->nullable();
            $table->string('subdomain', 191)->nullable()->unique();
        });
    }

    public function down(): void
    {
        Schema::table('servers', function (Blueprint $table) {
            $table->dropUnique(['subdomain']);
            $table->dropColumn(['notes', 'tags', 'subdomain']);
        });
    }
};
