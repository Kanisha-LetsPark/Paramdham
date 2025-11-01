<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEventSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('event_settings', function (Blueprint $table) {
            $table->id();
            $table->string('event_id'); // Foreign key for event ID
            $table->string('event_name'); // Column for event name
            $table->string('location');
            $table->text('form_fields'); // Column for form fields, using text for larger data
            $table->string('header_name')->nullable(); // Column for header name
            $table->string('header_logo')->nullable(); // Column for header logo (optional)
            $table->string('header_subtext')->nullable(); // Column for header subtext (optional)
            $table->text('notes')->nullable();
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
        Schema::dropIfExists('event_settings');
    }
}
