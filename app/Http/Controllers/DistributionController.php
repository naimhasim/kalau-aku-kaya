<?php

namespace App\Http\Controllers;

use App\Models\Distribution;
use Illuminate\Http\Request;

class DistributionController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $distributions = Distribution::all();
        return $this->success($distributions);
    }
    
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $distribution = Distribution::findOrFail($id);
        return $this->success($distribution);
    }
    
}
