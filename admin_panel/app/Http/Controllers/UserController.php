<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use PhpParser\Node\Expr\FuncCall;

class UserController extends ApiController
{
        public function index() {
        $users = User::latest()->paginate(5);
        return $this->successResponse([
            'users' => UserResource::collection($users),
            'links' => UserResource::collection($users)->response()->getData()->links,
            'meta' => UserResource::collection($users)->response()->getData()->meta,
        ]);
    }

    public function show(User $user)
    {
        return $this->successResponse(new UserResource($user));
    }

    public function store(Request $request){

        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'cellphone' => ['required', 'regex:/^09[0|1|2|3][0-9]{8}$/', 'unique:users,cellphone'],
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:5',
            'role_ids' => 'required',
            'role_ids.*' => 'exists:roles,id'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->messages(), 422);
        }
        DB::beginTransaction();
        $user = User::create([
            'name' => $request->name,
            'cellphone' => $request->cellphone,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        $user->roles()->attach($request->role_ids);
        DB::commit();
        return $this->successResponse(new UserResource($user), 201);
    }


    public function update(Request $request , User $user ){
            $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'cellphone' => ['required', 'regex:/^09[0|1|2|3][0-9]{8}$/', 'unique:users,cellphone,' . $user->id],
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:5',
            'role_ids' => 'required',
            'role_ids.*' => 'exists:roles,id'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->messages(), 422);
        }

        DB::beginTransaction();
        $user->update([
            'name' => $request->name,
            'cellphone' => $request->cellphone,
            'email' => $request->email,
            'password' => $request->has('password') ? Hash::make($request->password) : $user->password
        ]);
        $user->roles()->sync($request->role_ids);
        DB::commit();

        return $this->successResponse(new UserResource($user));
    }
}
