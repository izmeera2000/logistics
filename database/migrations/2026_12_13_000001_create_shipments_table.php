<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table): void {
            $table->id();
            $table->string('mbl_number', 80);
            $table->string('house_bl_number', 80)->unique();
            $table->string('port_of_loading', 160);
            $table->string('origin', 160);
            $table->date('eta')->nullable();
            $table->date('etd')->nullable();
            $table->text('product_description');
            $table->string('carrier', 160)->nullable();
            $table->string('warehouse', 160)->nullable();
            $table->text('warehouse_address')->nullable();
            $table->string('transporter', 160)->nullable();
            $table->string('consignee', 160);
            $table->string('status', 30)->default('in_transit');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
