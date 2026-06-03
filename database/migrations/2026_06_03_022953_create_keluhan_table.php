<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keluhan', function (Blueprint $table) {
            $table->id();
            $table->text('keluhan');
            $table->enum('status', [
                'sent',
                'review',
                'pn-progress',
                'approved',
                'rejected'
            ]);

            $table->text('rejected_reason')->nullable();

            $table->foreignId('masyarakat_id')
                  ->constrained('masyarakats')
                  ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keluhan');
    }
};