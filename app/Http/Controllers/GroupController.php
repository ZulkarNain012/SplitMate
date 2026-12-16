<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGroupRequest;
use App\Interfaces\GroupServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class GroupController extends Controller
{
    protected $groupService;

    public function __construct(GroupServiceInterface $groupService)
    {
        $this->groupService = $groupService;
    }

    public function create()
    {
        return view('groups.partials.create-form');
    }

    public function store(StoreGroupRequest $request)
    {
        $this->groupService->createGroup(
            $request->validated()
        );

        $request->session()->flash(
            'success',
            'Group created successfully!'
        );

        return response()->json([
            'success' => true,
            'redirect' => route('dashboard')
        ]);
    }

    public function show(int $id)
    {
        $group = $this->groupService->getGroupById($id);

        $expenseSummaries = [];

        foreach ($group->expenses as $expense) {
            $expenseSummaries[$expense->id] =
                $this->groupService->getExpenseSummary($expense);
        }

        // Get group balances
        $groupBalances = $this->groupService->getGroupBalances($id);

        return view('groups.partials.details', compact(
            'group',
            'expenseSummaries',
            'groupBalances'
        ));
    }

    public function addMember(Request $request, int $id)
    {
        try {
            $request->validate([
                'email' => ['required', 'email'],
            ]);

            $this->groupService->addMember($id, $request->email);

            $request->session()->flash(
                'success',
                'Member added successfully!'
            );

            return response()->json([
                'success' => true,
                'redirect' => route('groups.show', $id),
            ]);

        } catch (ValidationException $e) {

            $request->session()->flash(
                'error',
                $e->validator->errors()->first()
            );

            return response()->json([
                'success' => false,
                'redirect' => route('groups.show', $id),
            ], 422);
        }
    }

    public function removeMember(Request $request, int $groupId, int $userId)
    {
        try {
            $this->groupService->removeMember($groupId, $userId);

            $request->session()->flash(
                'success',
                'Member removed successfully!'
            );

            return response()->json([
                'success' => true,
                'redirect' => route('groups.show', $groupId)
            ]);

        } catch (ValidationException $e) {

            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first()
            ], 422);
        }
    }

    public function destroy(Request $request, int $id)
    {
        try {
            $this->groupService->deleteGroup($id);

            $request->session()->flash(
                'success',
                'Group deleted successfully!'
            );

            return response()->json([
                'success' => true,
                'redirect' => route('dashboard')
            ]);

        } catch (ValidationException $e) {

            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first()
            ], 422);
        }
    }
}
