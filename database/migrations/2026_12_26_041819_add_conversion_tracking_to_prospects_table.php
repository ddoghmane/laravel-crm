<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('prospects', function (Blueprint $table) {
            $table->foreignId('client_id')
                ->nullable()
                ->unique()
                ->constrained('clients')
                ->restrictOnDelete();

            $table->timestamp('converted_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('prospects', function (Blueprint $table) {
            $table->dropForeign(['client_id']);
            $table->dropUnique(['client_id']);
            $table->dropColumn(['client_id', 'converted_at']);
        });
    }
};
