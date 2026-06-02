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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->timestamp('appointment_at')->comment('UTC time.');
            $table->text('description')->nullable();
            // in future - instead of having notification_method as a string column - we may have a new table notification_methods and use notification_method_id instead
            $table->string('notification_method')->comment('sms|email'); // sms, email, push, etc. Not enum to prevent future migrations.
            $table->timestamps();

            $table->unique('appointment_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
