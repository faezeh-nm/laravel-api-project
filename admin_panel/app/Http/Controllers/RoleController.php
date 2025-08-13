<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RoleController extends ApiController
{
        public function index()
    {
        $roles = Role::latest()->get();
        return $this->successResponse($roles);
    }

    public function show(Role $role)
    {
        return $this->successResponse($role);
    }

        public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->messages(), 422);
        }

        $role = Role::create([
            'name' => $request->name
        ]);

        return $this->successResponse($role, 201);
    }

    public function update(Request $request, Role $role)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->messages(), 422);
        }

        $role->update([
            'name' => $request->name
        ]);

        return $this->successResponse($role);
    }
}
