<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssetRequest;
use App\Models\Asset;
use Illuminate\Http\Request;

class AssetController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $assets = Asset::all();
        return $this->success($assets);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AssetRequest $request)
    {
        $asset = Asset::create([
            'name' => $request->input('name'),
            'symbol' => $request->input('symbol'),
            'type' => $request->input('type'),
            'currency' => $request->input('currency') ?? 'MYR',
        ]);

        return $this->success($asset, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $asset = Asset::findOrFail($id);
        return $this->success($asset);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AssetRequest $request, string $id)
    {
        $asset = Asset::findOrFail($id);
        $asset->update($request->only(['name', 'type']));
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
