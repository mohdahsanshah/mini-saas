<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterCompanyRequest;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(RegisterCompanyRequest $request) {

        $data = $request->validated();
        $user = (object) null;
        
        try {
            
            DB::transaction(function() use ($data, &$user) {
                // create company
                $company = Company::create([
                    'name' => $data['company_name'],
                    'email' => $data['company_email']
                ]);
                
                // create user
                $user = User::create([
                    'name' => $data['admin_name'],
                    'email' => $data['admin_email'],
                    'password' => bcrypt($data['admin_password']),
                    'company_id' => $company->id,
                    'role' => 'admin'
                ]);
            });

            // generate token
            $token = $user->createToken('api-token')->plainTextToken;

            // return response
            return response()->json([
                'success' => true,
                'message' => 'Company Regitered successfully',
                'token' => $token
            ], 201);

        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong' 
            ], 400);
        }

    }

    /**
     * Login Api
     * @param $request
     * @return json
     */
    public function login(LoginRequest $request) {
        $valid = $request->validated();

        try {
            $user = User::where('email', $valid['user_email'])->first();
    
            if (!$user || !Hash::check($valid['user_password'], $user->password)) {
    
                return response()->json([
                    'success' => true,
                    'message' => 'Unauthenticated User',
                    'null' => null
                ], 401);
            }
            // generate token
            $token = $user->createToken('api-token')->plainTextToken;

            // return response
            return response()->json([
                'success' => true,
                'message' => 'Login successfully',
                'token' => $token
            ], 200);

        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'error' => $th->getMessage(),
                'message' => 'Something went wrong',
                'token' => null
            ], 400);
        }
    }
}
