<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index() {
        $users = User::with(['role', 'siswa'])->get();
        return response()->json($users);
    }

    public function show($id) {
        $user = User::with(['role', 'siswa'])->findOrFail($id);
        return response()->json($user);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'username' => 'required|string|max:50|unique:users,username',
            'password' => 'required|string',
            'role_id' => 'required|exists:roles,id',
        ]);
        $validated['password'] = bcrypt($validated['password']);
        $user = User::create($validated);
        return response()->json($user, 201);
    }

    public function update(Request $request, $id){
        $user = User::findOrFail($id);
        $validated = $request->validate([
            'username' => 'required|string|max:50|unique:users,username,' . $id,
            'password' => 'sometimes|string',
            'role_id' => 'required|exists:roles,id',
        ]);
        if(isset($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }
        $user->update($validated);
        return response()->json($user);
    }


    public function destroy($id) {
        $user = User::findOrFail($id);
        $user->delete();
        return response()->json(null, 204);
    }
}
