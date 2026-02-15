<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        try {
            $company = $request->user()->company;
    
            $users = $company->users()->get(['id', 'name', 'email', 'role']);
    
            return response()->json([
                'success' => true,
                'message' => 'users fetched successfully',
                'data' => $users
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'error' => $th->getMessage(),
                'message' => 'Something went wrong',
                'data' => []
            ], 400);
        }
    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();

        try {
            $user = $request->user()->company->users()->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => bcrypt($data['password']),
                'role' => $data['role'],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'user created successfully',
                'data' => $user
            ], 201);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong',
                'error' => $th->getMessage(),
                'data' => []
            ], 400);
        }
    }

    public function subscribe() {
        
    }
}
