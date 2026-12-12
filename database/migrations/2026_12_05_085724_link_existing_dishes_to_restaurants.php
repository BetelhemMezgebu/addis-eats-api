<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    $restaurants = DB::table('restaurants')->get();

    foreach ($restaurants as $restaurant) {
        DB::table('dishes')
            ->where('restaurant', $restaurant->name)
            ->update(['restaurant_id' => $restaurant->id]);
    }
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    $restaurants = DB::table('restaurants')->get();

    foreach ($restaurants as $restaurant) {
        DB::table('dishes')
            ->where('restaurant', $restaurant->name)
            ->where('restaurant_id', $restaurant->id)
            ->update(['restaurant_id' => null]);
    }
}
};
