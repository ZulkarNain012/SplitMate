<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSettlementRequest;
use App\Interfaces\SettlementServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Group;
use App\Models\Settlement;

class SettlementController extends Controller
{
    protected SettlementServiceInterface $settlementService;

    public function __construct(
        SettlementServiceInterface $settlementService
    ) {
        $this->settlementService = $settlementService;
    }


    public function store(StoreSettlementRequest $request, int $groupId): JsonResponse
    {

        $group = Group::findOrFail($groupId);

        $this->authorize('create', [Settlement::class, $group]);

        $data = $request->validated();

        $settlement = $this->settlementService->createSettlement(
            $groupId,
            $data
        );

        $request->session()->flash(
            'success',
            'Settlement recorded successfully!'
        );

        return response()->json([
            'success' => true,
            'message' => 'Settlement recorded successfully!',
            'redirect' => route('groups.show', $groupId),
        ], 201);
    }

    public function destroy(Request $request, int $groupId, int $settlementId): JsonResponse
    {

        $settlement = Settlement::where('group_id', $groupId)
            ->findOrFail($settlementId);

        $this->authorize('delete', $settlement);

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
