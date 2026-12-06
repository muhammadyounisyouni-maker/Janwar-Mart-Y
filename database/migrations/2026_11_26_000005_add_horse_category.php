<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::table('categories')->insertOrIgnore([
            'key' => 'horse',
            'name_ur' => 'گھوڑا',
            'name_en' => 'Horse',
            'icon' => '🐎',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('categories')->where('key', 'horse')->whereNotExists(function ($query) {
            $query->selectRaw('1')
                ->from('listings')
                ->whereColumn('listings.category_id', 'categories.id');
        })->delete();
    }
};
