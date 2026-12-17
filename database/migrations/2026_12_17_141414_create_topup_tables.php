<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->string('role')->default('user'));
        Schema::create('games', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->timestamps();
        });
        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('game_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->unsignedInteger('price');
            $t->timestamps();
        });
        Schema::create('transactions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('game_name');
            $t->string('product_name');
            $t->unsignedInteger('price');
            $t->string('player_id');
            $t->string('payment');
            $t->string('status')->default('Menunggu');
            $t->boolean('hidden_admin')->default(false);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('products');
        Schema::dropIfExists('games');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};