<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('notification_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subscriber_id')->constrained();
            $table->string('status')->default('queued');
            $table->timestamps();
            $table->index('subscriber_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_messages');
    }
};
