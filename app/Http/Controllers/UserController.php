<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Traits\ApiResponse;
use App\Validators\UserValidator;
use App\Helpers\QueryHelper;

class UserController extends Controller
{
    use ApiResponse;

    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     $users = User::all();
    //     return $this->successResponse(
    //         UserResource::collection($users),
    //         'Users retrieved successfully.'
    //     );
    // }

    // Pagination
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);

        $query = User::query();

        $query = QueryHelper::apply(
            $query,
            $request->all(),
            ['name', 'email'],
            ['name', 'email'],
            ['name', 'email', 'created_at'],
        );

        $users = $query->paginate($perPage);

        return $this->successResponse($users, 'Users retrieved successfully.');
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        $validator = UserValidator::store($request->all());

        if ($validator->fails()) {
            return $this->errorResponse('Validation Failed', 422, $validator->errors());
        }

        $user = User::create($request->only('name', 'email'));
        return $this->successResponse(new UserResource($user), 'User created successfully.', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::find($id);

        if (!$user) {
            return $this->errorResponse('User not found', 404);
        }

        return $this->successResponse(
            new UserResource($user),
            'User retrieved successfully.'
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validator = UserValidator::update($request->all(), $id);

        if ($validator->fails()) {
            return $this->errorResponse('Validation Failed', 422, $validator->errors());
        }

        $user = User::findOrFail($id);
        $user->update($request->only('name', 'email'));

        return $this->successResponse(new UserResource($user), 'User updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::find($id);

        if (!$user) {
            return $this->errorResponse('User not found', 404);
        }

        $user->delete();

        return $this->successResponse(null, 'User deleted successfully.', 200);
    }
}



