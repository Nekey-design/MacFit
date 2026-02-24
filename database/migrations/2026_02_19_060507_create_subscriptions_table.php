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
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger(column:'user_id');
            $table->unsignedBigInteger(column:'bundle_id');

            $table->foreign(columns: 'user_id')->references(columns: 'id')->on(table: 'users');
            $table->foreign(columns: 'bundle_id')->references(columns: 'id')->on(table: 'bundles');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
