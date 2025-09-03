<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssetRequest;
use App\Models\Asset;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AssetController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $assets = Asset::where('user_id', auth()->id())->get();
        return $this->success($assets);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AssetRequest $request)
    {
        $asset = Asset::create([
            'name' => $request->input('name'),
            'type' => $request->input('type'),
            'amount' => $request->input('amount') ?? 0,
            'user_id' => auth()->id(),
        ]);
        
        return $this->success($asset);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $asset = Asset::where('user_id', auth()->id())->find($id);
        return $this->success($asset);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AssetRequest $request, string $id)
    {
        $asset = Asset::where('user_id', auth()->id())->find($id);
        if (!$asset) {
            return $this->error('Asset not found', 404);
        }

        // Get only the fields that exist in the request
        $data = $request->only(
            array_filter(
                ['name', 'type', 'amount'],
                fn($field) => $request->filled($field) // only include if field exists AND not null/empty
            )
        );
        
        $asset->update($data);

        return $this->success($asset);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
