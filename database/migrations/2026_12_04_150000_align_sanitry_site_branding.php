<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Normalize legacy demo / vendor site titles for Sanitry deployments.
     */
    public function up(): void
    {
        $brand = 'Sanitry';

        if (Schema::hasTable('general_settings')) {
            DB::table('general_settings')->whereIn('site_title', [
                'Pharmacy Management',
                'Pharmacy',
                'SalePro POS SaaS',
                'SalePro',
                'AY Electronics',
                'lioncoders',
            ])->update([
                'site_title' => $brand,
            ]);

            DB::table('general_settings')->where('site_title', 'like', '%Pharmacy%')->update([
                'site_title' => $brand,
            ]);

            DB::table('general_settings')->whereNotIn('theme', [
                'default.css',
                'green.css',
                'blue.css',
                'dark.css',
            ])->update([
                'theme' => 'default.css',
            ]);

            $logo = DB::table('general_settings')->value('site_logo');
            if ($logo && ! is_file(public_path('logo'.DIRECTORY_SEPARATOR.$logo))) {
                DB::table('general_settings')->update(['site_logo' => null]);
            }
        }

        if (Schema::hasTable('invoice_settings')) {
            DB::table('invoice_settings')
                ->where(function ($query) {
                    $query->whereIn('header_text', [
                        'Pharmacy Management',
                        'Pharmacy',
                        'SalePro',
                        'AY Electronics',
                    ])->orWhere('header_text', 'like', '%Pharmacy%');
                })
                ->update(['header_text' => $brand]);
        }

        Cache::forget('general_setting');
    }

    public function down(): void
    {
        //
    }
};