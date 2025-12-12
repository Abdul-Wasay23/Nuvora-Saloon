<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            // only one row expected (site-wide). you can extend for branch/barber if needed.
            $table->time('opening_time')->nullable();
            $table->time('closing_time')->nullable();
            $table->json('default_working_days')->nullable(); // ["Mon","Tue"...]
            $table->json('breaks')->nullable(); // [{start:"12:30",end:"13:00"}]
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('schedules');
    }
};
