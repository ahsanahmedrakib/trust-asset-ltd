<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->json('details')->nullable()->after('description');
            $table->json('features')->nullable()->after('details');
            $table->json('gallery')->nullable()->after('features');
            $table->string('location_map')->nullable()->after('gallery');
            $table->string('floor_plan')->nullable()->after('location_map');
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn(['details', 'features', 'gallery', 'location_map', 'floor_plan']);
        });
    }
};
