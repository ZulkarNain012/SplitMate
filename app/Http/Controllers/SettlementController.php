<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSettlementRequest;
use App\Interfaces\SettlementServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettlementController extends Controller
{
    protected SettlementServiceInterface $settlementService;

    public function __construct(
        SettlementServiceInterface $settlementService
    ) {
        $this->settlementService = $settlementService;
    }

    public function store(
        StoreSettlementRequest $request,
        int $groupId
    ): JsonResponse {

        $data = $request->validated();

        $settlement = $this->settlementService->createSettlement(
            $groupId,
            $data
        );

        return response()->json([
            'success' => true,
            'message' => 'Settlement recorded successfully!',
            'redirect' => route('groups.show', $groupId),
        ], 201);
    }

    public function destroy(Request $request, int $groupId, int $settlementId): JsonResponse
    {

        $this->settlementService->deleteSettlement(
            $groupId,
            $settlementId
        );

        $request->session()->flash(
            'success',
            'Settlement deleted successfully!'
        );

        return response()->json([
            'success' => true,
            'message' => 'Settlement deleted successfully!',
            'redirect' => route('groups.show', $groupId),
        ]);
    }
}
