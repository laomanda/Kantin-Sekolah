<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index() {
        return response()->json(Role::all());
    }

    public function show($id) {
        return response()->json(Role::findOrFail($id));
    }

    public function store(Request $request) {
        $role = Role::create($request->validate([
            'name' => 'required|string|max:50',
        ]));
        return response()->json($role, 201);
    }

    public function update(Request $request, $id) {
        $role = Role::findOrFail($id);
        $role->update($request->validate([
            'name' => 'required|string|max:50',
        ]));
        return response()->json($role);
    }

    public function destroy($id) {
        $role = Role::findOrFail($id);
        $role->delete();
        return response()->json(null, 204);
    }
} 