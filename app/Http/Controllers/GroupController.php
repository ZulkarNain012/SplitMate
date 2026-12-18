<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGroupRequest;
use App\Interfaces\GroupServiceInterface;
use App\Models\Group;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class GroupController extends Controller
{
    protected $groupService;

    public function __construct(GroupServiceInterface $groupService)
    {
        $this->groupService = $groupService;
    }

    /**
     * Show create group form.
     */
    public function create()
    {
        $this->authorize('create', Group::class);

        return view('groups.partials.create-form');
    }

    /**
     * Store a new group.
     */
    public function store(StoreGroupRequest $request)
    {
        $this->authorize('create', Group::class);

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

    /**
     * Show group details.
     */
    public function show(int $id)
    {
        $group = $this->groupService->getGroupById($id);

        $this->authorize('view', $group);

        $expenseSummaries = [];

        foreach ($group->expenses as $expense) {
            $expenseSummaries[$expense->id] =
                $this->groupService->getExpenseSummary($expense);
        }

        $groupBalances = $this->groupService->getGroupBalances($id);

        return view('groups.partials.details', compact(
            'group',
            'expenseSummaries',
            'groupBalances'
        ));
    }

    /**
     * Add member to group.
     */
    public function addMember(Request $request, int $id)
    {
        $group = $this->groupService->getGroupById($id);

        $this->authorize('addMember', $group);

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

    /**
     * Remove member from group.
     */
    public function removeMember(Request $request, int $groupId, int $userId)
    {
        $group = $this->groupService->getGroupById($groupId);

        $member = $group->users()
            ->whereKey($userId)
            ->firstOrFail();

        $this->authorize('removeMember', [$group, $member]);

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

    /**
     * Delete group.
     */
    public function destroy(Request $request, int $id)
    {
        $group = $this->groupService->getGroupById($id);

        $this->authorize('delete', $group);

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
