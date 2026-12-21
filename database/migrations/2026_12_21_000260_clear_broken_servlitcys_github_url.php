<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('projects')
            ->where('name', 'Servlitcys')
            ->where('github_url', 'https://github.com/JaderGabriel/serventec-servlitcys')
            ->update(['github_url' => null]);
    }

    public function down(): void
    {
        DB::table('projects')
            ->where('name', 'Servlitcys')
            ->whereNull('github_url')
            ->update(['github_url' => 'https://github.com/JaderGabriel/serventec-servlitcys']);
    }
};
