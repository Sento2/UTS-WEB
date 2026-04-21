<?php

namespace App\Models;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schemas\Blueprint;
use Illuminate\Support\Fascades\Schema;

return new class extends Migration {
    
    Public function up() : void 
    {
        Schema::create('product', function (Blueprint $table){
            $table->id();
            $table->string('name');
            $table->string('price');
            $table->string('stock');
            $table->string('description');
            $table->date('created_at');
            $table->date('update_at');
            $table->foreignId('categories_id')->constrained(
                table: 'categories',
                column:'id',
                indexName:'categories_product_id'
            )->onUpdate('cascade')->onDelete('restrict');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExist('products');
    }
};
