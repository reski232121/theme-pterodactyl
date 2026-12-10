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
        Schema::create('database_backups', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('server_id');
            $table->unsignedInteger('database_id');
            $table->string('name', 191);
            $table->string('file_name', 191);
            $table->unsignedBigInteger('bytes')->default(0);
            $table->boolean('is_successful')->default(false);
            $table->text('error')->nullable();
            $table->timestamps();

            $table->index(['server_id', 'created_at']);
            $table->index(['database_id', 'created_at']);

            $table->foreign('server_id')->references('id')->on('servers')->onDelete('cascade');
            $table->foreign('database_id')->references('id')->on('databases')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('database_backups');
    }
};
