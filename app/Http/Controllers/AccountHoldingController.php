<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Holding;
use Illuminate\Http\Request;
use App\Http\Requests\Holdings\HoldingRequest;
use App\Http\Requests\Holdings\BulkHoldingRequest;
use App\Http\Resources\AccountHoldingResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class AccountHoldingController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, Account $account): JsonResponse
    {
        // Check if the account belongs to the authenticated user
        if ($account->user_id !== $request->user()->id) {
            return $this->error('No permission to access this account.', 403);
        }
        
        $query = Holding::query()
                    ->with(['account', 'user'])
                    ->whereHas('account', function ($q) use ($account) {
                        $q->where('id', $account->id);
                    });

        // Filter by month or year if provided as query parameters
        if ($request->query('month') && $request->query('year')) {
            $query->where('month', $request->query('month'))
              ->where('year', $request->query('year'));
        } elseif ($request->query('month')) {
            $query->where('month', $request->query('month'));
        } elseif ($request->query('year')) {
            $query->where('year', $request->query('year'));
        }

        // Order by year, month and created_at
        $holdings = $query->orderBy('year', 'desc')
                        ->orderBy('month', 'desc')
                        ->orderBy('created_at', 'desc')
                        ->paginate($request->get('per_page', 15));
        
        // return $this->success($holdings);
        return $this->success(AccountHoldingResource::collection($holdings));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(HoldingRequest $request, Account $account): JsonResponse
    {        
        // Check if the account belongs to the authenticated user
        if ($account->user_id !== $request->user()->id) {
            return $this->error('No permission to access this account.', 403);
        }

        // Check if holding already exists
        $existingHolding = Holding::where('account_id', $account->id)
            ->where('year', $request->year)
            ->where('month', $request->month)
            ->where('user_id', $request->user()->id)
            ->first();
            
        if ($existingHolding) {
            return $this->error('Record already exists for this timeframe.', 409, new AccountHoldingResource($existingHolding));
        }
        
        // Create new holding
        $holding = Holding::create([
            'account_id' => $account->id,
            'amount' => $request->amount,
            'month' => $request->month,
            'year' => $request->year,
            'user_id' => $request->user()->id,
        ]);        
        
        // Load relationships for response
        // $holding->load(['asset', 'user']);

        return $this->success($holding, 'Holding created successfully', 201);
        
    }

    /**
     * Store multiple holdings for an account.
     */
    public function bulkStore(BulkHoldingRequest $request, Account $account): JsonResponse
    {
        // Check if the account belongs to the authenticated user
        if ($account->user_id !== $request->user()->id) {
            return $this->error('No permission to access this account.', 403);
        }

        $userId = $request->user()->id;
        $createdHoldings = [];
        $errors = [];
        $skipped = [];

        DB::beginTransaction();
        
        try {
            foreach ($request->all() as $index => $holdingData) {
                // Check if holding already exists for this specific month/year
                $existingHolding = Holding::where('account_id', $account->id)
                    ->where('year', $holdingData['year'])
                    ->where('month', $holdingData['month'])
                    ->where('user_id', $userId)
                    ->first();
                
                if ($existingHolding) {
                    $skipped[] = [
                        'index' => $index,
                        'month' => $holdingData['month'],
                        'year' => $holdingData['year'],
                        'amount' => $holdingData['amount'],
                        'reason' => 'Record already exists for this month/year',
                        'existing_id' => $existingHolding->id
                    ];
                    continue;
                }
                
                try {
                    // Create new holding
                    $holding = Holding::create([
                        'account_id' => $account->id,
                        'amount' => $holdingData['amount'],
                        'month' => $holdingData['month'],
                        'year' => $holdingData['year'],
                        'user_id' => $userId,
                    ]);
                    
                    $createdHoldings[] = $holding;
                } catch (\Exception $e) {
                    $errors[] = [
                        'index' => $index,
                        'month' => $holdingData['month'],
                        'year' => $holdingData['year'],
                        'amount' => $holdingData['amount'],
                        'error' => 'Failed to create holding: ' . $e->getMessage()
                    ];
                }
            }
            
            DB::commit();
            
            $response = [
                'created' => count($createdHoldings),
                'skipped' => count($skipped),
                'errors' => count($errors),
                'data' => [
                    'created_holdings' => $createdHoldings,
                    'skipped_holdings' => $skipped,
                    'error_holdings' => $errors
                ]
            ];
            
            $message = sprintf(
                'Bulk operation completed. Created: %d, Skipped: %d, Errors: %d',
                count($createdHoldings),
                count($skipped),
                count($errors)
            );
            
            // Return appropriate status code based on results
            if (count($createdHoldings) > 0 && count($errors) === 0) {
                $statusCode = 201; // All successful
            } elseif (count($createdHoldings) > 0 && count($errors) > 0) {
                $statusCode = 207; // Partial success
            } else {
                $statusCode = 422; // No items created
            }
            
            return $this->success($response, $message, $statusCode);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error('Bulk creation failed: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
