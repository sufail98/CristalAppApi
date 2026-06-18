<?php

namespace App\Http\Controllers;

use App\Models\Users;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function login(Request $request)
    {

        $user = Users::where('username', $request->username)->first();
        if (!$user || $request->password !== $user->password) {
            return response()->json([
                'status' => 401,
                'error' => true,
                'message' => 'Invalid credentials',
            ], 401);
        }

        $token = $user->createToken('authToken')->plainTextToken;

        return response()->json([
            'status' => 200,
            'error' => false,
            'message' => 'Login successful',
            'data' => [
                'token' => $token,
                'user' => $user,
            ],
        ]);
    }

    /**
     * Check if user is authenticated
     */
    public function checkAuth(Request $request)
    {
        // Check if user is authenticated via token
        if ($request->user()) {
            $user = $request->user();


            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'User is logged in',
                'data'    => [
                    'isLoggedIn'  => true,
                    'user'        => $user,
                ]
            ]);
        }

        // Check if Authorization header exists
        $token = $request->bearerToken();
        if ($token) {
            // Try to find the token in database
            $personalAccessToken = \Laravel\Sanctum\PersonalAccessToken::findToken($token);
            if ($personalAccessToken && !$personalAccessToken->expires_at) {
                // Token exists and is not expired, get the user
                $user = $personalAccessToken->tokenable;
                if ($user) {

                    return response()->json([
                        'status' => 200,
                        'error' => false,
                        'message' => 'User is logged in',
                        'data' => [
                            'isLoggedIn' => true,
                            'user' => $user,
                        ]
                    ]);
                }
            }
        }

        // User is not logged in
        return response()->json([
            'status' => 401,
            'error' => true,
            'message' => 'User is not logged in',
            'data' => [
                'isLoggedIn' => false,
                'message' => 'No valid authentication found'
            ]
        ], 401);
    }

    public function logout(Request $request)
    {
        $user = $request->user();
        if ($user) {
            $user->currentAccessToken()?->delete();
        }
        return response()->json([
            'status' => 200,
            'error' => false,
            'message' => 'Logged out',
        ]);
    }
   public function index(Request $request)
    {
        try {

            $branchId = $request->branchId;
            $userId   = $request->userId;

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_users(?, ?)',
                [$branchId, $userId]
            );

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $result
            ], 200);

        } catch (\Throwable $e) {

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function show($id)
    {
        try {

            $result = DB::select(
                'SELECT * FROM public.get_user_by_id(?)',
                [$id]
            );

            if (empty($result)) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'user not found'
                ], 404);
            }

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $result[0]
            ], 200);
        } catch (\Throwable $e) {

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    public function store(Request $request)
    {
        //dd($request->all());
       DB::beginTransaction();
       try {
            $result = DB::select(
                'SELECT public.insert_user(?, ?, ?, ?, ?,?,?,?,?,?)',
                [
                    (Users::max('id') ?? 0) + 1,

                    $request->username,
                    $request->password,
                    $request->name,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),   // CreatedDate
                    $request->CreatedUser,   // CreatedUser
                    $request->employeeId, 
                    $request->Status, 
                    $request->branchId,
                    $request->usergroupId 
                ]
            );



            DB::commit();

            return response()->json([
                'status'  => 201,
                'error'   => false,
                'message' => 'user created Successfully',
                
            ], 201);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {

            $result = DB::select(
                'SELECT * FROM public.update_user( ?, ?, ?, ?, ?, ?,?,?,?,?)',
                [
                    $id,
                    $request->username,
                    $request->password,
                    $request->name,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $request->ModifiedUser,
                    $request->employeeId, 
                    $request->Status, 
                    $request->branchId,
                    $request->usergroupId
                ]
            );

            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' =>  'user Updated Successfully',
            ], 200);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $Users = Users::find($id);

            if (empty($Users)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'User not found',
                ], 404);
            }

            DB::select('SELECT delete_user(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'User deleted successfully',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
