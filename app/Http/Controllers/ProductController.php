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
            new Middleware('auth:sanctum', except: ['index', 'show', 'store', 'clone', 'destroy'])
        ];
    }
    /**
     * Get all product template
     *
     * @OA\Get(
     *     path="/api/product",
     *     summary="",
     *     tags={"Product Template"},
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
     *         name="with_station",
     *         in="query",
     *         required=false,
     *         description="segment with station - prerequiste for with_segment",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="with_process",
     *         in="query",
     *         required=true,
     *         description="station with process - prerequiste for with_station",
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
        $with_station = $request->input('with_station');
        $with_process = $request->input('with_process');

        $respond = Product::where(function ($query) use ($filter) {
            if ($filter) {
                $query->where('description', 'like', '%'.$filter.'%');
            }
        });

        if ($bom_item) {
            $respond->where('bom_item', $bom_item);
        }

        if ($with_segment) {
            $respond->with(['segment' => function ($station) use ($with_station, $with_process) {
                if ($with_station) {
                    $station->with(['station' => function ($process) use ($with_process) {
                        if ($with_process) {
                            $process->with(['process']);
                        }
                    }]);
                }
            }, 'product_item']);
        } else {
            $respond->with(['product_item', 'status']);
        }

        return $respond->with(['media'])
        ->paginate($request->input('per_row'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * @OA\Post(
     *     path="/api/product",
     *     summary="Create a product template",
     *     description="Creates a user and returns the user data.",
     *     operationId="storeUser",
     *     tags={"Product Template"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"bom_item", "description", "bom_revision_number"},
     *             @OA\Property(property="bom_item", type="string", example="201-0246-01"),
     *             @OA\Property(property="description", type="string", example="500A Dispenser Sub-Assemblies Description"),
     *             @OA\Property(property="bom_revision_number", type="string", example="0000")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Product template successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="bom_item", type="string", example="201-0246-01"),
     *             @OA\Property(property="description", type="string", example="500A Dispenser Sub-Assemblies Description"),
     *             @OA\Property(property="bom_revision_number", type="string", example="0000")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error"
     *     )
     * )
     */
    public function store(Request $request)
    {
        $fields = $request->validate([
            'product_item_id' => 'required',
            'description' => 'required',
            'bom_item' => 'required',
            'bom_revision_number' => 'required',
        ]);

        $result = Product::create([
            'product_item_id' => $request->product_item_id,
            'description' => $request->description,
            'bom_item' => $request->bom_item,
            'bom_revision_number' => $request->bom_revision_number,
            'product_code' => $request->product_code,
            'product_status_id' => 1,
            'is_build_america_buy_america' => $request->is_build_america_buy_america ?? 0
        ]);

        $file = $request->hasFile('file');
        if ($file) {
            $result->addMedia($request->file('file'))
            ->toMediaCollection('product-traveler-template');
        }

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

    public function release(Request $request)
    {
        $product = Product::find($request->id);
        if ($product) {
            $product->update([
                'product_status_id' => 2
            ]);
        }
        return $product;
    }

    public function clone(Request $request)
    {
        $product = Product::with(['product_segment'])
        ->find($request->id);

        $new = $product->replicate();
        $new->product_status_id = 1;
        $new->bom_revision_number = sprintf("%02d", ((int) $product->bom_revision_number + 1));
        $new->save();

        foreach ($product->product_segment as $segment) {
            $newSegment = $segment->replicate();
            $newSegment->product_id = $new->id; // link to new order
            $newSegment->save();

            foreach ($segment->product_station as $station) {
                $newStation = $station->replicate();
                $newStation->product_segment_id = $newSegment->id; // link to new order
                $newStation->save();

                foreach ($station->getMedia('product-template') as $media) {
                    $media->copy($newStation, $media->collection_name);
                }

                foreach ($station->product_process as $process) {
                    $newProcess = $process->replicate();
                    $newProcess->product_segment_station_id = $newStation->id; // link to new order
                    $newProcess->save();

                    foreach ($process->product_sub_process as $sub_process) {
                        $newSubProcess = $sub_process->replicate();
                        $newSubProcess->product_segment_process_id = $newProcess->id; // link to new order
                        $newSubProcess->save();

                        foreach ($sub_process->product_segment_sub_process_internal_part_numbers as $part_number) {
                            $newPartNumber = $part_number->replicate();
                            $newPartNumber->product_segment_sub_process_id = $newSubProcess->id; // link to new order
                            $newPartNumber->save();
                        }
                        foreach ($sub_process->product_segment_sub_process_torques as $torque) {
                            $newTorque = $torque->replicate();
                            $newTorque->product_segment_sub_process_id = $newSubProcess->id; // link to new order
                            $newTorque->save();
                        }
                    }

                    foreach ($process->process_check_list as $check_list) {
                        $newCheckList = $check_list->replicate();
                        $newCheckList->product_segment_process_id = $newProcess->id; // link to new order
                        $newCheckList->save();
                    }
                }
            }
        }

    }

    /**
     * @OA\Put(
     *     path="/api/product/{id}",
     *     summary="Update an existing product template",
     *     description="Updates product template details by ID.",
     *     operationId="updateProductTemplate",
     *     tags={"Product Template"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Product Template ID",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"bom_item", "description", "bom_revision_number"},
     *             @OA\Property(property="bom_item", type="string", example="201-0246-01"),
     *             @OA\Property(property="description", type="string", example="500A Dispenser Sub-Assemblies Description"),
     *             @OA\Property(property="bom_revision_number", type="string", example="0000")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Product Template updated successfully",
     *         @OA\JsonContent(
     *             required={"bom_item", "description", "bom_revision_number"},
     *             @OA\Property(property="bom_item", type="string", example="201-0246-01"),
     *             @OA\Property(property="description", type="string", example="500A Dispenser Sub-Assemblies Description"),
     *             @OA\Property(property="bom_revision_number", type="string", example="0000")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Product Template not found"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error"
     *     )
     * )
     */
    public function update(Request $request, Product $product)
    {
        $result = Product::find($product->id);
        $result->update($request->all());

        // $file = $request->hasFile('file');
        // if ($file) {
        //     $result->clearMediaCollection('product'); // Delete old image
        //     $result->addMedia($request->file('file'))
        //     ->toMediaCollection('product', 'product'); // Add new image
        // }

        $file = $request->hasFile('file');
        if ($file) {
            // $result->clearMediaCollection('product-station'); // Delete old image
            // $result->addMedia($request->file('file'))
            // ->toMediaCollection('product-station', 'product-station'); // Add new image
            $result->clearMediaCollection('product-traveler-template'); // Delete old image
            $result->addMedia($request->file('file'))
            ->toMediaCollection('product-traveler-template');
        }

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
        $product->delete();
    }
}
