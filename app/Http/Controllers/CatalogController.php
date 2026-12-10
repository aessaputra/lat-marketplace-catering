<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Merchant;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = $this->queryString($request, 'q');
        $location = $this->queryString($request, 'location');
        $category = $this->queryString($request, 'category');
        $category = in_array($category, Menu::CATEGORIES, true) ? $category : null;

        $merchants = Merchant::query()
            ->with(['menus' => fn ($query) => $query
                ->where('is_available', true)
                ->when($category, fn ($query) => $query->where('category', $category))
                ->orderBy('name')])
            ->whereHas('menus', fn ($query) => $query->where('is_available', true))
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where(function ($query) use ($keyword) {
                    $query->whereLike('company_name', "%{$keyword}%")
                        ->orWhereLike('description', "%{$keyword}%")
                        ->orWhereHas('menus', fn ($query) => $query->where('is_available', true)->whereLike('name', "%{$keyword}%"));
                });
            })
            ->when($location !== '', fn ($query) => $query->whereLike('address', "%{$location}%"))
            ->when($category, fn ($query) => $query->whereHas('menus', fn ($query) => $query->where('is_available', true)->where('category', $category)))
            ->orderBy('company_name')
            ->get();

        return view('catalog.index', compact('merchants', 'keyword', 'location', 'category'));
    }

    private function queryString(Request $request, string $key): string
    {
        $value = $request->query($key);

        return is_string($value) ? trim($value) : '';
    }
}
