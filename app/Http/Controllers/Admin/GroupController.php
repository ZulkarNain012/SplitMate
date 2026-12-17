<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Interfaces\AdminGroupServiceInterface;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function __construct(
        protected AdminGroupServiceInterface $adminGroupService
    ) {}

    /**
     * Display all groups.
     */
    public function index(Request $request)
    {
        // Get group statistics
        $statistics = $this->adminGroupService->getGroupStatistics();

        // Get filtered and paginated groups
        $groups = $this->adminGroupService->getGroups(
            $request->only(['search', 'sort'])
        );

        return view('admin.groups.index', array_merge(
            $statistics,
            compact('groups')
        ));
    }
}
