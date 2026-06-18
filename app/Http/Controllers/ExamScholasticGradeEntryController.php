<?php

namespace App\Http\Controllers;
use App\Models\ExamScholasticGradeEntry;
use App\Models\ExamScholasticGradeEntryDetails;

use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class ExamScholasticGradeEntryController extends Controller
{

    public function index(Request $request)
    {
        try {
            $branchId = $request->branchId;
            $userId   = $request->userId;

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_exam_scholastic_grade_entry(?, ?)',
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

            // ==========================================
            // Get Master
            // ==========================================
            $master = DB::select(
                'SELECT * FROM public.get_exam_scholastic_grade_entry_by_id(?)',
                [$id]
            );

            // If not found
            if (empty($master)) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'Record not found'
                ], 404);
            }

            // ==========================================
            // Get Details
            // ==========================================
            $details = DB::select(
                'SELECT * FROM public.get_exam_scholastic_grade_entry_details_by_entry(?)',
                [$id]
            );

            // ==========================================
            // Final Response (Nested)
            // ==========================================
            return response()->json([
                'status'  => 200,
                'error'   => false,
                'data'    => [
                    'master'  => $master[0],   // single object
                    'details' => $details      // array
                ]
            ]);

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

            // ==========================================
            // Common Timestamp
            // ==========================================
            $now = now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');

            // ==========================================
            // Generate Master ID
            // ==========================================
            $GradeEntryId = (DB::table('tbl_ExamScholasticGradeEntry')->max('GradeEntryId') ?? 0) + 1;

            // ==========================================
            // Insert Master
            // ==========================================
            DB::select(
                'SELECT public.insert_exam_scholastic_grade_entry(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $GradeEntryId,
                    $request->AccYear,
                    $request->ExamScholasticTermId,
                    $request->ScholasticActivitiesId,
                    $request->StandardId,
                    $request->DivisionId,
                    $request->Date,
                    $request->Status,
                    $request->branchId,
                    $now,
                    $request->CreatedUser
                ]
            );

            // ==========================================
            // Insert Details
            // ==========================================
            if (!empty($request->details) && is_array($request->details)) {

                foreach ($request->details as $item) {

                    $GradeEntrySplitId = (DB::table('tbl_ExamScholasticGradeEntryDetails')->max('GradeEntrySplitId') ?? 0) + 1;

                    DB::select(
                        'SELECT public.insert_exam_scholastic_grade_entry_details(?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                        [
                            $GradeEntrySplitId,
                            $GradeEntryId,
                            $item['Admno'] ?? null,
                            $item['Grade'] ?? null,
                            $item['Status'] ?? true,
                            $request->branchId,
                            $now,                    // CreatedDate
                            $request->CreatedUser,   // CreatedUser
                            null,                    // ModifiedDate 👈 FIX
                            null    // ModifiedUser 👈 FIX
                        ]
                    );
                }
            }

            DB::commit();

            return response()->json([
                'status'  => 201,
                'error'   => false,
                'message' => 'Grade Entry Created Successfully',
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
        DB::beginTransaction();

        try {

            // ==========================================
            // Common Timestamp
            // ==========================================
            $now = now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');

            // ==========================================
            // Update Master
            // ==========================================
            DB::select(
                'SELECT public.update_exam_scholastic_grade_entry(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $id,
                    $request->AccYear,
                    $request->ExamScholasticTermId,
                    $request->ScholasticActivitiesId,
                    $request->StandardId,
                    $request->DivisionId,
                    $request->Date,
                    $request->Status,
                    $request->branchId,
                    $now,
                    $request->ModifiedUser
                ]
            );

            // ==========================================
            // Delete Old Details (Function Based)
            // ==========================================
            DB::select(
                'SELECT public.delete_exam_scholastic_grade_entry_details_by_entry(?)',
                [$id]
            );

            // ==========================================
            // Insert New Details
            // ==========================================
            if (!empty($request->details) && is_array($request->details)) {

                foreach ($request->details as $item) {

                    $GradeEntrySplitId = (DB::table('tbl_ExamScholasticGradeEntryDetails')->max('GradeEntrySplitId') ?? 0) + 1;

                    DB::select(
                        'SELECT public.insert_exam_scholastic_grade_entry_details(?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                        [
                            $GradeEntrySplitId,
                            $id,
                            $item['Admno'] ?? null,
                            $item['Grade'] ?? null,
                            $item['Status'] ?? true,
                            $request->branchId,
                            $now,                    // CreatedDate
                            $request->ModifiedUser,  // CreatedUser
                            $now,                    // ModifiedDate
                            $request->ModifiedUser   // ModifiedUser
                        ]
                    );
                }
            }

            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Grade Entry Updated Successfully',
            ]);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();

        try {

            // ==========================================
            // Check if record exists
            // ==========================================
            $gradeEntry = DB::table('tbl_ExamScholasticGradeEntry')
                ->where('GradeEntryId', $id)
                ->first();

            if (empty($gradeEntry)) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message'=> 'GradeEntryId not found',
                ], 404);
            }

            // ==========================================
            // Delete Details First
            // ==========================================
            DB::select(
                'SELECT public.delete_exam_scholastic_grade_entry_details_by_entry(?)',
                [$id]
            );

            // ==========================================
            // Delete Master
            // ==========================================
            DB::select(
                'SELECT public.delete_exam_scholastic_grade_entry(?)',
                [$id]
            );

            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Grade Entry deleted successfully',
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