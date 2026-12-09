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
        Schema::create('automatic_phpmyadmin', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('url');
            $table->string('cookie_name');
            $table->string('cookie_domain');
            $table->string('encryption_key');
            $table->string('encryption_iv');
            $table->boolean('one_click_admin_login_enabled')->default(true);
            $table->unsignedInteger('linked_database_host')->nullable();
            $table->unsignedInteger('phpmyadmin_server_id')->default(1);
            $table->timestamps();

            $table->foreign('linked_database_host')->references('id')->on('database_hosts')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('automatic_phpmyadmin');
    }
};
