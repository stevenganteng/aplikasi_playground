<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $this->authorizeSuperadmin();

        $users = User::query()
            ->orderBy('name')
            ->paginate(15);

        return view('superadmin.users.index', compact('users'));
    }

    public function create()
    {
        $this->authorizeSuperadmin();

        return view('superadmin.users.create');
    }

    public function store(Request $request)
    {
        $this->authorizeSuperadmin();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:'.implode(',', User::ROLE_OPTIONS)],
        ]);

        $data['password'] = Hash::make($data['password']);
        $user = User::create($data);

        ActivityLog::log(
            Auth::id(),
            'superadmin',
            'user.created',
            User::class,
            $user->id,
            "User \"{$user->name}\" ({$user->email}) ditambahkan.",
            null,
            ['name' => $user->name, 'email' => $user->email, 'role' => $user->role]
        );

        return redirect()->route('superadmin.users.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $this->authorizeSuperadmin();

        if ($user->trashed()) {
            abort(404);
        }

        return view('superadmin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $this->authorizeSuperadmin();

        if ($user->trashed()) {
            abort(404);
        }

        $oldValues = $user->only(['name', 'email', 'role']);

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'role' => ['required', 'in:'.implode(',', User::ROLE_OPTIONS)],
        ];
        if ($request->filled('password')) {
            $rules['password'] = ['required', 'string', 'min:8', 'confirmed'];
        }

        $data = $request->validate($rules);
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        ActivityLog::log(
            Auth::id(),
            'superadmin',
            'user.updated',
            User::class,
            $user->id,
            "User \"{$user->name}\" ({$user->email}) diubah.",
            $oldValues,
            $user->only(['name', 'email', 'role'])
        );

        return redirect()->route('superadmin.users.index')
            ->with('success', 'User berhasil diupdate.');
    }

    public function destroy(User $user)
    {
        $this->authorizeSuperadmin();

        if ($user->trashed()) {
            abort(404);
        }

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $name = $user->name;
        $email = $user->email;
        $role = $user->role;
        $id = $user->id;
        $user->delete();

        ActivityLog::log(
            Auth::id(),
            'superadmin',
            'user.deleted',
            User::class,
            $id,
            "User \"{$name}\" ({$email}) dihapus (soft delete).",
            ['name' => $name, 'email' => $email, 'role' => $role],
            null
        );

        return redirect()->route('superadmin.users.index')
            ->with('success', 'User berhasil dihapus (soft delete).');
    }

    public function trashed()
    {
        Gate::authorize('viewTrashedUser');

        $users = User::onlyTrashed()
            ->orderByDesc('deleted_at')
            ->paginate(15);

        return view('superadmin.users.trashed', compact('users'));
    }

    public function restore(int $id)
    {
        Gate::authorize('viewTrashedUser');

        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        ActivityLog::log(
            Auth::id(),
            'superadmin',
            'user.restored',
            User::class,
            $user->id,
            "User \"{$user->name}\" ({$user->email}) dipulihkan.",
            null,
            ['name' => $user->name, 'email' => $user->email, 'role' => $user->role]
        );

        return redirect()->route('superadmin.users.trashed')
            ->with('success', 'User berhasil dipulihkan.');
    }

    /**
     * Force delete user (hanya Superadmin). Hapus permanen dari database.
     */
    public function forceDestroy(int $id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $this->authorize('forceDelete', $user);

        $name = $user->name;
        $email = $user->email;
        $snapshot = $user->only(['name', 'email', 'role']);
        $user->forceDelete();

        ActivityLog::log(
            Auth::id(),
            'superadmin',
            'user.force_deleted',
            User::class,
            $id,
            "User \"{$name}\" ({$email}) dihapus permanen.",
            $snapshot,
            null
        );

        return redirect()->route('superadmin.users.trashed')
            ->with('success', 'User berhasil dihapus permanen.');
    }

    protected function authorizeSuperadmin(): void
    {
        if (! Auth::user()->isSuperadmin()) {
            abort(403);
        }
    }
}
