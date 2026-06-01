// filepath: c:\Users\Jelle\Desktop\Enigma\Enigma-Budget-Site\Project\database\migrations\2026_05_30_000000_create_events_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('location')->nullable();
            $table->date('event_date')->nullable();
            $table->string('type')->nullable();
            $table->decimal('profit_loss', 10, 2)->default(0);
            $table->string('idea_from')->nullable();
            $table->timestamps();
            $table->string('status')->default('Draft');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
        Schema::dropIfExists('drafts');
    }
};