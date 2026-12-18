<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->string('name');                      
            $table->decimal('price', 8, 2);              
            $table->string('billing_cycle');             
            $table->date('next_payment_date');         
            $table->string('category');                   
            $table->boolean('is_trial')->default(false);  
            $table->timestamps();                        
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};