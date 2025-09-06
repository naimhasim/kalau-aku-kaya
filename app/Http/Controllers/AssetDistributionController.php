<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssetDistributionRequest;
use App\Models\Asset;
use App\Models\Distribution;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AssetDistributionController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, Asset $asset): JsonResponse
    {   
        $distributions = $asset->distributions()->paginate($request->get('per_page', 15));
        return $this->paginated($distributions);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AssetDistributionRequest $request, Asset $asset)
    {
        $distribution = $asset
                            ->distributions()
                            ->create($request->only(['type', 'rate', 'distribution_date', 'financial_end_date']));

        return $this->success($distribution, 201);
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $distribution = Distribution::findOrFail($id);
        return $this->success($distribution);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AssetDistributionRequest $request, Asset $asset, string $id)
    {
        $distribution = $asset->distributions()->findOrFail($id);
        $distribution->update($request->only(['type', 'rate', 'distribution_date', 'financial_end_date']));
        return $this->success($distribution);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Asset $asset, string $id)
    {
        $distribution = $asset->distributions()->findOrFail($id);
        $distribution->delete();
        
        return $this->success('Deleted.', 204);
    }
}
