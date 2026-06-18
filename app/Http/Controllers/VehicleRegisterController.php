<?php

namespace App\Http\Controllers;
use App\Models\VehicleRegister;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class VehicleRegisterController extends Controller
{
    public function index(Request $request)
    {
        try {

            $branchId = $request->branchId;
            $userId   = $request->userId;

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_vehicleregister(?, ?)',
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

    public function show($VehicleId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_vehicleregister_by_id(?)',
            [$VehicleId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'VehicleId not found'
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
                'SELECT public.insert_vehicleregister(?, ?, ?, ?, ?,?,?,?,?,?,?,?,?,?,?,?,?)',
                [  
                    (VehicleRegister::max('VehicleId') ?? 0) + 1,
                    $request->VehicleNo,
                    $request->VehicleTypeId,
                    $request->VehicleRegisterNo,
                    $request->StaffId,
                    $request->NoOfSeat,
                    $request->Status,
                    $request->LedgerId,
                    $request->InsuranceStart,
                    $request->InsuranceEnd,
                    $request->TaxStart,
                    $request->TaxEnd,
                    $request->PollutionStart,
                    $request->PollutionEnd,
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

    public function update(Request $request, $VehicleId)
    {
       DB::beginTransaction();

     try{
           $VehicleRegister = VehicleRegister::find($VehicleId);  // get the model

          if (!$VehicleRegister) {
            return response()->json([
                'status' => 404,
                'error'  => true,
                'message'=> 'VehicleRegister not found',
            ], 404);
         }

          DB::select(
            'SELECT public.update_vehicleregister(?, ?, ?, ?, ?,?,?,?,?,?,?,?,?,?,?,?,?)',
            [
                $VehicleId,              // ✅ numeric ID
                $request->VehicleNo,
                $request->VehicleTypeId,
                $request->VehicleRegisterNo,
                $request->StaffId,
                $request->NoOfSeat,
                $request->Status,
                $request->LedgerId,
                $request->InsuranceStart,
                $request->InsuranceEnd,
                $request->TaxStart,
                $request->TaxEnd,
                $request->PollutionStart,
                $request->PollutionEnd,              // varchar
                $request->branchId,           // integer
                now()->format('Y-m-d H:i:s'), // timestamp
                $request->ModifiedUser
            ]
          );

          DB::commit();

          return response()->json([
            'status' => 200,
            'error'  => false,
            'message'=> 'VehicleRegister updated successfully',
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
            $VehicleId = VehicleRegister::find($id);
            
            if (empty($VehicleId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'vehicle register not found',
                ], 404);
            }

            DB::select('SELECT delete_vehicleregister(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'vehicle register deleted successfully',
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

    public function getVehicleNumber(Request $request)
    {
        try {

            $userId = $request->userId;

            $userId = ($userId === 'null' || $userId === null || $userId === '')
                ? null
                : $userId;

            $data = DB::select(
                'SELECT * FROM public.get_vehicle_number(?)',
                [$userId]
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
