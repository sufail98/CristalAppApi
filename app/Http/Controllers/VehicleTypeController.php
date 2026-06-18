<?php

namespace App\Http\Controllers;
use App\Models\VehicleType;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;



class VehicleTypeController extends Controller
{

    public function index(Request $request)
    {
        try {

            $vehicleTypeId = $request->vehicleTypeId;
            $userId        = $request->userId;

            $vehicleTypeId = ($vehicleTypeId === 'null' || $vehicleTypeId === null) ? null : (int) $vehicleTypeId;
            $userId        = ($userId === 'null' || $userId === null) ? null : $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_vehicletype(?, ?)',
                [$vehicleTypeId, $userId]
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

    public function show($VehicleTypeId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_vehicletype_by_id(?)',
            [$VehicleTypeId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'VehicleTypeId not found'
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
        DB::beginTransaction();

        try {
            $result = DB::select(
                'SELECT public.insert_vehicletype(?, ?, ?, ?, ?)',
                [  
                    (VehicleType::max('VehicleTypeId') ?? 0) + 1,
                    $request->VehicleType,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $request->CreatedUser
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

    public function update(Request $request, $VehicleTypeId)
    {
       DB::beginTransaction();

     try{
           $VehicleType = VehicleType::find($VehicleTypeId);  // get the model

          if (!$VehicleType) {
            return response()->json([
                'status' => 404,
                'error'  => true,
                'message'=> 'VehicleType not found',
            ], 404);
         }

          DB::select(
            'SELECT public.update_vehicletype(?, ?, ?, ?, ?)',
            [
                $VehicleTypeId,              // ✅ numeric ID
                $request->VehicleType,              // varchar
                $request->branchId,           // integer
                now()->format('Y-m-d H:i:s'), // timestamp
                $request->ModifiedUser
            ]
          );

          DB::commit();

          return response()->json([
            'status' => 200,
            'error'  => false,
            'message'=> 'vehicletype updated successfully',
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
            $VehicleTypeId = VehicleType::find($id);
            
            if (empty($VehicleTypeId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'vehicle type not found',
                ], 404);
            }

            DB::select('SELECT delete_vehicletype(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'vehicle type deleted successfully',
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

