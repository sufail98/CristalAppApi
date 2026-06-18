<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CouriersRegister;
use Illuminate\Support\Facades\DB;

class CouriersRegisterController extends Controller
{

    public function index(Request $request)
    {
        try {

            $branchId = $request->branchId;
            $userId   = $request->userId;

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_couriers_register(?, ?)',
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

    public function show($CouriersRegisterid)
    {
      try {
        $result = DB::select(
            'SELECT * FROM public.get_couriers_register_by_id(?)',
            [(int) $CouriersRegisterid]
        );

        if (empty($result)) {
            return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'CouriersRegisterid not found'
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
                'SELECT public.insert_couriers_register(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    (CouriersRegister::max('couriersRegisterId') ?? 0) + 1,

                    $request->sender_name,
                    $request->courier_company,
                    $request->tracking_number,
                    $request->received_date,
                    $request->received_by,
                    $request->delivered_to,
                    $request->status,
                    $request->remarks,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),   // CreatedDate
                    $request->CreatedUser,   // CreatedUser
                    $request->branchId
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

    public function update(Request $request, $Id)
    {
        //dd($request->all());
        DB::beginTransaction();

        try {
            $CouriersRegister = CouriersRegister::find($Id);

            if (!$CouriersRegister) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message'=> 'CouriersRegisterid not found',
                ], 404);
            }

            DB::select(
                'SELECT public.update_couriers_register(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $Id,   // ✅ numeric
                    $request->sender_name,
                    $request->courier_company,
                    $request->tracking_number,
                    $request->received_date,
                    $request->received_by,
                    $request->delivered_to,
                    $request->status,
                    $request->remarks,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),   // ModifiedDate
                    $request->ModifiedUser,   // CreatedUser      // varchar
                    $request->branchId
                ]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error'  => false,
                'message'=> 'CouriersRegister updated successfully',
            ], 200);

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
            $CouriersRegisterid = CouriersRegister::find($id);
            
            if (empty($CouriersRegisterid)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'CouriersRegister not found',
                ], 404);
            }

            DB::select('SELECT delete_couriers_register(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'CouriersRegister deleted successfully',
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

    public function couriersRegisterReport(Request $request)
    {
        try {

            $fromDate = $request->from_date ?? null;
            $toDate   = $request->to_date ?? null;
            $userId   = $request->userId ?? null;

            // ✅ Call PostgreSQL function
            $data = DB::select(
                'SELECT * FROM public.couriers_register_report(?, ?, ?)',
                [$fromDate, $toDate, $userId]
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
            ], 500);
        }
    }
}
