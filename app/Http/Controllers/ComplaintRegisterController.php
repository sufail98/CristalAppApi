<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ComplaintRegister;
use Illuminate\Support\Facades\DB;

class ComplaintRegisterController extends Controller
{

    public function index(Request $request)
    {
        try {

            $branchId = $request->input('branchId');
            $userId   = $request->input('userId');

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_complaint_register(?, ?)',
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

    public function show($complaintId)
    {
      try {
        $result = DB::select(
            'SELECT * FROM public.get_complaint_register_by_id(?)',
            [(int) $complaintId]
        );

        if (empty($result)) {
            return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'complaintid not found'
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
                'SELECT public.insert_complaint_register(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    (ComplaintRegister::max('ComplaintRegisterId') ?? 0) + 1,

                    $request->name,
                    $request->phone,
                    $request->category,
                    $request->complaint,
                    $request->priority,
                    $request->assigned_to,
                    $request->status,
                    $request->remarks,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),   // CreatedDate
                    $request->CreatedUser ,  // CreatedUser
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
            $complaint = ComplaintRegister::find($Id);

            if (!$complaint) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message'=> 'complaintregister not found',
                ], 404);
            }

            DB::select(
                'SELECT public.update_complaint_register(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                        $Id,   // ✅ numeric
                        $request->name,
                        $request->phone,
                        $request->category,
                        $request->complaint,
                        $request->priority,
                        $request->assigned_to,
                        $request->status,
                        $request->remarks,
                        now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),   // ModifiedDate
                        $request->ModifiedUser ,  // CreatedUser      // varchar
                        $request->branchId
                ]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error'  => false,
                'message'=> 'complaintregister updated successfully',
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
            $complaintId = ComplaintRegister::find($id);
            
            if (empty($complaintId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'complaintid not found',
                ], 404);
            }

            DB::select('SELECT delete_complaint_register(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'complaint deleted successfully',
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

    public function complaintRegisterReport(Request $request)
    {
        try {

            $fromDate = $request->from_date ?? null;
            $toDate   = $request->to_date ?? null;
            $userId   = $request->userId ?? null;


            // ✅ Call PostgreSQL function
            $data = DB::select(
                'SELECT * FROM public.complaint_register_report(?, ?, ?)',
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
