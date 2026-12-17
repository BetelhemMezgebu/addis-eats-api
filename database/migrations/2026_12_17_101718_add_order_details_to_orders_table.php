
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('area');
            $table->string('delivery_type');
            $table->string('driver_note')->nullable();
            $table->string('contact');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('promo_code')->nullable();
            $table->unsignedBigInteger('total_price')->default(0);
            $table->string('status')->default('pending');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn([
                'user_id',
                'area',
                'delivery_type',
                'driver_note',
                'contact',
                'phone',
                'email',
                'promo_code',
                'total_price',
                'status',
            ]);
        });
    }
};
