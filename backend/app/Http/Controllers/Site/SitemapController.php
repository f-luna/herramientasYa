<?php

namespace App\Http\Controllers\Site;

use App\Models\Category;
use App\Models\Tool;
use Illuminate\Http\Response;

class SitemapController
{
    public function __invoke(): Response
    {
        $categories = Category::query()->active()->ordered()->get();
        $tools = Tool::query()->visible()->orderByDesc('updated_at')->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .view('site.sitemap', compact('categories', 'tools'))->render();

        return response($xml)
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
