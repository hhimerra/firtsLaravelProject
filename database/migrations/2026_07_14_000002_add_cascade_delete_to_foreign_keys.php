<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('company_addresses', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
            $table->foreign('company_id')->references('id')->on('company_users')->onDelete('cascade');
        });

        Schema::table('company_requests', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
            $table->foreign('company_id')->references('id')->on('company_users')->onDelete('cascade');

            $table->dropForeign(['created_by']);
            $table->foreign('created_by')->references('id')->on('company_users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('company_addresses', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
            $table->foreign('company_id')->references('id')->on('company_users');
        });

        Schema::table('company_requests', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
            $table->foreign('company_id')->references('id')->on('company_users');

            $table->dropForeign(['created_by']);
            $table->foreign('created_by')->references('id')->on('company_users');
        });
    }
};
