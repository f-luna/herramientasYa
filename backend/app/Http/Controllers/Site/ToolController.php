<?php

namespace App\Http\Controllers\Site;

use App\Models\Category;
use App\Models\Tool;
use App\Support\ToolRegistry;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class ToolController
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $tools = Tool::query()
            ->visible()
            ->with('category')
            ->search($search)
            ->ordered()
            ->paginate(9)
            ->withQueryString();

        return view('site.tools.index', [
            'tools' => $tools,
            'categories' => $this->categories(),
            'activeCategory' => null,
            'search' => $search,
        ]);
    }

    public function category(Request $request, Category $category): View
    {
        abort_unless($category->is_active, 404);

        $search = trim((string) $request->query('q', ''));

        $tools = Tool::query()
            ->visible()
            ->where('category_id', $category->getKey())
            ->with('category')
            ->search($search)
            ->ordered()
            ->paginate(9)
            ->withQueryString();

        return view('site.tools.index', [
            'tools' => $tools,
            'categories' => $this->categories(),
            'activeCategory' => $category,
            'search' => $search,
        ]);
    }

    public function show(Tool $tool): View
    {
        $tool->load(['category', 'images']);

        abort_unless($tool->isVisible(), 404);

        $toolComponent = app(ToolRegistry::class)->component($tool->component_key);

        abort_unless($toolComponent && class_exists($toolComponent), 404);

        $relatedTools = Tool::query()
            ->visible()
            ->where('category_id', $tool->category_id)
            ->whereKeyNot($tool->getKey())
            ->with('category')
            ->ordered()
            ->limit(3)
            ->get();

        return view('site.tools.show', compact('tool', 'toolComponent', 'relatedTools'));
    }

    /**
     * @return Collection<int, Category>
     */
    private function categories(): Collection
    {
        return Category::query()
            ->active()
            ->ordered()
            ->withCount(['tools' => fn ($query) => $query->visible()])
            ->get();
    }
}
