<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExamMarkEntryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    try {
        $id       = $request->id;
        $userId   = $request->userId;

        $id     = ($id === 'null' || $id === null) ? null : (int) $id;
        $userId = ($userId === 'null' || $userId === null) ? null : (int) $userId;

        $data = DB::select(
            "SELECT * FROM public.get_exam_mark_entry_by_branch(?, ?)",
            [$id, $userId]
        );

        if (!$data) {
            return response()->json([
                'status' => false,
                'message' => 'Record not found'
            ], 404);
        }

        $record = (array) $data[0];

        if (isset($record['Details'])) {
            $record['Details'] = json_decode($record['Details'], true);
        }

        return response()->json([
            'status' => true,
            'data' => $record
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'error' => $e->getMessage()
        ], 500);
    }
}
    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {

            $master = DB::select(
                'SELECT public.insert_mark_entry(
    ?::int,
    ?::varchar,
    ?::numeric,
    ?::numeric,
    ?::numeric,
    ?::numeric,
    ?::numeric,
    ?::numeric,
    ?::numeric,
    ?::numeric,
    ?::timestamp,
    ?::boolean,
    ?::int,
    ?::timestamp,
    ?::varchar
) AS id',
                [
                    $request->employeeId,
                    $request->AccYear,
                    $request->ExamTermId,
                    $request->ExamTypeId,
                    $request->StandardId,
                    $request->DivisionId,
                    $request->SubjectId,
                    $request->GradePlanId,
                    $request->MaxTE,
                    $request->MaxCE,
                    $request->ExamDate,
                    $request->Status,
                    $request->branchId,
                    now(),
                    $request->CreatedUser
                ]
            );

            $markEntryId = $master[0]->id;


            foreach ($request->details as $row) {

                DB::statement(
                    'SELECT public.insert_mark_entry_split(
        ?::numeric,
        ?::text,
        ?::text,
        ?::text,
        ?::text,
        ?::text,
        ?::boolean,
        ?::text,
        ?::int,
        ?::timestamptz,
        ?::text
    )',
                    [
                        $markEntryId,
                        $row['Admno'],             // TEXT
                        $row['TE'] ?? null,        // TEXT
                        $row['CE'] ?? null,        // TEXT
                        $row['GRADE'] ?? null,     // TEXT
                        $row['Absent'] ?? null,    // TEXT
                        $row['Status'] ?? true,    // BOOLEAN
                        $row['Narration'] ?? null, // TEXT
                        $request->branchId,        // INTEGER
                        now(),                     // TIMESTAMP WITH TIME ZONE
                        $request->CreatedUser      // TEXT
                    ]
                );
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Inserted successfully',
                'MarkEntryId' => $markEntryId
            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $branchId)
    {
        try {
            $data = DB::select(
                "SELECT * FROM public.get_exam_mark_entry_by_id(?)",
                [$id]
            );


            if (!$data) {
                return response()->json([
                    'status' => false,
                    'message' => 'No records found'
                ], 404);
            }

            // Decode Details for each record
            $data = array_map(function ($record) {
                $record = (array) $record; // convert stdClass to array
                if (isset($record['Details'])) {
                    $record['Details'] = json_decode($record['Details'], true);
                }
                return $record;
            }, $data);

            return response()->json([
                'status' => true,
                'count' => count($data),
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'error' => $e->getMessage()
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
    public function update(Request $request, string $id)
    {
        DB::beginTransaction();

        try {
            $result = DB::selectOne(
                'SELECT public.update_exam_mark_entry(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?) AS message',
                [
                    $id,
                    $request->employeeId,
                    $request->AccYear,
                    $request->ExamTermId,
                    $request->ExamTypeId,
                    $request->StandardId,
                    $request->DivisionId,
                    $request->SubjectId,
                    $request->GradePlanId,
                    $request->MaxTE,
                    $request->MaxCE,
                    $request->ExamDate,
                    $request->Status,
                    $request->branchId,
                    $request->ModifiedUser,
                    json_encode($request->details) // ✅ 16th parameter
                ]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => $result->message
            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        DB::beginTransaction();

        try {

            $result = DB::selectOne(
                'SELECT public.delete_exam_mark_entry(?) AS message',
                [$id]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => $result->message
            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }



    public function IndividualStudentReport(Request $request)
    {
        try {
            $data = DB::select("SELECT * FROM public.get_student_exam_marks(?,?,?,?,?,?,?)", [
                $request->Admno,
                $request->AccYear,
                $request->Standard,
                $request->Division,
                $request->ExamTerm,
                $request->ExamType,
                $request->userId
            ]);
            if (!$data) {
                return response()->json([
                    "status" => 400,
                    "message" => "No records found"
                ]);
            }
            return response()->json([
                "status" => 200,
                "error" => false,
                "data" => $data,
                "message" => "Individual Student Report Fetched Successfully"

            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function ClassWiseListReport(Request $request)
    {
        try {
            $data = DB::select(
                "SELECT * FROM public.get_classwise_subject_marks(?, ?, ?, ?, ?, ?, ?)",
                [
                    $request->AccYear,
                    $request->Standard,
                    $request->Division,
                    $request->ExamTerm,
                    $request->ExamType,
                    $request->Subject,
                    $request->userId
                ]
            );

            if (!$data) {
                return response()->json([
                    'status' => false,
                    'message' => 'No records found'
                ]);
            }

            return response()->json([
                "status" => 200,
                "error" => false,
                "data" => $data,
                'message' => "Class wise Report Fetched Successfully"
            ], 200);
        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'error' => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function TypeWiseListReport(Request $request)
    {
        try {
            $data = DB::select(
                "SELECT * FROM public.get_typewise_marks(?, ?, ?, ?, ?, ?)",
                [
                    $request->AccYear,
                    $request->Standard,
                    $request->Division,
                    $request->ExamTerm,
                    $request->ExamType,
                    $request->userId
                ]
            );

            if (!$data) {
                return response()->json([
                    'status' => false,
                    'message' => 'No records found'
                ], 200);
            }
            return response()->json([
                "status" => 200,
                "error" => false,
                "data" => $data,
                'message' => "Type wise Report Fetched Successfully"
            ], 200);
        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'error' => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function classwiseMarkList(Request $request)
    {
        $branchId = $request->branchId;
        $accYear = $request->AccYear;
        $standardId = $request->StandardId;
        $divisionId = $request->DivisionId;
        $examTermId = $request->ExamTermId;
        $userId = $request->userId;
        try {
            $marks = DB::select(
                'SELECT * FROM public.get_classwise_marklist_with_term(?, ?, ?, ?, ?, ?)',
                [$branchId, $accYear, $standardId, $divisionId, $examTermId, $userId]
            );

            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => $marks,
                'message' => 'Classwise Marklist With Term Fetched Successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => 'Failed to fetch marks: ' . $e->getMessage()
            ]);
        }
    }
}