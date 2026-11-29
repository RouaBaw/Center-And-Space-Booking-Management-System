<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Center;
use App\Models\Space;
use App\Models\User;
use GrahamCampbell\ResultType\Success;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{

    public function register(RegisterRequest $request)
    {
        try{
            DB::beginTransaction();
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'phone_number' => $request->phone_number,
            'address' => $request->address,
            'type' => 'customer',
        ]);

        $customer = $user->customer()->create([
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;
        DB::commit();
        }catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Registration failed',
                'error' => $e->getMessage(),
            ], 500);
        }
        return response()->json([
            'message' => 'Customer registered successfully',
            'data' => [
                'user' => $user,
                'customer' => $customer,
                'token' => $token,
            ]
        ], 201);
    }


    public function login(LoginRequest $request)
    {
        $user = User::query()->where('email', $request->email)->where('type', 'customer')->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Invalid credentials'
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'User logged in successfully',
            'data' => [
                'user' => $user->load('customer'),
                'token' => $token,
            ]
        ], 200);
    }

    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message' => 'User logged out successfully'
        ], 200);
    }


    public function myProfile(Request $request)
    {
        $user = $request->user()->load('customer');

        return response()->json([
            'message' => 'Customer information retrieved successfully',
            'data' => $user
        ], 200);
    }


}



