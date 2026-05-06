<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Imports\UsersImport;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException as ExcelValidationException;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::query()->orderBy('name')->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        User::query()->create($request->safe()->only(['name', 'email', 'password', 'role']));

        return redirect()->route('admin.users.index')
            ->with('status', __('User created.'));
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:10240'],
        ]);

        try {
            Excel::import(new UsersImport, $request->file('file'));
        } catch (ExcelValidationException $e) {
            return redirect()->route('admin.users.index')
                ->withErrors(collect($e->failures())->flatMap(fn ($failure) => $failure->toArray())->all());
        }

        return redirect()->route('admin.users.index')
            ->with('status', __('Users imported.'));
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        if ($user->role === User::ROLE_ADMIN && $request->validated('role') === User::ROLE_USER) {
            $this->assertNotLastAdmin($user);
        }

        $data = $request->safe()->only(['name', 'email', 'role']);

        if ($request->filled('password')) {
            $data['password'] = $request->validated('password');
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('status', __('User updated.'));
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->role === User::ROLE_ADMIN) {
            $this->assertNotLastAdmin($user);
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('status', __('User deleted.'));
    }

    protected function assertNotLastAdmin(User $user): void
    {
        if ($user->role !== User::ROLE_ADMIN) {
            return;
        }

        if (User::query()->where('role', User::ROLE_ADMIN)->count() <= 1) {
            throw ValidationException::withMessages([
                'role' => __('You cannot remove or demote the last administrator.'),
            ]);
        }
    }
}
