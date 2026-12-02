<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weight_marks', function (Blueprint $table) {
            $table->id();
            $table->date('for_date')->nullable();
            $table->decimal('kilos', 12, 2)->default(0);
            $table->boolean('fasted')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weight_marks');
    }
};
