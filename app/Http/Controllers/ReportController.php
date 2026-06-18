<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function StudentwiseAttendanceReportByMonth(Request $request)
    {
        try {
            $report = DB::select(
                'SELECT * FROM studentwise_attendance_report_bymonth(?, ?, ?, ?, ?)',
                [
                    $request->branchId,
                    $request->accYear,
                    $request->admno,
                    $request->month,
                    $request->userId
                ]
            );

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Student wise Attendance Report ByMonth',
                'data' => $report,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function StudentwiseAttendanceReportByDate(Request $request)
    {
        try {
            $report = DB::select(
                'SELECT * FROM studentwise_attendance_report_bydate(?, ?, ?, ?, ?)',
                [
                    $request->branchId,
                    $request->accYear,
                    $request->admno,
                    $request->date,
                    $request->userId
                ]
            );

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Student wise Attendance Report ByDate',
                'data' => $report,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    public function SchoolWiseAttendance(Request $request)
    {
        $request->validate([
            'branchId' => 'required|integer',
            // 'accYear' => 'required|string',
            'date' => 'required|date',
        ]);

        try {

       
            $report = DB::select(
                'SELECT * FROM schoolwise_attendance_report(?, ?, ?, ?)',
                [
                    $request->branchId,
                    $request->accYear,
                    $request->date,
                    $request->userId
                ]
            );

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'School wise attendance',
                'data' => $report,
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function ClassWiseAttendanceReportByday(Request $request)
    {
        try {
            $report = DB::select(
                'SELECT * FROM classwise_attendance_report_byday(?, ?, ?, ?, ?, ?)',
                [
                    $request->branchId,
                    $request->accYear,
                    $request->standardId,
                    $request->divisionId,
                    $request->date,
                    $request->userId
                ]
            );

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Class wise attendance report by day',
                'data' => $report,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    public function ClassWiseAttendanceReportBymonth(Request $request)
    {
        try {
            $report = DB::select(
                'SELECT * FROM classwise_attendance_report_bymonth(?, ?, ?, ?, ?, ?)',
                [
                    $request->branchId,
                    $request->accYear,
                    $request->standardId,
                    $request->divisionId,
                    $request->month,
                    $request->userId
                ]
            );

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Class wise attendance report by month',
                'data' => $report,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }




    public function getReport(Request $request)
    {


        $admno = $request->input('admno');
        $accyear = $request->input('accyear');
        $userId = $request->input('userId');

        try {

            $report = DB::select(
                'SELECT * FROM get_full_student_report(?, ?, ?)',
                [$admno, $accyear, $userId]
            );

            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => $report,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    public function getReportByFilter(Request $request)
    {

        try {
            $report = DB::select(
                'SELECT * FROM public.get_student_report_by_filters(?,?,?,?, ?)',
                [
                    $request->accyear,
                    $request->standard,
                    $request->division,
                    $request->gender,
                    $request->userId
                ]
            );
            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => $report,
                'message' => 'Student Report By Filters Fetched Successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function admissionReport(Request $request)
    {
        try {
            $report = DB::select(
                'SELECT * FROM get_student_report_by_admission_filters(?, ?, ?, ?, ?)',
                [
                    $request->accyear,
                    $request->stdonadm,
                    $request->division,
                    $request->gender,
                    $request->userId
                ]
            );

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'data'    => $report,
                'message' => 'Student Report By Admission Fetched Successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 500,
                'error'   => true,
                'data'    => [],
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }


    public function EmployeeReport(Request $request)
    {
        try {

            $result = DB::select(
                'SELECT * FROM public.get_employees_by_filter(?, ?, ?, ?)',
                [
                    $request->branchId,
                    $request->employeeCategory,
                    $request->designationName,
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


    public function ClasswiseMarkListwithTermTypeSubject(Request $request)
    {
        try {

            $branchId   = $request->branchId ?? null;
            $accYear    = $request->AccYear ?? null;
            $standardId = $request->StandardId ?? null;
            $divisionId = $request->DivisionId ?? null;
            $examTerm   = $request->ExamTermName ?? null;
            $userId     = $request->UserId ?? null;   // ✅ added

            $result = DB::select(
                'SELECT * FROM public.classwise_marklist_withtermtype_subject(?::integer, ?::varchar, ?::integer, ?::integer, ?::varchar, ?::varchar)',
                [
                    $branchId,
                    $accYear,
                    $standardId,
                    $divisionId,
                    $examTerm,
                    $userId   // ✅ added
                ]
            );

            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => $result
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function ClasswiseMarkListwithTermType(Request $request)
    {
        try {

            $branchId   = (int) $request->branchId;
            $accYear    = (string) $request->AccYear;
            $standardId = $request->StandardId ?? null;
            $divisionId = $request->DivisionId ?? null;
            $examTermId = $request->ExamTermId ?? null;
            $examTypeId = $request->ExamTypeId ?? null;
            $userId     = $request->UserId ?? null;   // ✅ added

            $result = DB::select(
                'SELECT * FROM public.classwise_marklist_with_termtype(?::integer, ?::varchar, ?::integer, ?::integer, ?::integer, ?::integer, ?::varchar)',
                [
                    $branchId,
                    $accYear,
                    $standardId,
                    $divisionId,
                    $examTermId,
                    $examTypeId,
                    $userId   // ✅ added
                ]
            );

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $result
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function StudentwiseMarkListTermType(Request $request)
    {
        try {

            $branchId   = $request->branchId;
            $accYear    = $request->accYear;
            $examTermId = $request->examTermId ?? null;
            $examTypeId = $request->examTypeId ?? null;
            $userId     = $request->userId ?? null;

            $result = DB::select(
                'SELECT * FROM public.studentwise_marklist_term_type(?, ?, ?, ?, ?)',
                [
                    $branchId,
                    $accYear,
                    $examTermId,
                    $examTypeId,
                    $userId
                ]
            );

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $result
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function ExamMarkReportSingleStudent(Request $request)
    {
        try {

            $report = DB::select(
                'SELECT * FROM public.get_exam_mark_report_single_student(?, ?, ?, ?, ?, ?, ?)',
                [
                    $request->branchId,
                    $request->accYear,
                    $request->standardId,
                    $request->divisionId,
                    $request->examTermId,
                    $request->admno,
                    $request->userId
                ]
            );

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Exam mark report',
                'data'    => $report,
            ], 200);
        } catch (\Exception $e) {

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function forstudentsDiary(Request $request)
    {
        $limit = (int) ($request->limits ?? 10);
        $page  = (int) ($request->page ?? 1);

        // Handle null date correctly
        $diaryDate = ($request->date === 'null' || empty($request->date))
            ? null
            : $request->date;

        $classDiary = DB::select(
            'SELECT * FROM public.get_paginated_classdiary(?,?,?,?,?)',
            [
                $request->branchId,   // branchId
                $request->accYear,    // accYear
                $request->admno,      // admno
                $diaryDate ,           // date
                $request->userId
            ]
        );

        $collection = collect($classDiary);

        $total = $collection->count();

        // Manual pagination
        $paginated = $collection
            ->skip(($page - 1) * $limit)
            ->take($limit)
            ->values();

        return response()->json([
            'status'  => 200,
            'error'   => false,
            'message' => 'Class Diary Retrieved Successfully',
            'data'    => $paginated,
            'meta'    => [
                'total'       => $total,
                'page'        => $page,
                'limit'       => $limit,
                'total_pages' => ceil($total / $limit),
            ]
        ]);
    }

    public function accademicYearWiseFeepending(Request $request)
    {
        try {

            $AccYear    = $request->AccYear;
            $StandardId = $request->StandardId;
            $DivisionId = $request->DivisionId;

            $result = DB::select(
                'SELECT * FROM public.accademic_year_wise_fee_pending(?,?,?)',
                [$AccYear, $StandardId, $DivisionId]
            );

            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => $result
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function accademicYearWiseFeePaidList(Request $request)
    {
        try {

            $result = DB::select(
                'SELECT * FROM public.accademic_year_wise_fee_paid_list(?,?,?, ?)',
                [
                    $request->AccYear,
                    $request->StandardId,
                    $request->DivisionId,
                    $request->userId
                ]
            );

            if (empty($result)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'No paid records found'
                ], 404);
            }

            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => $result
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function classStrengthReport(Request $request)
    {
        try {

            $AccYear = $request->AccYear ?? null;
            $UserId  = $request->UserId ?? null;   // ✅ added

            // ✅ Call PostgreSQL function (now 2 parameters)
            $data = DB::select(
                'SELECT * FROM public.class_strength_report(?::varchar, ?::varchar)',
                [
                    $AccYear,
                    $UserId   // ✅ added
                ]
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

    public function studentsRelativeReport(Request $request)
    {
        try {

            $data = DB::select(
                'SELECT * FROM public.students_relative_report_grid_fill(?, ?, ?)',
                [
                    $request->accyear,                 // required
                    $request->divId ?: 0,             // default 0 = ALL
                    $request->standardId ?: 0          // default 0 = ALL
                ]
            );

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $data
            ]);
        } catch (\Throwable $e) {

            return response()->json([
                'status' => 500,
                'error'  => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    public function subjectWiseExamReport(Request $request)
    {
        try {

            $data = DB::select(
                'SELECT * FROM public.subject_wise_exam_report(?, ?, ?, ?, ?, ?, ?)',
                [
                    $request->accyear ?: null,
                    $request->standardid ?: null,
                    $request->divisionid ?: null,
                    $request->examtermid ?: null,
                    $request->examtypeid ?: null,
                    $request->subjectid ?: null,
                    $request->userId ?: null

                ]
            );

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $data
            ]);
        } catch (\Throwable $e) {

            return response()->json([
                'status' => 500,
                'error'  => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

      public function getIssuedBooks(Request $request)
{
    try {

        $bookNo     = !empty($request->BookNo) ? $request->BookNo : null;
        $bookId     = !empty($request->BookId) ? $request->BookId : null;
        $bookTitle  = !empty($request->BookTitle) ? $request->BookTitle : null;
        $authorId   = !empty($request->AuthorId) ? $request->AuthorId : null;
        $categoryId = !empty($request->CategoryId) ? $request->CategoryId : null;
        $userId     = !empty($request->userId) ? $request->userId : null;

        // Log::info('Issued Books Request', [
        //     'BookNo'     => $bookNo,
        //     'BookId'     => $bookId,
        //     'BookTitle'  => $bookTitle,
        //     'AuthorId'   => $authorId,
        //     'CategoryId' => $categoryId,
        //     'userId'     => $userId
        // ]);

        $result = DB::select(
            'SELECT * FROM public.get_issued_library_books_details(?, ?, ?, ?, ?, ?)',
            [
                $bookNo,
                $bookId,
                $bookTitle,
                $authorId,
                $categoryId,
                $userId
            ]
        );

        return response()->json([
            'status' => 200,
            'error'  => false,
            'count'  => count($result),
            'data'   => $result
        ], 200);

    } catch (\Exception $e) {

        Log::error('Get Issued Books Error', [
            'message' => $e->getMessage(),
            'line'    => $e->getLine(),
            'file'    => $e->getFile()
        ]);

        return response()->json([
            'status'  => 500,
            'error'   => true,
            'message' => $e->getMessage()
        ], 500);
    }
}

       public function getOverdueBooksReport(Request $request)
    {
        try {

            $EmployeeCode = $request->EmployeeCode;
            $Admno = $request->Admno;

            $data = DB::select(
                'SELECT * FROM public.get_overdue_books_report(?, ?)',
                [
                    $EmployeeCode,
                    $Admno
                ]
            );

            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => $data
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function getStudentLibraryHistory(Request $request)
    {
        try {

            $Admno = $request->Admno;
            $FromDate = $request->FromDate;
            $ToDate = $request->ToDate;

            $data = DB::select(
                'SELECT * FROM public.get_student_library_history(?, ?, ?)',
                [
                    $Admno,
                    $FromDate,
                    $ToDate
                ]
            );

            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => $data
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ]);
        }
    }


    public function getStaffLibraryHistory(Request $request)
    {
        try {

            $EmployeeId = $request->EmployeeId;
            $FromDate = $request->FromDate;
            $ToDate = $request->ToDate;

            $data = DB::select(
                'SELECT * FROM public.get_staff_library_history(?, ?, ?)',
                [
                    $EmployeeId,
                    $FromDate,
                    $ToDate
                ]
            );

            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => $data
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ]);
        }
    }


    public function getAvailableBooksReport(Request $request)
    {
        try {

            $BookNo = $request->BookNo;
            $BookTitle = $request->BookTitle;
            $AuthorId = $request->AuthorId;

            $data = DB::select(
                'SELECT * FROM public.get_available_books_report(?, ?, ?)',
                [
                    $BookNo,
                    $BookTitle,
                    $AuthorId
                ]
            );

            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => $data
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ]);
        }
    }
}
