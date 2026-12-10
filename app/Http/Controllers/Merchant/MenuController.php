<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        return view('merchant.menus.index', [
            'menus' => $request->user()->merchant()->firstOrFail()->menus()->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('merchant.menus.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:1'],
            'category' => ['required', Rule::in(Menu::CATEGORIES)],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $request->user()->merchant()->firstOrFail()->menus()->create([
            'name' => $data['name'],
            'description' => $data['description'],
            'price' => $data['price'],
            'category' => $data['category'],
            'image_path' => $request->file('image')->store('menus', 'public'),
            'is_available' => $request->boolean('is_available'),
        ]);

        return redirect()->route('merchant.menus.index')->with('status', 'Menu ditambahkan.');
    }

    public function edit(Request $request, Menu $menu): View
    {
        $this->ensureOwned($request, $menu);

        return view('merchant.menus.edit', ['menu' => $menu]);
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $this->ensureOwned($request, $menu);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:1'],
            'category' => ['required', Rule::in(Menu::CATEGORIES)],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $oldImage = $menu->image_path;

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('menus', 'public');
        }

        unset($data['image']);

        $menu->update([
            ...$data,
            'is_available' => $request->boolean('is_available'),
        ]);

        if (isset($data['image_path']) && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('merchant.menus.index')->with('status', 'Menu diperbarui.');
    }

    public function toggleAvailability(Request $request, Menu $menu): RedirectResponse
    {
        $this->ensureOwned($request, $menu);

        $menu->update(['is_available' => ! $menu->is_available]);

        return redirect()->route('merchant.menus.index')->with('status', 'Ketersediaan menu diperbarui.');
    }

    public function destroy(Request $request, Menu $menu): RedirectResponse
    {
        $this->ensureOwned($request, $menu);

        if ($menu->image_path) {
            Storage::disk('public')->delete($menu->image_path);
        }

        $menu->delete();

        return redirect()->route('merchant.menus.index')->with('status', 'Menu dihapus.');
    }

    private function ensureOwned(Request $request, Menu $menu): void
    {
        abort_unless(
            $menu->merchant_id === $request->user()->merchant()->firstOrFail()->id,
            404
        );
    }
}
