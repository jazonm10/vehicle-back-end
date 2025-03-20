<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ItemController extends Controller implements HasMiddleware
{

    public static function middleware () 
    {
        return [
            new Middleware('auth:sanctum', except: [])
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filter = $request->input('filter');

        $user = Item::query();
        $user->whereNotIn('id', [1]);
        $user->where(function ($query) use ($filter) {
            $query->where('name', 'like', '%'.$filter.'%');
        });
        
        return $user->paginate($request->input('per_row'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $item = Item::create([
            'name' => $request->get('name'),
            'quantity' => $request->get('quantity'),
            'price' => $request->get('price')
        ]);

        return [
            'item' => $item
        ];
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Item $item)
    {
        $item = Item::find($item->id);
        $item->update([
            'name' => $request->get('name'),
            'quantity' => $request->get('quantity'),
            'price' => $request->get('price')
        ]);

        return [
            'item' => $item
        ];
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        //
    }
}
