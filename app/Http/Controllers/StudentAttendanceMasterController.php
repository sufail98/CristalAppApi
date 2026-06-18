<?php

namespace App\Http\Controllers;

use App\Models\StudentAttendanceMaster;
use App\Models\StudentAttendanceDetails;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class StudentAttendanceMasterController extends Controller
{

    

    public function index(Request $request)
    {
        try {

            $result = DB::select(
                'SELECT * FROM public.get_all_student_attendance_master(?, ?)',
                [
                    $request->branchId,
                    $request->userId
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
    public function show($id)
    {
        try {
            // 🔹 Get Master Record
            $master = DB::select(
                'SELECT * FROM public.get_student_attendance_master_byid(?)',
                [$id]
            );

            if (empty($master)) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'Attendance record not found'
                ], 404);
            }

            // 🔹 Get Details Records
            $details = DB::select(
                'SELECT * FROM public.get_student_attendance_details_by_master_id(?)',
                [$id]
            );

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'data'    => [
                    'master'  => $master[0],   // single record
                    'details' => $details      // array of students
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

            /*
            |--------------------------------------------------------------------------
            | Check Existing Attendance
            |--------------------------------------------------------------------------
            */

            $alreadyExists = DB::table('tbl_StudentAttendanceMaster as m')
                ->join(
                    'tbl_StudentAttendanceDetails as d',
                    'd.StudentattendanceMasterId',
                    '=',
                    'm.StudentattendanceMasterId'
                )
                ->whereDate('m.date', $request->date)
                ->where('m.StandardId', $request->StandardId)
                ->where('m.DivisionId', $request->DivisionId)
                ->where('m.branchId', $request->branchId)
                ->whereIn(
                    'd.AdmissionNo',
                    collect($request->StudentAttendanceDetails)
                        ->pluck('AdmissionNo')
                        ->toArray()
                )
                ->exists();

            if ($alreadyExists) {

                DB::rollBack();

                return response()->json([
                    'status' => 409,
                    'error'  => true,
                    'message' => 'Attendance already entered for selected students on this date'
                ], 409);
            }

            /*
            |--------------------------------------------------------------------------
            | Generate Master ID
            |--------------------------------------------------------------------------
            */

            $masterId = (StudentAttendanceMaster::max('StudentattendanceMasterId') ?? 0) + 1;
            $masterId = (string) $masterId;

            /*
            |--------------------------------------------------------------------------
            | Insert Master
            |--------------------------------------------------------------------------
            */

            DB::statement(
                'SELECT public.insert_student_attendance_master(?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $masterId,
                    $request->date,
                    $request->AccYear,
                    $request->narration,
                    $request->StandardId,
                    $request->DivisionId,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $request->CreatedUser
                ]
            );

            /*
            |--------------------------------------------------------------------------
            | Insert Details
            |--------------------------------------------------------------------------
            */

            if ($request->has('StudentAttendanceDetails')) {

                $detailsId = (StudentAttendanceDetails::max('StudentattendanceDetailsId') ?? 0);

                foreach ($request->StudentAttendanceDetails as $sd) {

                    $detailsId++;

                    DB::statement(
                        'SELECT public.insert_student_attendance_details(?, ?, ?, ?, ?, ?, ?)',
                        [
                            (string)$detailsId,
                            $masterId,
                            $sd['AdmissionNo'],
                            $sd['status'],
                            $request->branchId,
                            now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                            $request->CreatedUser
                        ]
                    );
                }
            }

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
    public function update(Request $request, $id)
    {
        $master = StudentAttendanceMaster::find($id);

        if (!$master) {
            return response()->json([
                'status' => 404,
                'error' => true,
                'message' => 'Attendance Record Not Found',
            ], 404);
        }

        DB::beginTransaction();
        try {

            $modifiedDate = now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $modifiedUser = $request->ModifiedUser;

            // 🔹 1. Update Attendance Master
            DB::select(
                'SELECT public.update_student_attendance_master(?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $id,
                    $request->date,
                    $request->AccYear,
                    $request->narration,
                    $request->StandardId,
                    $request->DivisionId,
                    $request->branchId,
                    $modifiedDate,
                    $modifiedUser
                ]
            );

            // 🔹 2. Delete Old Details
            DB::select(
                'SELECT public.delete_student_attendance_details_by_masterid(?)',
                [$id]
            );

            // 🔹 3. Insert New Details
            if ($request->has('StudentAttendanceDetails')) {
                foreach ($request->StudentAttendanceDetails as $sd) {

                    $detailsId = (string) ((StudentAttendanceDetails::max('StudentattendanceDetailsId') ?? 0) + 1);

                    DB::select(
                        'SELECT public.insert_student_attendance_details(?, ?, ?, ?, ?, ?, ?)',
                        [
                            $detailsId,
                            $id,
                            $sd['AdmissionNo'],
                            $sd['status'],
                            $request->branchId,
                            $master->CreatedDate,   // same as damage example
                            $master->CreatedUser
                        ]
                    );
                }
            }

            // 🔹 4. Update Modified fields in Details (like stock posting logic style)
            DB::table('tbl_StudentAttendanceDetails')
                ->where('StudentattendanceMasterId', $id)
                ->update([
                    'ModifiedDate' => $modifiedDate,
                    'ModifiedUser' => $modifiedUser
                ]);

            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Attendance Updated Successfully',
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
        $attendance = StudentAttendanceMaster::find($id);

        if (!$attendance) {
            return response()->json([
                'status' => 404,
                'error'  => true,
                'message' => 'Attendance Record Not Found',
            ], 404);
        }

        DB::beginTransaction();
        try {

            // 🔹 1. Delete Attendance Details (child table)
            DB::select(
                'SELECT public.delete_student_attendance_details_by_masterid(?)',
                [$id]
            );

            // 🔹 2. Delete Attendance Master (parent table)
            DB::select(
                'SELECT public.delete_student_attendance_master(?)',
                [$id]
            );

            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Attendance Deleted Successfully',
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
}
