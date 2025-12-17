<?php

namespace App\Helpers;

use App\Models\SeoSetting;

class SeoHelper
{
    public static function render($page = 'home', $dynamicData = [])
    {
        // 1. Ambil data dari DB
        $seo = SeoSetting::where('page_name', $page)->first();

        // 2. Setup Default (Fallback jika DB kosong)
        $data = [
            'title' => $seo->meta_title ?? 'Enterize Consulting',
            'description' => $seo->meta_description ?? 'Solusi IT Terpercaya',
            'keywords' => $seo->meta_keywords ?? 'software house, it consultant',
            'image' => $seo->og_image ? asset($seo->og_image) : asset('assets/images/default-share.jpg'),
            'url' => url()->current()
        ];

        // 3. Override jika ada data dinamis (misal: Judul Artikel Blog)
        if (!empty($dynamicData)) {
            $data = array_merge($data, $dynamicData);
        }

        return (object) $data;
    }
}
