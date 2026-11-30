<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('search_histories', function (Blueprint $table) {
            $table->id();
            $table->string('domain', 255);
            $table->string('resolved_ip', 45)->nullable();
            $table->string('ssl_status', 50)->nullable();
            $table->unsignedSmallInteger('http_status')->nullable();
            $table->timestamp('checked_at');
            $table->string('user_ip', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();

            $table->index('domain');
            $table->index('checked_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('search_histories');
    }
};
