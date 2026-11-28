<?php

use App\Models\Organization;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::table('organizations')
            ->where('slug', Organization::DEFAULT_SLUG)
            ->where('name', 'Koel')
            ->update(['name' => 'NoSpotify']);
    }

    public function down(): void
    {
        DB::table('organizations')
            ->where('slug', Organization::DEFAULT_SLUG)
            ->where('name', 'NoSpotify')
            ->update(['name' => 'Koel']);
    }
};
