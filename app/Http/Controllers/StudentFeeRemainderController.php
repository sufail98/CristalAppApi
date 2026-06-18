<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentFeeRemainderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function getById($id)
    {
        try {
            $row = DB::selectOne(
                "SELECT * FROM public.fn_studentfeeremainder_get_by_id(:id)",
                ['id' => $id]
            );

            if (!$row) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'Not found'
                ], 404);
            }

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $row
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $row = DB::selectOne(
                "SELECT public.fn_studentfeeremainder_insert(
                    :accyear, :admno, :reminderhead, :notes, :status, :branchid, :createduser
                ) AS id",
                [
                    'accyear'      => $request->input('accyear'),
                    'admno'        => $request->input('admno'),
                    'reminderhead' => $request->input('reminderhead'),
                    'notes'        => $request->input('notes'),
                    'status'       => $request->input('status'),   // true/false
                    'branchid'     => $request->input('branchid'),
                    'createduser'  => $request->input('createduser'),
                ]
            );

            return response()->json([
                'status'  => 201,
                'error'   => false,
                'message' => 'Inserted successfully',
                'id'      => $row->id ?? null
            ], 201);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */

    public function getByBranchId(Request $request)
    {
        try {

            $rows = DB::select(
                'SELECT * FROM public.fn_studentfeeremainder_get_by_branchid(?, ?)',
                [
                    $request->branchId,
                    $request->userId
                ]
            );

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $rows
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $row = DB::selectOne(
                "SELECT public.fn_studentfeeremainder_update(
                :id, :accyear, :admno, :reminderhead, :notes, :status, :branchid, :modifeduser
            ) AS updated",
                [
                    'id'          => $id,
                    'accyear'     => $request->input('accyear'),
                    'admno'       => $request->input('admno'),
                    'reminderhead' => $request->input('reminderhead'),
                    'notes'       => $request->input('notes'),
                    'status'      => $request->input('status'),   // true/false
                    'branchid'    => $request->input('branchid'),
                    'modifeduser' => $request->input('modifeduser'),
                ]
            );

            if ((int)($row->updated ?? 0) === 0) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'Not found'
                ], 404);
            }

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Updated successfully'
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $row = DB::selectOne(
                "SELECT public.fn_studentfeeremainder_delete(:id) AS deleted",
                ['id' => $id]
            );

            if ((int)($row->deleted ?? 0) === 0) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'Not found'
                ], 404);
            }

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Deleted successfully'
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function getReminder(Request $request)
    {

        try {

            $admno = $request->admno;

            $data = DB::select(
                "SELECT * FROM public.fn_student_fee_reminder_popup(?)",
                [$admno]
            );

            return response()->json([
                'success' => true,
                'count'   => count($data),
                'data'    => $data,
                'showPopup' => count($data) > 0 ? true : false
            ], 200);
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
    public function updateStatus(Request $request)
    {

        try {

            $id = $request->studentfeeremainderid;
            $status = $request->status;

            $result = DB::selectOne(
                "SELECT public.fn_student_fee_reminder_status_update(?, ?) AS updated",
                [$id, $status]
            );

            return response()->json([
                'success' => true,
                'updated' => $result->updated
            ], 200);
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}