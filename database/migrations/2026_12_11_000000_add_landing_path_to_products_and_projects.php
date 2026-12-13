<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('landing_path')->nullable()->after('slug');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->string('landing_path')->nullable()->after('slug');
        });
    }

    public function down(): void
    {
        Schema::table('products', fn (Blueprint $table) => $table->dropColumn('landing_path'));
        Schema::table('projects', fn (Blueprint $table) => $table->dropColumn('landing_path'));
    }
};
