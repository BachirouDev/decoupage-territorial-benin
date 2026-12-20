<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = config('decoupage-territorial.tables');

        Schema::create($tables['departements'], function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->timestamps();
        });

        Schema::create($tables['communes'], function (Blueprint $table) use ($tables) {
            $table->id();
            $table->foreignId('departement_id')->constrained($tables['departements'])->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->timestamps();
        });

        Schema::create($tables['arrondissements'], function (Blueprint $table) use ($tables) {
            $table->id();
            $table->foreignId('commune_id')->constrained($tables['communes'])->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('slug', 150);
            $table->timestamps();

            $table->unique(['commune_id', 'slug']);
        });

        Schema::create($tables['quartiers'], function (Blueprint $table) use ($tables) {
            $table->id();
            $table->foreignId('arrondissement_id')->constrained($tables['arrondissements'])->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('slug', 150);
            $table->timestamps();

            $table->unique(['arrondissement_id', 'slug']);
        });
    }

    public function down(): void
    {
        $tables = config('decoupage-territorial.tables');

        Schema::dropIfExists($tables['quartiers']);
        Schema::dropIfExists($tables['arrondissements']);
        Schema::dropIfExists($tables['communes']);
        Schema::dropIfExists($tables['departements']);
    }
};
