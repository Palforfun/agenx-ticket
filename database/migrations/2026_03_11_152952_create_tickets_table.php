<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTicketsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('tickets', function (Blueprint $table) {
        $table->id();
        $table->string('ticket_code')->unique();
        $table->string('full_name');
        $table->string('email');
        $table->string('phone', 20);
        $table->enum('gender', ['L', 'P'])->nullable();
        $table->date('birth_date')->nullable();
        $table->text('address')->nullable();
        $table->string('identity_number', 50)->nullable();
        $table->string('concert_name')->default('Konser Agen X 2026');
        $table->string('ticket_type')->default('Regular');
        $table->decimal('price', 12, 2)->default(0);
        $table->enum('status', ['booked', 'checked_in'])->default('booked');
        $table->timestamp('checked_in_at')->nullable();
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
        Schema::dropIfExists('tickets');
    }
}
