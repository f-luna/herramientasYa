<?php

namespace App\Http\Controllers\Site;

use App\Models\Category;
use App\Models\Tool;
use Illuminate\Contracts\View\View;

class HomeController
{
    public function __invoke(): View
    {
        $featuredTools = Tool::query()
            ->visible()
            ->featured()
            ->with('category')
            ->ordered()
            ->limit(3)
            ->get();

        $recentTools = Tool::query()
            ->visible()
            ->with('category')
            ->latest('published_at')
            ->limit(3)
            ->get();

        $categories = Category::query()
            ->active()
            ->ordered()
            ->withCount(['tools' => fn ($query) => $query->visible()])
            ->get();

        return view('site.home', compact('featuredTools', 'recentTools', 'categories'));
    }
}
