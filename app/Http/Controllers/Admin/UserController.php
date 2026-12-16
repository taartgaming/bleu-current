<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Http\Requests\Admin\UserRoleRequest;
use App\Models\Business;
use App\Models\Role;
use App\Models\User;
use App\Services\BlogImageStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(private BlogImageStore $images) {}

    // List of users, with search and a role filter.
    public function index(Request $request): View
    {
        return $this->page($request, null);
    }

    // Same page, with the edit panel filled in for the chosen user.
    public function edit(Request $request, User $user): View
    {
        return $this->page($request, $user);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        // Admins keep their role: nobody can demote an admin, themselves included.
        if ($user->isAdmin() && (int) $request->input('role_id') !== Role::ADMIN) {
            return back()->withInput()->withErrors(['role_id' => $this->adminRoleError($request, $user)]);
        }

        $user->fill($request->safe()->only(['name', 'email', 'role_id', 'business_id']));

        if ($request->boolean('email_verified')) {
            $user->email_verified_at ??= now();
        } else {
            $user->email_verified_at = null;
        }

        if ($request->boolean('remove_avatar') && $user->avatar) {
            Storage::disk('public')->delete($user->avatar);
            $user->avatar = null;
        }

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            $user->avatar = $this->images->store($request->file('avatar'), 'avatars', 400);
        }

        $user->save();

        return redirect()->route('admin.users.edit', [$user, ...$request->only(['search', 'role'])])
            ->with('status', "“{$user->name}” saved.");
    }

    /**
     * Change only the role of a user, straight from the list.
     */
    public function updateRole(UserRoleRequest $request, User $user): RedirectResponse
    {
        $roleId = (int) $request->validated('role_id');

        if ($user->isAdmin() && $roleId !== Role::ADMIN) {
            return back()->withErrors(['role_id' => $this->adminRoleError($request, $user)]);
        }

        $user->update(['role_id' => $roleId]);

        return back()->with('status', "“{$user->name}” is now ".ucfirst($user->load('role')->role->name).'.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->withErrors(['user' => 'You cannot delete your own account from here.']);
        }

        // Donations, subscriptions and blog posts stay; they are unlinked by the database (nullOnDelete).
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->delete();

        return redirect()->route('admin.users.index', $request->only(['search', 'role']))
            ->with('status', "“{$user->name}” deleted.");
    }

    private function adminRoleError(Request $request, User $user): string
    {
        return $user->is($request->user())
            ? 'You cannot take away your own admin role.'
            : 'You cannot change the role of another admin.';
    }

    private function page(Request $request, ?User $user): View
    {
        $search = trim((string) $request->query('search'));
        $role = $request->query('role');

        $users = User::with(['role', 'business'])
            ->withCount(['badges', 'blogPosts'])
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")))
            ->when(filled($role), fn ($query) => $query->where('role_id', $role))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $user?->load(['role', 'business'])->loadCount(['badges', 'blogPosts']);

        return view('admin.users.index', [
            'users' => $users,
            'user' => $user,
            'roles' => Role::orderBy('id')->get(),
            'businesses' => Business::orderBy('name')->get(['id', 'name']),
            'search' => $search,
            'role' => $role,
            'completedChallenges' => $user?->challenges()->whereNotNull('completed_at')->count() ?? 0,
        ]);
    }
}
