<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Interfaces\AdminUserServiceInterface;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(
        protected AdminUserServiceInterface $adminUserService
    ) {}

    /**
     * Display all users.
     */
    public function index(Request $request)
    {
        // Get user statistics
        $statistics = $this->adminUserService->getUserStatistics();

        // Get filtered and paginated users
        $users = $this->adminUserService->getUsers(
            $request->only(['search', 'role', 'sort'])
        );

        return view('admin.users.index', array_merge(
            $statistics,
            compact('users')
        ));
    }
}
