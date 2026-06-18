<?php

namespace App\Http\Controllers;

use App\Models\TimeTableDetails;
use App\Models\TimeTableMaster;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class TimeTableMasterController extends Controller
{
    public function index(Request $request)
    {
        try {

            $branchId = $request->branchId;
            $accyear  = $request->accyear;
            $userId   = $request->userId;

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $accyear  = ($accyear === 'null' || $accyear === null) ? null : $accyear;
            $userId   = ($userId === 'null' || $userId === null) ? null : $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_timetablemaster_by_branch(?, ?, ?)',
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

            // 🔹 Get Master
            $master = DB::select(
                'SELECT * FROM public.get_timetablemaster_by_id(?)',
                [$id]
            );

            if (empty($master)) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message' => 'Time Table Not Found'
                ], 404);
            }

            // 🔹 Get Details
            $details = DB::select(
                'SELECT * FROM public.get_timetable_details_by_masterid(?)',
                [$id]
            );

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => [
                    'Master'  => $master[0],   // single record
                    'Details' => $details      // multiple records
                ]
            ], 200);
        } catch (\Throwable $e) {

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function store(Request $request)
    {
        DB::beginTransaction();

        try {

            // 🔹 Generate Master ID
            $masterId = (TimeTableMaster::max('timeTableMasterId') ?? 0) + 1;

            $now  = now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $user = $request->CreatedUser;

            /*
            |--------------------------------------------------
            | 1️⃣ Insert TimeTableMaster (MASTER)
            |--------------------------------------------------
            */
            DB::select(
                'SELECT public.insert_timetable_master(?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $masterId,
                    $request->AccYear,
                    $request->StandardId,
                    $request->DivisionId,
                    $request->userId,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $request->CreatedUser,
                ]
            );

            /*
            |--------------------------------------------------
            | 2️⃣ Insert TimeTableDetails (CHILD)
            |--------------------------------------------------
            */
            if (!empty($request->TimeTableDetails)) {

                foreach ($request->TimeTableDetails as $detail) {

                    $detailsId = (TimeTableDetails::max('timeTableDetailsId') ?? 0) + 1;

                    DB::select(
                        'SELECT public.insert_timetable_details(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                        [
                            $detailsId,
                            $masterId,               // FK from master
                            $detail['DayName'],
                            $detail['PeriodNo'],
                            $detail['SubjectId'],
                            $request->userId,
                            $request->branchId,
                            now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                            $request->CreatedUser,
                            null,   // ModifiedDate
                            null    // ModifiedUser
                        ]
                    );
                }
            }

            DB::commit();

            return response()->json([
                'status'  => 201,
                'error'   => false,
                'message' => 'Time Table Created Successfully'
            ], 201);
        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function update(Request $request, $id)
    {
        $master = TimeTableMaster::find($id);

        if (!$master) {
            return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'Time Table Not Found',
            ], 404);
        }

        DB::beginTransaction();

        try {

            $modifiedDate = now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $modifiedUser = $request->ModifiedUser;

            /*
            |--------------------------------------------------
            | 1️⃣ Update TimeTable Master
            |--------------------------------------------------
            */
            DB::select(
                'SELECT public.update_timetable_master(?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $id,
                    $request->AccYear,
                    $request->StandardId,
                    $request->DivisionId,
                    $request->userId,
                    $request->branchId,
                    $modifiedDate,
                    $modifiedUser
                ]
            );

            /*
            |--------------------------------------------------
            | 2️⃣ Delete Old Details by MasterId
            |--------------------------------------------------
            */
            DB::select(
                'SELECT public.delete_timetabledetails_by_masterid(?)',
                [$id]   // make sure function deletes by timeTableMasterId
            );

            /*
            |--------------------------------------------------
            | 3️⃣ Insert New Details
            |--------------------------------------------------
            */
            if ($request->has('TimeTableDetails')) {

                foreach ($request->TimeTableDetails as $detail) {

                    $detailsId = (TimeTableDetails::max('timeTableDetailsId') ?? 0) + 1;

                    DB::select(
                        'SELECT public.insert_timetable_details(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                        [
                            $detailsId,
                            $id,                           // FK master id
                            $detail['DayName'],
                            $detail['PeriodNo'],
                            $detail['SubjectId'],
                            $request->userId,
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
                'message' => 'Time Table Updated Successfully',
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
        $timeTable = TimeTableMaster::find($id);

        if (!$timeTable) {
            return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'Time Table Record Not Found',
            ], 404);
        }

        DB::beginTransaction();

        try {

            // 🔹 1. Delete all child records (Details)
            DB::select(
                'SELECT public.delete_timetabledetails_by_masterid(?)',
                [$id]
            );

            // 🔹 2. Delete master record
            DB::select(
                'SELECT public.delete_timetable_master(?)',
                [$id]
            );

            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Time Table Deleted Successfully',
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

    public function getTimeTableByFilters(Request $request)
    {
        try {

            $result = DB::select(
                'SELECT * FROM public.get_timetable_by_filters(?, ?, ?, ?, ?)',
                [
                    $request->AccYear,
                    $request->StandardId,
                    $request->DivisionId,
                    $request->branchId,
                    $request->userId
                ]
            );

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $result
            ]);
        } catch (\Throwable $e) {

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
