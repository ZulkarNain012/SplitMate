<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGroupRequest;
use App\Interfaces\GroupServiceInterface;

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
}
