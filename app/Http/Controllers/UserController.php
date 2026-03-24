<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    

    public function index(Request $request)
    {
        $user = $request->user();

        $users = User::with(['company', 'roles', 'socialAccounts'])
            ->when(!$user->isSuperAdmin(), fn($q) => $q->where('company_id', $user->company_id))
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = trim((string) $request->search);
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('role'), fn($q) => $q->where('role', $request->role))
            ->when($request->filled('status'), function ($q) use ($request) {
                if ($request->status === 'verified') {
                    $q->whereNotNull('email_verified_at');
                } elseif ($request->status === 'unverified') {
                    $q->whereNull('email_verified_at');
                }
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        $companies = auth()->user()->isSuperAdmin() 
            ? Company::where('is_active', true)->get() 
            : collect([auth()->user()->company]);

        $roles = Role::all();

        return view('users.create', compact('companies', 'roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'company_id' => 'nullable|exists:companies,id',
            'role' => 'required|in:super_admin,company_admin,user',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);
        $user->assignRole($validated['role']);

        return redirect()->route('users.index')
            ->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $companies = auth()->user()->isSuperAdmin() 
            ? Company::where('is_active', true)->get() 
            : collect([auth()->user()->company]);

        $roles = Role::all();

        return view('users.edit', compact('user', 'companies', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
            'company_id' => 'nullable|exists:companies,id',
            'role' => 'required|in:super_admin,company_admin,user',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);
        $user->syncRoles([$validated['role']]);

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete yourself.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully.');
    }
}
