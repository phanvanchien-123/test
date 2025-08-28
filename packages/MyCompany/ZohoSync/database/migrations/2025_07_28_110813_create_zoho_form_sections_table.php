<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('zoho_form_sections', function (Blueprint $table) {
            $table->id(); 
            $table->foreignId('form_id')->constrained('sync_forms_zoho')->onDelete('cascade');
            $table->string('display_name');
            $table->string('section_label'); 
            $table->string('custom_table')->nullable(); 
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
        Schema::dropIfExists('zoho_form_sections');
    }
};
