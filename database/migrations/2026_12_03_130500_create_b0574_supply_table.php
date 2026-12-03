<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0574_supply', function (Blueprint $table) {
            $table->id();
            $table->string('supplier_name');
            $table->decimal('last_cost', 12, 2)->default(0);
            $table->unsignedInteger('lead_days')->default(0);
            $table->boolean('preferred')->default(false);
            $table->unsignedInteger('min_order')->default(0);
            $table->text('supply_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0574_supply');
    }
};
