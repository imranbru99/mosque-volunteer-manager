<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('khidmah_shifts', function (Blueprint $table) {
            $table->id();
            $table->string('volunteer');
            $table->date('shift_on')->nullable();
            $table->string('duty');
            $table->string('masjid_name');
            $table->boolean('confirmed')->default(false);
            $table->unsignedInteger('hours')->default(0);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('khidmah_shifts');
    }
};
