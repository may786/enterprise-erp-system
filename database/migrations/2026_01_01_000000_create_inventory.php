<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
    public function up(): void {
        Schema::create('products',function(Blueprint $t){$t->id();$t->string('sku')->unique();$t->string('name');$t->unsignedInteger('stock')->default(0);$t->unsignedInteger('cost_cents');$t->unsignedInteger('price_cents');$t->timestamps();});
        Schema::create('movements',function(Blueprint $t){$t->id();$t->foreignId('product_id')->constrained()->restrictOnDelete();$t->string('kind');$t->unsignedInteger('quantity');$t->unsignedBigInteger('amount_cents');$t->timestamp('created_at');});
        DB::table('products')->insert([
          ['sku'=>'MON-24','name'=>'24 inch Monitor','stock'=>15,'cost_cents'=>35000,'price_cents'=>49900],
          ['sku'=>'KEY-M','name'=>'Mechanical Keyboard','stock'=>24,'cost_cents'=>8500,'price_cents'=>12900],
          ['sku'=>'USB-C','name'=>'USB-C Dock','stock'=>5,'cost_cents'=>12000,'price_cents'=>17900],
        ]);
    }
    public function down(): void {Schema::dropIfExists('movements');Schema::dropIfExists('products');}
};
