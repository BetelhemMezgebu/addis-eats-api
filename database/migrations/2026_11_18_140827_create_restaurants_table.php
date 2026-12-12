<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    $restaurants = [
        'Yod Abyssinia',
        'Habesha 21',
        'Damas Hotel',
        'Kuriftu',
        'Habesha 2000',
    ];

    foreach ($restaurants as $name) {
        $id = DB::table('restaurants')->insertGetId([
            'name' => $name,
            'slug' => \Illuminate\Support\Str::slug($name),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('dishes')
            ->where('restaurant', $name)
            ->update(['restaurant_id' => $id]);
    }
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    DB::table('restaurants')
        ->whereIn('slug', [
            'yod-abyssinia',
            'habesha-21',
            'damas-hotel',
            'kuriftu',
            'habesha-2000',
        ])
        ->delete();
}
};
