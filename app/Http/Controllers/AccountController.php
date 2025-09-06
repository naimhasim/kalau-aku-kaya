<?php

namespace App\Http\Controllers;

use App\Http\Requests\AccountRequest;
use App\Models\Account;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AccountController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $accounts = Account::where('user_id', auth()->id())->get();
        return $this->success($accounts);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AccountRequest $request)
    {
        // check if already exists
        $existingAccount = Account::where('user_id', auth()->id())
            ->where('asset_id', $request->input('asset_id'));

        if ($existingAccount->exists()) {
            return $this->error('Existing account already exist.', 409);
        }

        $account = Account::create([
            'name' => $request->input('name'),
            'principal_value' => $request->input('principal_value') ?? 0,
            'dividend_value' => $request->input('dividend_value') ?? 0,
            'investment_value' => $request->input('investment_value') ?? 0,
            'currency' => $request->input('currency') ?? 'MYR',
            'asset_id' => $request->input('asset_id'),
            'user_id' => auth()->id(),
        ]);

        return $this->success($account, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $account = Account::where('user_id', auth()->id())->find($id);
        return $this->success($account);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AccountRequest $request, string $id)
    {
        $account = Account::where('user_id', auth()->id())->find($id);
        if (!$account) {
            return $this->error('Account not found', 404);
        }

        // Get only the fields that exist in the request
        $data = $request->only(
            array_filter(
                ['name','principal_value', 'dividend_value', 'investment_value', 'currency'],
                fn($field) => $request->filled($field) // only include if field exists AND not null/empty
            )
        );

        $account->update($data);

        return $this->success($account);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
