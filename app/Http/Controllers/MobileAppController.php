<?php

namespace App\Http\Controllers;

use App\Models\AccYear;
use App\Models\CurrentStatus;
use App\Models\StudentAdmission;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MobileAppController extends Controller
{
    public function studentLogin(Request $request)
    {
        $request->validate([
            'admno' => 'required',
            'dob'   => 'required|date',
        ]);

        $student = StudentAdmission::where('Admno', $request->admno)
            ->whereDate('DOB', $request->dob)
            ->first();

        if (!$student) {
            return response()->json([
                'status'  => false,
                'message' => 'Invalid Admission No or DOB'
            ], 401);
        }

        $accYear = AccYear::where('status', true)->first();

        $currentStatus = CurrentStatus::with('division', 'standard')
            ->where('Admno', $request->admno)
            ->where('AccYear', $accYear->AccYear)
            ->first();

        $token = $student->createToken('student-token')->plainTextToken;

        return response()->json([
            'status'  => true,
            'message' => 'Login successful',
            'token'   => $token,
            'student' => array_merge($student->toArray(), [
                'currentStudentDivisionId' => $currentStatus?->DivisionId,
                'currentStudentStandardId' => $currentStatus?->StandardId,
                'StudentDivision' => $currentStatus?->division?->Division,
                'StudentStandard' => $currentStatus?->standard?->Standard,
            ]),
        ]);
    }
    public function checkRegistration(Request $request)
    {
        //dd($request->all());
        DB::beginTransaction();
        try {
            $deviceId = $request->deviceId;

            $result = DB::select(
                "SELECT * FROM public.get_van_sale_registration_app(?)",
                [$deviceId]
            );
            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => $result[0] ?? null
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
                'SELECT * FROM public.get_timetable_by_filters_app(?, ?, ?,?)',
                [
                    $request->AccYear,
                    $request->StandardId,
                    $request->DivisionId,
                    $request->branchId,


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

    public function getAdmissionClassDiary(Request $request)
    {
        try {

            $admno   = $request->AdmNo;
            $accyear = $request->AccYear;

            $data = DB::select(
                'SELECT * FROM public.get_admission_classdiary_app(?, ?)',
                [$admno, $accyear]
            );

            $baseUrl = url('/');

            foreach ($data as $row) {
                if (!empty($row->EmployeePhoto)) {
                    $row->EmployeePhoto = $baseUrl . '/storage/employees/' . $row->EmployeePhoto;
                } else {
                    $row->EmployeePhoto = null;
                }
                if (!empty($row->files)) {

                    $files = json_decode($row->files, true);
                    $formattedFiles = [];

                    foreach ($files as $file) {

                        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));

                        if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
                            $type = 'image';
                        } elseif ($extension === 'pdf') {
                            $type = 'pdf';
                        } elseif (in_array($extension, ['xls', 'xlsx', 'csv'])) {
                            $type = 'excel';
                        } else {
                            $type = 'file';
                        }

                        $formattedFiles[] = [
                            'url'  => $baseUrl . '/storage/' . $file,
                            'type' => $type
                        ];
                    }

                    $row->files = $formattedFiles;
                } else {
                    $row->files = [];
                }
            }

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $data
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'status' => 500,
                'error'  => true,
                'message' => $e->getMessage()
            ]);
        }
    }
    public function feePaidList(Request $request)
    {
        try {


            $result = DB::select(
                'SELECT * FROM public.fn_get_fee_paid_list_app(?, ?)',
                [$request->accyear, $request->admno]
            );

            $data = collect($result)->map(function ($item) {
                return [
                    'FeePaymentMasterId' => $item->FeePaymentMasterId,
                    'receiptNo'          => $item->receiptNo,
                    'Date'               => $item->Date,
                    'paymentMode'        => $item->paymentMode,
                    'totalPaidAmount'    => $item->totalPaidAmount,
                    'Narration'          => $item->Narration,
                    'details'            => is_string($item->details)
                        ? json_decode($item->details, true)
                        : $item->details,
                ];
            });

            return response()->json([
                'status' => true,
                'message' => 'Fee paid list fetched successfully',
                'data' => $data,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch fee paid list',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    public function getUnpaidFees(Request $request)
    {


        try {
            $accYear = $request->accyear;
            $admno   = $request->admno;

            $feeSettings = DB::select(
                'SELECT * FROM public.fee_payment_student_fee_settings_grid_fill_app(?, ?)',
                [$accYear, $admno]
            );

            $pendingFees = DB::select(
                'SELECT * FROM public.fee_payment_pending_list_grid_fill_app(?, ?)',
                [$accYear, $admno]
            );

            $data = collect($feeSettings)
                ->merge($pendingFees)
                ->values();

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
    public function feedReport(Request $request)
    {
        $standardId   = $request->input('StandardId');
        $divisionId   = $request->input('DivisionId');
        $fromDateTime = $request->input('FromDateTime') ?: null;

        $admissionNo  = $request->input('admissionNo')
            ?? $request->input('AdmissionNo')
            ?? $request->input('admNo');
        $branchId     = $request->input('branchId');

        $page    = (int) $request->input('page', 1);
        $perPage = (int) $request->input('per_page', 10);
        $offset  = ($page - 1) * $perPage;

        try {
            $fnParams = [
                'standardId'   => $standardId,
                'divisionId'   => $divisionId,
                'fromDateTime' => $fromDateTime,
                'branchId'     => $branchId,
                'limit'        => $perPage,
                'offset'       => $offset,
                'admissionNo'  => $admissionNo,
            ];

            $result = DB::select(
                'SELECT * FROM public.get_feed_report_with_files_app(?::jsonb)',
                [json_encode($fnParams)]
            );

            $totalResult = DB::selectOne(
                'SELECT public.get_feed_report_with_files_count_app(?, ?, ?) as total',
                [$standardId, $divisionId, $fromDateTime]
            );

            $total = $totalResult->total ?? 0;

            $result = collect($result)->map(function ($item) {

                $item->StandardId = $item->StandardId ? json_decode($item->StandardId, true) : [];

                $item->Files = $item->Files
                    ? collect(json_decode($item->Files, true))->map(function ($file) {
                        $file['Image'] = !empty($file['Image']) ? url($file['Image']) : null;
                        return $file;
                    })->toArray()
                    : [];

                $item->Image = $item->Image
                    ? collect(json_decode($item->Image, true))->map(function ($img) {
                        return !empty($img) ? url($img) : null;
                    })->filter()->values()->toArray()
                    : [];
                $item->videoUrl = $item->videoUrl
                    ? collect(
                        is_string($item->videoUrl)
                            ? json_decode($item->videoUrl, true)
                            : $item->videoUrl
                    )->map(function ($video) {

                        // If simple string
                        if (is_string($video)) {
                            return !empty($video) ? url($video) : null;
                        }

                        // If object format
                        if (is_array($video)) {

                            if (isset($video['url'])) {
                                $video['url'] = !empty($video['url'])
                                    ? url($video['url'])
                                    : null;
                            }

                            return $video;
                        }

                        return null;
                    })->filter()->values()->toArray()
                    : [];
                $item->Subjects = $item->Subjects ? json_decode($item->Subjects, true) : [];

                if (isset($item->IsLiked)) {
                    $item->IsLiked = ($item->IsLiked === true || $item->IsLiked === 't' || $item->IsLiked === 1 || $item->IsLiked === '1');
                } else {
                    $item->IsLiked = false;
                }

                if ($item->CreatedDate) {
                    $createdDate = Carbon::parse($item->CreatedDate);
                    $item->CreatedDateFormatted = $createdDate->format('d-m-Y');
                    $item->CreatedTime = $createdDate->format('h:i A');
                } else {
                    $item->CreatedDateFormatted = null;
                    $item->CreatedTime = null;
                }

                if ($item->ModifiedDate) {
                    $modifiedDate = Carbon::parse($item->ModifiedDate);
                    $item->ModifiedDateFormatted = $modifiedDate->format('d-m-Y');
                    $item->ModifiedTime = $modifiedDate->format('h:i A');
                } else {
                    $item->ModifiedDateFormatted = null;
                    $item->ModifiedTime = null;
                }

                return $item;
            });

            $paginatedData = new LengthAwarePaginator(
                $result,
                $total,
                $perPage,
                $page,
                [
                    'path'  => $request->url(),
                    'query' => $request->query(),
                ]
            );

            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => $paginatedData->items(),
                'pagination' => [
                    'total' => $paginatedData->total(),
                    'per_page' => $paginatedData->perPage(),
                    'current_page' => $paginatedData->currentPage(),
                    'last_page' => $paginatedData->lastPage(),
                    'from' => $paginatedData->firstItem(),
                    'to' => $paginatedData->lastItem(),
                ],
                'message' => 'Feed master report fetched successfully'
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ]);
        }
    }
    public function index($Id)
    {
        try {

            $branchId = ($Id === 'null' || $Id === null) ? null : (int) $Id;
            $result = DB::select(
                'SELECT * FROM public.get_all_examterm_app(?)',
                [$branchId]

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
    public function ExamMarkReportSingleStudent(Request $request)
    {
        try {

            $report = DB::select(
                'SELECT * FROM public.get_exam_mark_report_single_student_app(?, ?, ?, ?, ?, ?)',
                [
                    $request->branchId,
                    $request->accYear,
                    $request->standardId,
                    $request->divisionId,
                    $request->examTermId,
                    $request->admno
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
    public function getMaterialClasswise(Request $request)
    {
        try {


            $materials = DB::select(
                'SELECT * FROM public.get_material_classwise_app(?, ?, ?, ?)',
                [
                    $request->branchId,
                    $request->accYear,
                    $request->standardId,
                    $request->divisionId,
                ]
            );

            // ✅ Convert path to full URL
            $materials = collect($materials)->map(function ($item) {
                $item->Material = $item->Material
                    ? asset($item->Material)
                    : null;

                return $item;
            });

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Materials fetched successfully',
                'data'    => $materials,
            ], 200);
        } catch (\Exception $e) {

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    public function StudentwiseAttendanceReportByDate(Request $request)
    {
        try {
            $report = DB::select(
                'SELECT * FROM studentwise_attendance_report_bydate_app(?, ?, ?, ?)',
                [
                    $request->branchId,
                    $request->accYear,
                    $request->admno,
                    $request->date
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
    public function StudentwiseAttendanceReportByMonth(Request $request)
    {
        try {

            $branchId = $request->branchId;
            $accYear  = $request->accYear;
            $admno    = $request->admno;
            $month    = $request->month;

            // ✅ Monthly Attendance Report
            $report = DB::select(
                'SELECT * FROM studentwise_attendance_report_bymonth_app(?, ?, ?, ?)',
                [$branchId, $accYear, $admno, $month]
            );

            // ✅ Fetch Narration Date-wise
            $narrations = DB::select(
                'SELECT
                    M."date",
                    M."narration",
                    D."status"
                FROM public."tbl_StudentAttendanceMaster" M
                INNER JOIN public."tbl_StudentAttendanceDetails" D
                    ON M."StudentattendanceMasterId" = D."StudentattendanceMasterId"
                WHERE
                    M."branchId" = ?
                    AND M."AccYear" = ?
                    AND D."AdmissionNo" = ?
                    AND EXTRACT(MONTH FROM M."date") = ?
                    AND D."status" = \'0\'',
                [$branchId, $accYear, $admno, $month]
            );

            $attendanceDetails = [];

            foreach ($narrations as $row) {

                $attendanceDetails[] = [
                    'date'      => $row->date,
                    'day'       => (int)date('d', strtotime($row->date)),
                    'status'    => $row->status == '1' ? 'Present' : 'Absent',
                    'narration' => $row->narration
                ];
            }

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Student wise Attendance Report ByMonth',
                'data'    => $report,
                'attendanceDetails' => $attendanceDetails
            ], 200);
        } catch (\Exception $e) {

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    public function setAction(Request $request)
    {
        $data = $request->validate([
            'admission_id' => ['required', 'integer'],
            'feed_id'      => ['required', 'integer'],
            'branch_id'    => ['required', 'integer'],
            'type'         => ['required', Rule::in(['like', 'shared'])],
            'value'        => ['sometimes', 'boolean'], // default true
        ]);

        $value = $data['value'] ?? true;

        try {
            $result = DB::transaction(function () use ($data, $value) {

                $rows = DB::select(
                    'select * from public.fn_set_feed_action_app(?, ?, ?, ?, ?)',
                    [
                        $data['admission_id'],
                        $data['feed_id'],
                        $data['branch_id'],
                        $data['type'],
                        $value
                    ]
                );

                return $rows[0] ?? null;
            });

            return response()->json([
                'success' => true,
                'data'    => $result,
            ], 200);
        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    public function getAllMaterial(Request $request)
    {
        try {

            $branchId   = $request->branchId ?? null;
            $userId     = $request->userId ?? null;
            $subjectId  = $request->subjectId ?? null;
            $standardId = $request->standardId ?? null;
            $divisionId = $request->divisionId ?? null;

            $materials = DB::select(
                'SELECT * FROM public.get_all_materials_app(?, ?, ?, ?, ?)',
                [
                    $branchId,
                    $userId,
                    $subjectId,
                    $standardId,
                    $divisionId
                ]
            );

            $materials = collect($materials)->map(function ($item) {

                if (!empty($item->documentName)) {
                    $item->documentName = url('storage/materials/' . $item->documentName);
                }

                return $item;
            });

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $materials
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
