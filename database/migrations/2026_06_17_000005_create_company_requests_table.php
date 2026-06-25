<?php
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration{
    public function up() : void{
        Schema::create('company_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('company_users');
            $table->foreignId('address_id')->constrained('company_addresses');
            $table->foreignId('created_by')->constrained('company_users');
            $table->unsignedInteger('entrance')->nullable();
            $table->date('date');
            $table->time('time');
            $table->string('employee_name')->nullable(); // ???
            $table->string('work_type');
            $table->boolean('is_emergency')->default(false);
            $table->string('apartment')->nullable();
            $table->string('project_number')->nullable();
            $table->string('status')->default('new');
            $table->timestamps();
        });
    }
    public function down() : void{
        Schema::dropIfExists('company_requests');
    }
};
