<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('last_name')->nullable();
            $table->string('full_name');
            $table->string('phone')->nullable();
            $table->string('telegram')->nullable();
            $table->string('gmail')->nullable();
            $table->string('shipping')->nullable();
            $table->string('commune')->nullable();
            $table->string('phum')->nullable();
            $table->string('district')->nullable();
            $table->string('province')->nullable();
            $table->decimal('total', 12, 2)->default(0);
            $table->string('payment_method')->default('acleada_qr');
$table->string('payment_image')->nullable();
$table->string('payment_status')->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
}
