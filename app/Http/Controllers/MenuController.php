<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;



class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $menus=Menu::query()
            ->when($request->category, function($request, $category){

            })
        ->get();
        return view('menus.index', compact('menus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('menus.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|max:255',
            'description' => 'nullable|string|max:255',
            'availability' => 'required|string|max:255',
        ]);

        Menu::create($validated);
        return redirect()->route('menus.index')->with('success', 'Menu added successfully!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Menu $menu)
    {
        return view('menus.edit', compact('menu'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|max:255',
            'description' => 'nullable|string|max:255',
            'availability' => 'required|string|max:255',
        ]);
        $menu->update($validated);
        return redirect()->route('menus.index')->with('success', 'Menu updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('menus.index')->with('success', 'Menu deleted successfully!');
    }

    public function exportCsv()
    {
        $menus = Menu::all();

        $filename = 'menu-' . date('Y-m-d-His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($menus) {
            $file = fopen('php://output', 'w');

            fputcsv($file, ['ID', 'Item Name', 'Category', 'Price', 'Description', 'Availability']);

            foreach ($menus as $menu) {
                fputcsv($file, [
                    $menu->id,
                    $menu->item_name,
                    $menu->category,
                    $menu->price,
                    $menu->description,
                     $menu->availability
       
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }
}
