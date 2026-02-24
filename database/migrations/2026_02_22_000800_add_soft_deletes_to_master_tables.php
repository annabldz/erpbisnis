<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->softDeletes()->after('updated_at');
        });

        Schema::table('departments', function (Blueprint $table) {
            $table->softDeletes()->after('updated_at');
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->softDeletes()->after('updated_at');
        });

        Schema::table('sales_orders', function (Blueprint $table) {
            $table->softDeletes()->after('updated_at');
        });

        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->softDeletes()->after('updated_at');
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('departments', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('sales_orders', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
