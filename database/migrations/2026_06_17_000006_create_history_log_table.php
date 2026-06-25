<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration{
    public function up() : void{
        Schema::create('logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('company_users');
            $table->string('action');
            $table->foreignId('action_with')->constrained('company_requests', 'id');
            $table->timestamps();
        });
    }
    public function down() : void{
        Schema::dropIfExists('logs');
    }
};
