<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateUserRoleRequest;
use App\Models\User;
use App\Services\UserService;
use DomainException;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    public function __construct(
        private readonly UserService $userService
    ) {
    }

    /**
     * Display the user list with role assignment controls.
     */
    public function index(): View
    {
        Gate::authorize('manage-users');

        $users = $this->userService->paginateUsersForAdmin();
        $roles = UserRole::cases();

        return view('admin.users.index', compact('users', 'roles'));
    }

    /**
     * Update a user's assigned role.
     */
    public function updateRole(UpdateUserRoleRequest $request, User $user): RedirectResponse
    {
        Gate::authorize('manage-users');

        $role = UserRole::from($request->validated('role'));

        try {
            $this->userService->updateUserRole(Auth::user(), $user, $role);
        } catch (DomainException $exception) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Rôle mis à jour pour {$user->name} : {$role->label()}.");
    }
}
