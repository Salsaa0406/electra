<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('criteria', function (Blueprint $table) {
            $table->string('field')->nullable()->unique();
            $table->decimal('weight', 10, 6)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('criteria', function (Blueprint $table) {
            $table->dropUnique(['field']);
            $table->dropColumn('field');
            $table->decimal('weight', 10, 6)->nullable(false)->change();
        });
    }
};
