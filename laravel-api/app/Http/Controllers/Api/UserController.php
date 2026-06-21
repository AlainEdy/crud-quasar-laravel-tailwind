<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
public function index(Request $request)
{

    \Log::info($request->all());
    $perPage = (int) $request->per_page;

    $sortBy = $request->sortBy ?? 'id';

    $descending = filter_var(
        $request->descending,
        FILTER_VALIDATE_BOOLEAN
    );

    $direction = $descending ? 'desc' : 'asc';

    $query = User::query();

    if ($sortBy) {
        $query->orderBy($sortBy, $direction);
    }

    if ($perPage === 0) {

        return response()->json([
            'data' => $query->get(),
            'current_page' => 1,
            'per_page' => 0,
            'total' => User::count()
        ]);
    }

    return response()->json(
        $query->paginate($perPage)
    );
}


public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'nullable|string|min:8'
    ]);

    $validated['password'] = bcrypt(
        $validated['password'] ?? Str::random(10)
    );

    return User::create($validated);
}

public function update(Request $request, User $user)
{
    $user->update([
        'name' => $request->name,
        'email' => $request->email
    ]);

    return $user;
}

public function destroy(User $user)
{
    $user->delete();

    return response()->json([
        'message' => 'eliminado'
    ]);
}
}