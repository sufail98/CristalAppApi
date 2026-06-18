<?php

namespace App\Http\Controllers;

use App\Models\ClassCharge;
use App\Models\ClassChargeDetails;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class ClassChargeController extends Controller
{

    public function index(Request $request)
    {
        try {

            $branchId = $request->input('branchId');
            $accyear  = $request->input('accyear');
            $userId   = $request->input('userId');

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $accyear  = ($accyear === 'null' || $accyear === null) ? null : $accyear;
            $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_classcharge(?, ?, ?)',
                [$branchId, $accyear, $userId]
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
            // 🔹 Get Master Record
            $classcharge = DB::select(
                'SELECT * FROM public.get_classcharge_by_id(?)',
                [$id]
            );

            if (empty($classcharge)) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'classcharge not found'
                ], 404);
            }

            // 🔹 Get Details Records
            $classchargedetails = DB::select(
                'SELECT * FROM public.get_classchargedetails_by_classchargeid(?)',
                [$id]
            );

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'data'    => [
                    'master'  => $classcharge[0],   // single record
                    'details' => $classchargedetails      // array of students
                ]
            ]);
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
            // 🔹 Generate Master ID
            $chargeId = (ClassCharge::max('ClassChargeId') ?? 0) + 1;
            $chargeId = (string) $chargeId;

            $now = now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $user = $request->CreatedUser;

            // 🔹 Insert into tbl_ClassCharge (MASTER)
            DB::select(
                'SELECT public.insert_classcharge(?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $chargeId,
                    $request->AccYear,
                    $request->EmployeeId,
                    $request->StandardId,
                    $request->DivisionId,
                    $request->Remark,
                    $request->Status,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $request->CreatedUser,
                ]
            );

            // 🔹 Insert into tbl_ClassChargeDetails (CHILD)
            if ($request->has('ClassChargeDetails')) {
                foreach ($request->ClassChargeDetails as $sd) {

                    $detailsId = (ClassChargeDetails::max('ClassChargeDetailsId') ?? 0) + 1;

                    DB::select(
                        'SELECT public.insert_classchargedetails(?, ?, ?, ?, ?, ?, ?, ?, ?,?,?)',
                        [
                            $detailsId,
                            $chargeId,                    // FK from master
                            $sd['StandardId'],            // or $sd['StandardId']
                            $sd['DivisionId'],            // or $sd['DivisionId']
                            $sd['SubjectId'],             // SUBJECT
                            $sd['Status'],                // true/false
                            $request->branchId,
                            now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                            $request->CreatedUser,
                            null,   //modifieddate
                            null    //modifieduser
                        ]
                    );
                }
            }

            DB::commit();

            return response()->json([
                'status' => 201,
                'error' => false,
                'message' => 'Class Charge Created Successfully'
            ], 201);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function update(Request $request, $id)
    {
        $master = ClassCharge::find($id);

        if (!$master) {
            return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'Class Charge Not Found',
            ], 404);
        }

        DB::beginTransaction();
        try {
            $modifiedDate = now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $modifiedUser = $request->ModifiedUser;

            /*
            |--------------------------------------------------
            | 1️⃣ Update ClassCharge (Master)
            |--------------------------------------------------
            */
            DB::select(
                'SELECT public.update_classcharge(?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $id,
                    $request->AccYear,
                    $request->EmployeeId,
                    $request->StandardId,
                    $request->DivisionId,
                    $request->Remark,
                    $request->Status,
                    $request->branchId,
                    $modifiedDate,
                    $modifiedUser
                ]
            );

            /*
            |--------------------------------------------------
            | 2️⃣ Delete Old Details by ClassChargeId
            |--------------------------------------------------
            */
            DB::select(
                'SELECT public.delete_classchargedetails(?)',
                [$id]
            );

            /*
            |--------------------------------------------------
            | 3️⃣ Insert New Details
            |--------------------------------------------------
            */
            if ($request->has('ClassChargeDetails')) {
                foreach ($request->ClassChargeDetails as $sd) {

                    $detailsId = (ClassChargeDetails::max('ClassChargeDetailsId') ?? 0) + 1;

                    DB::select(
                        'SELECT public.insert_classchargedetails(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                        [
                            $detailsId,
                            $id,
                            $sd['StandardId'],
                            $sd['DivisionId'],
                            $sd['SubjectId'],
                            $sd['Status'],
                            $request->branchId,
                            $master->CreatedDate,
                            $master->CreatedUser,
                            $modifiedDate,
                            $modifiedUser
                        ]
                    );
                }
            }

            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Class Charge Updated Successfully',
            ]);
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
        $classCharge = ClassCharge::find($id);

        if (!$classCharge) {
            return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'Class Charge Record Not Found',
            ], 404);
        }

        DB::beginTransaction();
        try {
            // 🔹 1. Delete all child records
            DB::select(
                'SELECT public.delete_classchargedetails(?::varchar)',
                [$id]
            );

            // 🔹 2. Delete master record
            DB::select(
                'SELECT public.delete_classcharge(?::varchar)',
                [$id]
            );

            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Class Charge  Deleted',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function ClassChargeReport(Request $request)
    {
        try {

            $data = DB::select(
                'SELECT * FROM public.classcharge_report(?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $request->accYear,
                    $request->employeeId,
                    $request->standardId,
                    $request->divisionId,
                    $request->subjectId,
                    $request->status,
                    $request->fromDate,
                    $request->toDate,
                    $request->userId
                ]
            );

            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => $data
            ], 200);

        } catch (\Throwable $e) {

            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
