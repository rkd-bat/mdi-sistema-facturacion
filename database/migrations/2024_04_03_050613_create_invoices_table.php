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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('client');
            $table->string('email');
            $table->string('tel');
            $table->string('address');
            $table->string('city');
            $table->string('zip');
            // $table->integer('id_item');
            $table->decimal('unitPrice');
            $table->integer('qty');
            $table->decimal('total');
            $table->decimal('grandTotal');
            $table->timestamps();

            $table->foreignId('id_item')
                ->nullable()
                ->constrained('items')
                ->cascadeOnUpdate()
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
