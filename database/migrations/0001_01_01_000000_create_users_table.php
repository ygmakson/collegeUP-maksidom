<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('fio');
            $table->string('login')->unique();
            $table->string('phone', 20);
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->default('customer'); // admin | customer | executor
            $table->boolean('is_blocked')->default(false);
            $table->string('block_reason')->nullable();
            // поля исполнителя (у заказчика пустые)
            $table->string('organization')->nullable();
            $table->string('city')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->text('description')->nullable();
            $table->text('contacts')->nullable();
            $table->string('photo')->nullable();
            $table->string('moderation')->default('Черновик'); // Черновик, На модерации, Одобрен, Отклонён, Заблокирован
            $table->string('reject_reason')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
