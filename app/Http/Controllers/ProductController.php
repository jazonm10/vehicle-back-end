<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use Illuminate\Http\Request;

class ProductController extends Controller implements HasMiddleware
{
    public static function middleware () 
    {
        return [
            new Middleware('auth:sanctum', except: ['index', 'show', 'store'])
        ];
    }
    /**
     * Get all production segment with process
     * 
     * @OA\Get(
     *     path="/api/production-segment",
     *     summary="",
     *     tags={"Production Segment"},
     *     @OA\Parameter(
     *         name="filter",
     *         in="query",
     *         required=false,
     *         description="Search name of the production segment",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="with_segment",
     *         in="query",
     *         required=false,
     *         description="product with segment",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="with_process",
     *         in="query",
     *         required=true,
     *         description="product with process - prerequiste for with_segment",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Successful operation"),
     * )
     */
    public function index(Request $request)
    {
        $filter = $request->input('filter');
        $bom_item = $request->input('bom_item');
        
        $with_segment = $request->input('with_segment');
        $with_process = $request->input('with_process');

        $respond = Product::where(function ($query) use ($filter) {
            if ($filter) {
                $query->where('descripion', 'like', '%'.$filter.'%');
            }
        });

        if ($bom_item) {
            $respond->where('bom_item', $bom_item);
        }

        if ($with_segment) {
            $respond->with(['segment' => function ($q) use ($with_process) {
                if ($with_process) {
                    $q->with(['process']);
                }
            }]);
        }

        return $respond->paginate($request->input('per_row'));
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
        $fields = $request->validate([
            'description' => 'required',
            'bom_item' => 'required',
            'bom_revision_number' => 'required'
        ]);

        $result = Product::create($fields);

        if ($result) {
            return response($result, 201);
        } else {
            return response('Their seems to be a problem, with the request.', 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $result = Product::find($product->id);
        $result->update($request->all());
        if ($result) {
            return response($result, 201);
        } else {
            return response('Their seems to be a problem, with the request.', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //
    }
}
