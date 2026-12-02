<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $networks = ['facebook', 'instagram', 'youtube', 'linkedin', 'tiktok', 'twitter', 'whatsapp'];

    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->json('social_links')->nullable()->after('working_hours');
        });

        $row = DB::table('site_settings')->first();

        if ($row) {
            $links = [];
            foreach ($this->networks as $network) {
                if (! empty($row->{$network})) {
                    $links[] = ['network' => $network, 'url' => $row->{$network}];
                }
            }

            DB::table('site_settings')->where('id', $row->id)->update([
                'social_links' => json_encode($links),
            ]);
        }

        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn($this->networks);
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            foreach ($this->networks as $network) {
                $table->string($network)->nullable();
            }
            $table->dropColumn('social_links');
        });
    }
};
