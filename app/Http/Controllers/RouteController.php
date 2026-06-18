<?php

namespace App\Http\Controllers;
use App\Models\Route;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class RouteController extends Controller
{
    public function index(Request $request)
    {
        try {

            $branchId = $request->branchId ?? null;
            $userId   = $request->userId ?? null;

            $result = DB::select(
                'SELECT * FROM public.get_all_routes(?, ?)',
                [
                    $branchId,
                    $userId
                ]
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
    public function show($RouteId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_route_by_id(?)',
            [$RouteId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'route not found'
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
                'SELECT public.insert_route(?, ?, ?, ?, ?,?,?)',
                [
                    (Route::max('RouteId') ?? 0) + 1,

                    $request->VehicleId,
                    $request->Route,
                    $request->Status,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),   // CreatedDate
                    $request->CreatedUser   // CreatedUser
                ]
            );



            DB::commit();

            return response()->json([
                'status'  => 201,
                'error'   => false,
                'message' => 'Inserted Successfully',
                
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

    public function update(Request $request, $RouteId)
    {
        DB::beginTransaction();

        try {
            $Route = Route::find($RouteId);

            if (!$Route) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message'=> 'Route not found',
                ], 404);
            }

            DB::select(
                'SELECT public.update_route(?, ?, ?, ?,?,?,?)',
                [
                    $RouteId,
                    $request->VehicleId,
                    $request->Route,
                    $request->Status,
                    $request->branchId,// varchar
                    now(),                    // timestamp
                    $request->ModifiedUser    // varchar
                ]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error'  => false,
                'message'=> 'Route updated successfully',
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status' => 500,
                'error'  => true,
                'message'=> $e->getMessage(),
            ], 500);
        }
    }
    
    public function destroy($id)
    {
        DB::beginTransaction();
		try {
            $RouteId = Route::find($id);
            
            if (empty($RouteId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'Route not found',
                ], 404);
            }

            DB::select('SELECT delete_route(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Route deleted successfully',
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
    public function getRouteList(Request $request)
    {
        try {

            $userId = $request->userid ?? null;

            $data = DB::select(
                'SELECT * FROM public.get_route_list(?)',
                [
                    $userId
                ]
            );

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $data
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ]);
        }
    }

}
