<?php

namespace App\Http\Controllers;

use App\Models\Holding;
use Illuminate\Http\Request;

class HoldingController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data = Holding::query()
                ->with(['account', 'user'])
                ->where('user_id', auth()->id())
                ->paginate($request->get('per_page', 15));
        
        return $this->paginated($data);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = Holding::query()
                ->with(['account', 'user'])
                ->where('user_id', auth()->id())
                ->findOrFail($id);

        return $this->success($data);
    }

}
