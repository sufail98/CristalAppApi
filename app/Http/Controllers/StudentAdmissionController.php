<?php

namespace App\Http\Controllers;

use App\Models\StudentAdmission;
use App\Models\AccYear;
use App\Models\BusRegister;
use App\Models\CurrentStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StudentAdmissionController extends Controller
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

    public function index(Request $request)
    {
        try {

            $branchId = $request->branchId;
            $userId   = $request->userId;

            // 1️⃣ Get all students
            $students = DB::select(
                'SELECT * FROM public.get_all_student_admissions(?, ?)',
                [$branchId, $userId]
            );

            // 2️⃣ Get current status
            $currentStatuses = DB::select(
                'SELECT * FROM public.get_all_currentstatus(?, ?)',
                [$branchId, $userId]
            );

            // 3️⃣ Get relatives
            $relatives = DB::select(
                'SELECT * FROM public.fn_get_relative_by_branchid(?, ?)',
                [$branchId, $userId]
            );

            // 4️⃣ Map current status
            $csMap = [];
            foreach ($currentStatuses as $cs) {
                $csMap[$cs->Admno . '_' . $cs->AccYear] = $cs;
            }

            // 5️⃣ Map relatives
            $relativeMap = [];
            foreach ($relatives as $relative) {
                $relativeMap[$relative->AdmNo][] = $relative;
            }

            // 6️⃣ Merge all
            $result = [];
            foreach ($students as $student) {

                $key = $student->Admno . '_' . $student->AccYear;

                $result[] = [
                    'student'         => $student,
                    'current_status'  => $csMap[$key] ?? null,
                    'relatives'       => $relativeMap[$student->Admno] ?? []
                ];
            }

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
            ]);
        }
    }
    public function admissionReport(Request $request)
    {
        try {

            $result = DB::select(
                'SELECT * FROM public.get_student_full_data(?,?,?,?,?,?)',
                [
                    $request->branchId,
                    $request->AccYear,
                    $request->StandardId,
                    $request->DivisionId,
                    $request->fromDate,
                    $request->toDate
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

    public function show($AdmissionId)
    {
        try {

            /*
            |--------------------------------------------------------------------------
            | 1️⃣ Student Admission
            |--------------------------------------------------------------------------
            */
            $studentResult = DB::select(
                'SELECT * FROM public.get_student_admission_by_id(?)',
                [$AdmissionId]
            );

            if (empty($studentResult)) {

                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'Student not found'
                ], 404);
            }

            $student = (array) $studentResult[0];

            /*
            |--------------------------------------------------------------------------
            | 2️⃣ Current Status
            |--------------------------------------------------------------------------
            */
            $currentStatusResult = DB::select(
                'SELECT * FROM public.get_currentstatus_by_admissionid(?)',
                [$AdmissionId]
            );

            $currentStatus = empty($currentStatusResult)
                ? null
                : $currentStatusResult[0];

            /*
            |--------------------------------------------------------------------------
            | 3️⃣ Relatives
            |--------------------------------------------------------------------------
            */
            $relativesResult = DB::select(
                'SELECT * FROM public.fn_get_relative_by_admno(?)',
                [$student['Admno']]
            );

            /*
            |--------------------------------------------------------------------------
            | 4️⃣ Bus Register By AdmNo
            |--------------------------------------------------------------------------
            */
            $busRegisterResult = DB::select(
                'SELECT * FROM public.get_busregister_by_admno(?)',
                [$student['Admno']]
            );

            /*
            |--------------------------------------------------------------------------
            | 5️⃣ Final Response
            |--------------------------------------------------------------------------
            */
            $data = [

                'student_admission' => $student,

                'current_status'    => $currentStatus,

                'relatives'         => $relativesResult,

                'bus_register'      => $busRegisterResult

            ];

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $data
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


            // ✅ Validate ONLY AccYear & Admno

            $request->validate([
                'AccYear' => 'required',
                'Admno'   => 'required'
            ]);




            // ✅ Check duplicate (Admno + AccYear)

            $exists = DB::table('tbl_StudentAdmission')
                ->where('Admno', $request->Admno)
                ->where('AccYear', $request->AccYear)
                ->exists();

            if ($exists) {
                return response()->json([
                    'status'  => 400,
                    'error'   => true,
                    'message' => 'Student already exists for this Admno and AccYear'
                ], 400);
            }
            $imagePath = null;
            if ($request->hasFile('Image')) {
                $file = $request->file('Image');
                $fileName = time() . '_' . $file->getClientOriginalName();

                $storedPath = $file->storeAs('student_images', $fileName, 'public');

                $imagePath = asset('storage/' . $storedPath);
            }
            // ✅ Insert StudentAdmission
            DB::select(
                'SELECT public.insert_student_admission(?, ?, ?, ?, ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                [
                    (StudentAdmission::max('AdmissionId') ?? 0) + 1,

                    $request->AccYear,
                    $request->Admno,
                    $request->Scode,
                    $request->SectionId,
                    $request->Name,
                    $request->Gender,
                    $request->AadharNo,
                    $request->Father,
                    $request->Mother,
                    $request->Guardian,
                    $request->Relation,
                    $request->Occupation,
                    $request->HouseName,
                    $request->Street,
                    $request->PlaceId,
                    $request->PostId,
                    $request->DistrictId,
                    $request->StateId,
                    $request->NationalityId,
                    $request->LandPhone,
                    $request->Mobile,
                    $request->Email,
                    $request->PreTcNo,
                    $request->PreTcDate,
                    $request->PretcSchool,
                    $request->DOJ,
                    $request->DOB,
                    $request->BloodGroup,
                    $request->ReligionId,
                    $request->CategoryId,
                    $request->CasteId,
                    $request->StdIdonAdm,
                    $request->DivIdonAdm,
                    $request->MadrassaAdmNo,
                    $request->MadrassaStdid,
                    $request->MadrassaDivId,
                    $request->MediumId,
                    $request->FirstLanId,
                    $request->SecondLanId,
                    $request->MotherTongueId,
                    $request->Deformity,
                    $request->IdentityMark1,
                    $request->IdentityMark2,
                    $request->TcNumber,
                    $request->TcDate,
                    $request->TcStdId,
                    $request->TcDivId,
                    $request->ConsessionTypeId,
                    (bool) ($request->RelativeStatus ?? false),
                    (bool) ($request->BusStatus ?? false),
                    $request->ActiveStatus ?? 'Y',
                    $request->VaccinationDate,
                    $request->MotherMobile,
                    $request->BankName,
                    $request->AccountNo,
                    $request->ArtsSchool,
                    $request->ArtsDistrict,
                    $request->ArtsState,
                    $request->ArtsNational,
                    $request->SportsSchool,
                    $request->SportsDistrict,
                    $request->SportsState,
                    $request->SportsNational,
                    $request->PreviousClass,
                    (bool) ($request->HostelStatus ?? false),
                    $request->DOBInWords,
                    $request->PlaceofBirth,
                    $request->branchId,
                    now(), // ✅ CreatedDate
                    $request->CreatedUser,
                    $request->PassportNo,
                    $request->PassportExpiry,
                    $request->IqamaNo,
                    $request->IqamaExpiry,
                    $request->FatherIqamaNo,
                    $request->MotherIqamaNo,
                    $imagePath,
                    $request->MotherPassportNumber,
                    $request->FatherPassportNumber

                ]
            );

            // ✅ Insert CurrentStatus
            DB::select(
                'SELECT public.insert_currentstatus(?,?,?,?,?,?,?,?,?,?,?,?,?)',
                [
                    (DB::table('tbl_CurrentStatus')->max('CSId') ?? 0) + 1,

                    $request->AccYear,
                    $request->Admno,
                    $request->StdIdonAdm,
                    $request->DivIdonAdm,

                    (bool) ($request->UpdateStatus ?? false),   // ✅ from Postman

                    now(),                                      // ✅ UpdateDate

                    (bool) ($request->AdmissionStatus ?? true),

                    $request->ActiveStatus ?? 'Y',
                    $request->ConsessionTypeId,
                    $request->branchId,

                    now(),                                      // ✅ CreatedDate

                    $request->CreatedUser
                ]
            );
            $relatives = $request->Relatives ?? [];

            if (!empty($relatives) && is_array($relatives)) {
                foreach ($relatives as $relative) {
                    $nextAid = (DB::table('tbl_Relative')->max('Aid') ?? 0) + 1;

                    DB::select(
                        'SELECT * FROM public.fn_insert_relative(?, ?, ?, ?, ?, ?, ?)',
                        [
                            $nextAid,
                            $request->Admno,
                            $relative['RelativeAdmNo'] ?? null,
                            $relative['Relation'] ?? null,
                            $request->branchId,
                            now()->format('Y-m-d H:i:s'),
                            $request->CreatedUser
                        ]
                    );
                }
            }
            if ($request->BusStatus ?? false) {
                DB::select(
                    'SELECT public.insert_busregister(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    [
                        (BusRegister::max('BusRegisterId') ?? 0) + 1,
                        $request->Admno,
                        $request->VehicleId,
                        $request->route,
                        $request->boardingpoint,
                        $request->TransportDOJ,
                        $request->Fare,
                        $request->Remark,
                        (bool) ($request->Status ?? true),
                        $request->AccYear,
                        $request->StdIdonAdm,
                        $request->DivIdonAdm,
                        (bool) ($request->UpdateStatus ?? false),
                        $request->branchId,
                        now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                        $request->CreatedUser
                    ]
                );
            }

            DB::commit();

            return response()->json([
                'status'  => 201,
                'error'   => false,
                'message' => 'Inserted Successfully',
                'image'   => $imagePath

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




    public function update(Request $request, $AdmissionId)
    {
        DB::beginTransaction();

        try {
  $nullIfEmpty = function ($value) {
            return $value === '' ? null : $value;
        };
            // ✅ Validation
            $request->validate([
                'AccYear' => 'required',
                'Admno'   => 'required'
            ]);

            // ✅ Check existence
            $StudentAdmission = StudentAdmission::find($AdmissionId);

            if (!$StudentAdmission) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message' => 'Student admission not found',
                ], 404);
            }
            $oldAdmno   = $StudentAdmission->Admno;
            $oldAccYear = $StudentAdmission->AccYear;
            // ✅ Duplicate check (exclude current)
            $exists = DB::table('tbl_StudentAdmission')
                ->where('Admno', $request->Admno)
                ->where('AccYear', $request->AccYear)
                ->where('AdmissionId', '!=', $AdmissionId)
                ->exists();

            if ($exists) {
                return response()->json([
                    'status'  => 400,
                    'error'   => true,
                    'message' => 'Student already exists for this Admno and AccYear'
                ], 400);
            }
            $imagePath = $StudentAdmission->Image;
            if ($request->hasFile('Image')) {
                $file = $request->file('Image');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $storedPath = $file->storeAs('student_images', $fileName, 'public');
                $imagePath = asset('storage/' . $storedPath);

               if (!empty($StudentAdmission->Image)) {
                $oldImage = str_replace(asset('storage') . '/', '', $StudentAdmission->Image);
                if (Storage::disk('public')->exists($oldImage)) {
                    Storage::disk('public')->delete($oldImage);
                }
            }
            }
            // ✅ Update StudentAdmission
            DB::select(
                'SELECT public.update_student_admission(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                [
                    $AdmissionId,
                    $request->AccYear,
                    $request->Admno,
                    $request->Scode,
                    $request->SectionId,
                    $request->Name,
                    $request->Gender,
                    $request->AadharNo,
                    $request->Father,
                    $request->Mother,
                    $request->Guardian,
                    $request->Relation,
                    $request->Occupation,
                    $request->HouseName,
                    $request->Street,
                    $request->PlaceId,
                    $request->PostId,
                    $request->DistrictId,
                    $request->StateId,
                    $request->NationalityId,
                    $request->LandPhone,
                    $request->Mobile,
                    $request->Email,
                    $request->PreTcNo,
                    $request->PreTcDate,
                    $request->PretcSchool,
                    $request->DOJ,
                    $request->DOB,
                    $request->BloodGroup,
                    $request->ReligionId,
                    $request->CategoryId,
                    $request->CasteId,
                    $request->StdIdonAdm,
                    $request->DivIdonAdm,
                    $request->MadrassaAdmNo,
                    $request->MadrassaStdid,
                    $request->MadrassaDivId,
                    $request->MediumId,
                    $request->FirstLanId,
                    $request->SecondLanId,
                    $request->MotherTongueId,
                    $request->Deformity,
                    $request->IdentityMark1,
                    $request->IdentityMark2,
                    $request->TcNumber,
                    $request->TcDate,
                    $request->TcStdId,
                    $request->TcDivId,
                    $request->ConsessionTypeId,
                    (bool) ($request->RelativeStatus ?? false),
                    (bool) ($request->BusStatus ?? false),
                    $request->ActiveStatus ?? 'Y',
                    $request->VaccinationDate,
                    $request->MotherMobile,
                    $request->BankName,
                    $request->AccountNo,
                    $request->ArtsSchool,
                    $request->ArtsDistrict,
                    $request->ArtsState,
                    $request->ArtsNational,
                    $request->SportsSchool,
                    $request->SportsDistrict,
                    $request->SportsState,
                    $request->SportsNational,
                    $request->PreviousClass,
                    (bool) ($request->HostelStatus ?? false),
                    $request->DOBInWords,
                    $request->PlaceofBirth,
                    $request->branchId,
                    now(), // ✅ ModifiedDate
                    $request->ModifiedUser,
                    $request->PassportNo,
                    $request->PassportExpiry,
                    $request->IqamaNo,
                    $request->IqamaExpiry,
                    $request->FatherIqamaNo,
                    $request->MotherIqamaNo,
                    $imagePath,
                    $request->MotherPassportNumber,
                    $request->FatherPassportNumber


                ]
            );

            // ✅ Update CurrentStatus (LIKE STORE STYLE)
            $student = StudentAdmission::find($AdmissionId);

            // Use the student's current Admno and AccYear to update currentstatus
            DB::select(
                'SELECT public.update_currentstatus(?,?,?,?,?,?,?,?,?,?,?,?,?)',
                [
                    $student->AccYear,             // use DB value to ensure correct row
                    $student->Admno,               // use DB value
                    $request->StdIdonAdm,
                    $request->DivIdonAdm,
                    (bool) ($request->UpdateStatus ?? false),
                    now(),                         // UpdateDate
                    (bool) ($request->AdmissionStatus ?? true),
                    $request->ActiveStatus ?? 'Y',
                    $request->ConsessionTypeId,
                    $request->branchId,
                    now(),                         // ModifiedDate
                    $request->ModifiedUser,
                    null
                ]
            );
            DB::select(
                'SELECT public.fn_delete_relative_by_admno(?)',
                [$oldAdmno]
            );
            $relatives = $request->Relatives ?? [];
            if (!empty($relatives) && is_array($relatives)) {
                foreach ($relatives as $relative) {
                    $nextAid = (DB::table('tbl_Relative')->max('Aid') ?? 0) + 1;

                    DB::select(
                        'SELECT * FROM public.fn_insert_relative(?, ?, ?, ?, ?, ?, ?)',
                        [
                            $nextAid,
                            $request->Admno,
                            $relative['RelativeAdmNo'] ?? null,
                            $relative['Relation'] ?? null,
                            $request->branchId,
                            now()->format('Y-m-d H:i:s'),
                            $request->ModifiedUser
                        ]
                    );
                }
            }
            DB::statement(
                'SELECT public.delete_student_login(?)',
                [$oldAdmno]
            );

            DB::statement(
                'SELECT public.insert_student_login(?, ?, ?, ?, ?, ?)',
                [
                    $request->Admno,
                    $request->Admno,
                    $request->DOB,
                    true,
                    false,
                    null
                ]
            );
            $bus = BusRegister::where('AdmNo', $oldAdmno)
                ->where('AccYear', $oldAccYear)
                ->where('branchId', $request->branchId)
                ->first();

              if ($request->BusStatus ?? false) {

            $vehicleId     = $nullIfEmpty($request->VehicleId);
            $route         = $nullIfEmpty(trim($request->route));
            $boardingpoint = $nullIfEmpty($request->boardingpoint);
            $transportDOJ  = $nullIfEmpty($request->TransportDOJ);
            $fare          = $nullIfEmpty($request->Fare);
            $remark        = $nullIfEmpty($request->Remark);
            $stdId         = $nullIfEmpty($request->StdIdonAdm);
            $divId         = $nullIfEmpty($request->DivIdonAdm);

            if ($bus) {

                DB::select(
                    'SELECT public.update_busregister(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    [
                        $bus->BusRegisterId,
                        $request->Admno,
                        $vehicleId,
                        $route,
                        $boardingpoint,
                        $transportDOJ,
                        $fare,
                        $remark,
                        true,
                        $request->AccYear,
                        $stdId,
                        $divId,
                        true,
                        $request->branchId,
                        now(),
                        $request->ModifiedUser
                    ]
                );

            } else {

                DB::select(
                    'SELECT public.insert_busregister(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    [
                        (BusRegister::max('BusRegisterId') ?? 0) + 1,
                        $request->Admno,
                        $vehicleId,
                        $route,
                        $boardingpoint,
                        $transportDOJ,
                        $fare,
                        $remark,
                        true,
                        $request->AccYear,
                        $stdId,
                        $divId,
                        true,
                        $request->branchId,
                        now(),
                        $request->ModifiedUser
                    ]
                );
            }

        } else {

            if ($bus) {
                $bus->delete();
            }
        }
            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Student admission updated successfully',
            ], 200);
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
        DB::beginTransaction();

        try {
            // 1️⃣ Find the student first
            $student = StudentAdmission::find($id);

            if (!$student) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message' => 'StudentAdmission not found',
                ], 404);
            }
            $busRegister = BusRegister::where('AdmNo', $student->Admno)
                ->where('AccYear', $student->AccYear)
                ->where('branchId', $student->branchId)
                ->first();

            if ($busRegister) {

                DB::select(
                    'SELECT delete_busregister(?)',
                    [$busRegister->BusRegisterId]
                );
            }
            // 2️⃣ Delete the student using your function
            DB::select('SELECT delete_student_admission(?)', [$id]);

            // 3️⃣ Delete corresponding currentstatus row
            DB::select(
                'SELECT delete_currentstatus(?, ?)',
                [
                    $student->AccYear,  // fetch from DB
                    $student->Admno     // fetch from DB
                ]
            );
            DB::select(
                'SELECT public.fn_delete_relative_by_admno(?)',
                [$student->Admno]
            );

            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'StudentAdmission and corresponding CurrentStatus deleted successfully',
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


    public function getNextScode($sectionId)
    {
        $result = DB::select('SELECT * FROM fn_GetNextScode(?)', [$sectionId]);


        return response()->json([
            'success'   => true,
            'sectionId' => $sectionId,
            'nextScode' => $result[0]->next_scode,
            'Admno' => $result[0]->prefix . $result[0]->next_scode

        ]);
    }
    public function getStudentCount(Request $request)
    {
        $accYear    = $request->input('acc_year');
        $stdIdonAdm = $request->input('std_id');
        $divIdonAdm = $request->input('div_id');

        if (!$accYear) {
            return response()->json([
                'success' => false,
                'message' => 'acc_year is required',
            ], 400);
        }

        $result = DB::select(
            'SELECT * FROM fn_getstudentcount(?, ?, ?)',
            [$accYear, $stdIdonAdm, $divIdonAdm]
        );

        return response()->json([
            'success' => true,
            'data'    => [
                'accYear'    => $accYear,
                'stdId'      => $stdIdonAdm,
                'divId'      => $divIdonAdm,
                'total'      => $result[0]->total_count,
                'boys'       => $result[0]->boys_count,
                'girls'      => $result[0]->girls_count,
            ],
        ]);
    }


    public function StudentListFromCurrentStatus(Request $request)
    {
        try {

            $students = DB::select(
                'SELECT * FROM public.get_students(?,?,?,?,?)',
                [
                    $request->AccYear,
                    $request->StandardId,
                    $request->DivisionId,
                    $request->Gender,
                    $request->userId
                ]
            );


            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $students
            ], 200);
        } catch (\Throwable $e) {

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function getAdmissionSummary($accYear)
    {
        try {
            $data = DB::table('tbl_StudentAdmission')
                ->selectRaw('
                COUNT(*) as total_admission,
                COUNT(*) FILTER (WHERE "Gender" = \'Boy\') as total_boys,
                COUNT(*) FILTER (WHERE "Gender" = \'Girl\') as total_girls
            ')
                ->where('AccYear', $accYear)
                ->where('ActiveStatus', 'Tc Not Issued')
                ->first();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Admission summary fetched successfully',
                'data' => $data
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function getCurrentStudentSummary(Request $request)
    {
        try {
            $accYear = $request->input('accYear');
            $date = $request->input('date');
            $data = DB::select(
                'SELECT * FROM public.get_current_student_summary_count(?)',
                [$accYear]
            );

            // ✅ Last 10 certificate records
            $lastTenRecords = DB::select(
                'SELECT * FROM public.get_last_ten_student_certificate_records()'
            );

            // ✅ Permissions
            $permissions = DB::select(
                'SELECT * FROM public.get_student_permission_summary(?, ?)',
                [$accYear, $date]
            );

            $permissions = collect($permissions);

            $lateComing = $permissions->where('permissiontype', 'Late Coming')->values();
            $earlyGoing = $permissions->where('permissiontype', 'Early going')->values();

            // ✅ Class distribution (NEW)
            $classDistribution = DB::select(
                'SELECT * FROM public.get_class_distribution_count(?)',
                [$accYear]
            );

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Data fetched successfully',
                'data' => [
                    'summary' => $data,
                    'Recent_certificate_records' => $lastTenRecords,
                    'Late_coming' => $lateComing,
                    'Early_going' => $earlyGoing,
                    'Class_distribution' => $classDistribution   // 👈 added here
                ]
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function getSectionWiseStudentSummary($accYear)
    {
        try {
            $data = DB::table('tbl_CurrentStatus as cs')
                ->join('tbl_StudentAdmission as sa', function ($join) {
                    $join->on('cs.Admno', '=', 'sa.Admno')
                        ->on('cs.AccYear', '=', 'sa.AccYear');
                })
                ->join('tbl_Section as sec', 'sa.SectionId', '=', 'sec.SectionId')
                ->selectRaw('
                    sec."SectionId",
                    sec."Section",
                    COUNT(DISTINCT cs."Admno") as total_students,
                    COUNT(DISTINCT CASE WHEN sa."Gender" = \'Boy\' THEN cs."Admno" END) as total_boys,
                    COUNT(DISTINCT CASE WHEN sa."Gender" = \'Girl\' THEN cs."Admno" END) as total_girls
                ')
                ->where('cs.AccYear', $accYear)
                ->where('cs.AdmissionStatus', true)
                ->groupBy('sec.SectionId', 'sec.Section')
                ->orderBy('sec.Section', 'asc')
                ->get();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Section-wise student summary fetched successfully',
                'data' => $data
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function getStudentProfile(Request $request)
    {
        try {

            $request->validate([
                'acc_year' => 'required',
                'adm_no'   => 'required'
            ]);

            $accYear  = $request->acc_year;
            $admNo    = $request->adm_no;
            $branchId = $request->branchId;
            $userId   = $request->userId;

            // Student Profile
            $studentData = DB::select(
                'SELECT * FROM public.fn_get_student_profile(?, ?, ?, ?)',
                [$accYear, $admNo, $branchId, $userId]
            );

            if (empty($studentData)) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'No student data found',
                    'data'    => []
                ]);
            }

            // Fee Settings
            $feeSettings = DB::select(
                'SELECT * FROM public.fee_payment_student_fee_settings_grid_fill(?, ?, ?)',
                [$accYear, $admNo, $userId]
            );

            // Pending Fees
            $pendingFees = DB::select(
                'SELECT * FROM public.fee_payment_pending_list_grid_fill(?, ?, ?)',
                [$accYear, $admNo, $userId]
            );

            // Merge Fees
            $fees = array_merge($feeSettings, $pendingFees);

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Student details fetched successfully',
                'data'    => [
                    'student_profile' => $studentData,
                    'fees'            => $fees
                ]
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {

            return response()->json([
                'status'  => 422,
                'error'   => true,
                'message' => 'Validation failed',
                'errors'  => $e->errors()
            ]);
        } catch (\Throwable $e) {

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ]);
        }
    }


    public function getAdmissionDashboard(Request $request)
    {
        try {

            $accYear = $request->accYear ?? null;
            $userId  = $request->userId ?? null;

            $studentData = DB::select(
                'SELECT * FROM public.get_student_summary_count(?::varchar, ?::varchar)',
                [
                    $accYear,
                    $userId
                ]
            );

            $latestAdmissions = DB::select(
                'SELECT * FROM public.get_latest_admissions(?::varchar, ?::varchar)',
                [
                    $accYear,
                    $userId
                ]
            );

            $sectionWiseStudent = DB::select(
                'SELECT * FROM public.get_standard_wise_admission_student_count(?::varchar, ?::varchar)',
                [
                    $accYear,
                    $userId
                ]
            );

            $monthlyAdmissions = DB::select(
                'SELECT * FROM public.get_monthly_admission_count(?::varchar, ?::varchar)',
                [
                    $accYear,
                    $userId
                ]
            );

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Admission Dashboard details fetched successfully',
                'data'    => [
                    'studentData'         => $studentData,
                    'latestAdmissions'   => $latestAdmissions,
                    'sectionWiseStudent' => $sectionWiseStudent,
                    'monthlyAdmissions'  => $monthlyAdmissions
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
    public function ConsessionTypeReport(Request $request)
    {
        try {
            // ✅ Get params from request
            $standardId = $request->input('standardId', 0);
            $divisionId = $request->input('divisionId', 0);
            $accYear = $request->input('accYear');
            $consessionTypeId = $request->input('consessionTypeId', 0);
            $userId = $request->input('userId', 0);

            // ✅ Validation
            if (!$accYear) {
                return response()->json([
                    'status' => 400,
                    'error' => true,
                    'message' => 'accYear is required'
                ]);
            }

            // ✅ Call PostgreSQL function
            $data = DB::select(
                'SELECT * FROM public.consession_type_report(?, ?, ?, ?, ?)',
                [
                    $standardId,
                    $divisionId,
                    $accYear,
                    $consessionTypeId,
                    $userId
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

    public function feePaymentDailyCollectionReport(Request $request)
    {
        try {

            $standardid = $request->standardid ?? 0;
            $divisionid = $request->divisionid ?? 0;
            $accyear    = $request->accyear;
            $feedate    = $request->feedate; // MUST be YYYY-MM-DD
            $criteria   = $request->criteria ?? null;
            $checkamnt  = $request->checkamnt ?? null;
            $ledgerid   = $request->ledgerid ?? 0;
            $userId     = $request->userId ?? 0;

            $data = DB::select(
                'SELECT * FROM public.fee_payment_daily_collection_report(?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $standardid,
                    $divisionid,
                    $accyear,
                    $feedate,   // ⚠️ IMPORTANT
                    $criteria,
                    $checkamnt,
                    $ledgerid,
                    $userId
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

    public function StudentData(Request $request)
    {
        $accyear = $request->accyear;
        $employeeId = $request->employeeId ?? null;
        $userId = $request->userId ?? null;

        $data = DB::selectOne(
            'SELECT public.fn_get_class_structure(?::text, ?::text, ?::text) AS result',
            [$accyear, $employeeId, $userId]
        );

        $decodedData = json_decode($data->result ?? '[]', true);

        $standards = collect($decodedData)
            ->groupBy('StandardId')
            ->map(function ($items) {
                $first = $items->first();

                return [
                    'StandardId' => $first['StandardId'],
                    'Standard'   => $first['Standard'],
                    'Division'   => $items->map(function ($item) {
                        return [
                            'DivisionId' => $item['DivisionId'],
                            'Division'   => $item['Division'],
                        ];
                    })->unique('DivisionId')->values()->toArray()
                ];
            })
            ->values()
            ->toArray();




        $tutor = DB::selectOne(
            'SELECT public.get_class_tutorship(?::text, ?::text) AS result',
            [$accyear, $employeeId]
        );

        $tutor_decodedData = json_decode($tutor->result ?? '[]', true);

        $tutorship = collect($tutor_decodedData)
            ->groupBy('StandardId')
            ->map(function ($items1) {
                $first1 = $items1->first();

                return [
                    'StandardId' => $first1['StandardId'],
                    'Standard'   => $first1['Standard'],
                    'Division'   => $items1->map(function ($item1) {
                        return [
                            'DivisionId' => $item1['DivisionId'],
                            'Division'   => $item1['Division'],
                        ];
                    })->unique('DivisionId')->values()->toArray()
                ];
            })
            ->values()
            ->toArray();

        return response()->json([
            'status' => 200,
            'error' => false,
            'data' => [
                'tutorshipclass' => $tutorship,
                'Standard' => $standards
            ]
        ]);
    }
    public function StoreStudentLogin(Request $request)
    {
        DB::beginTransaction();

        try {

            $request->validate([
                'students' => 'required|array'
            ]);

            foreach ($request->students as $student) {

                DB::statement(
                    'SELECT public.upsert_student_login(?, ?, ?, ?, ?, ?)',
                    [
                        $student['Admno'],
                        $student['Admno'],
                        $student['DOB'],
                        true,
                        false,
                        null
                    ]
                );
            }

            DB::commit();

            return response()->json([
                'status' => 200,
                'error'  => false,
                'message' => 'Bulk Student Login Uploaded Successfully'
            ]);
        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status' => 500,
                'error'  => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function updateAppStatus(Request $request)
    {
        DB::beginTransaction();

        try {

            DB::statement(
                'SELECT public.update_student_login_appstatus(?, ?, ?)',
                [
                    $request->Admno,
                    $request->isAppInstalled,
                    $request->lastLoginDate
                ]
            );

            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'App status updated successfully'
            ]);
        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function getStudentProfileData(Request $request)
    {
        try {

            $request->validate([
                'acc_year' => 'required',
                'adm_no'   => 'required'
            ]);

            $accYear = $request->acc_year;
            $admNo   = $request->adm_no;

            $studentData = DB::select(
                'SELECT * FROM public.fn_get_student_profile(?, ?)',
                [$accYear, $admNo]
            );

            if (empty($studentData)) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'No student data found',
                    'data'    => null
                ]);
            }

            foreach ($studentData as $student) {
                $student->Relatives = !empty($student->Relatives)
                    ? json_decode($student->Relatives, true)
                    : null;
            }

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Student profile fetched successfully',
                'data'    => $studentData
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {

            return response()->json([
                'status'  => 422,
                'error'   => true,
                'message' => 'Validation failed',
                'errors'  => $e->errors()
            ]);
        } catch (\Throwable $e) {

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => 'Something went wrong',
                'error_message' => $e->getMessage()
            ]);
        }
    }

     public function examTypeWiseReport(Request $request)
    {
        try {



            $accYear    = $request->AccYear ?? null;
            $standardId = $request->Standard ?? null;
            $divisionId = $request->Division ?? null;
            $examTermId = $request->ExamTerm ?? null;
            $examTypeId = $request->ExamType ?? null;
            $orderBy    = $request->order_by ?? 'Admno';

            // ✅ 1. Get Students
            $students = DB::select(
                "SELECT * FROM public.fn_exam_type_wise_report_admno_name_show(?, ?, ?, ?)",
                [$accYear, $standardId, $divisionId, $orderBy]
            );

            if (empty($students)) {
                return response()->json([
                    'status' => 404,
                    'message' => 'No students found'
                ]);
            }

            // ✅ 2. Get Subjects
            $subjects = DB::select(
                "SELECT * FROM public.fn_exam_type_wise_report_subject_short_name_show(?, ?, ?, ?, ?)",
                [$accYear, $standardId, $divisionId, $examTermId, $examTypeId]
            );

            $report = [];
            $maxTotal = 0;

            foreach ($subjects as $subject) {
                $maxTotal += $subject->Max;
            }

            // ✅ 3. Loop Students
            foreach ($students as $student) {

                $studentRow = [
                    'admno' => $student->Admno,
                    'name'  => $student->Name,
                    'subjects' => [],
                    'total' => 0,
                    'max_total' => 0,
                    'percentage' => 0,
                    'grade' => null
                ];

                foreach ($subjects as $subject) {

                    $marks = DB::select(
                        "SELECT * FROM public.fn_exam_type_wise_report_admno_mark_grade_show(?, ?, ?, ?, ?, ?, ?)",
                        [
                            $examTermId,
                            $examTypeId,
                            $subject->SubjectId,
                            $standardId,
                            $divisionId,
                            $accYear,
                            $orderBy
                        ]
                    );

                    $studentMark = collect($marks)
                        ->firstWhere('Admno', $student->Admno);

                    $markValue = $studentMark->MARK ?? null;

                    $studentRow['subjects'][] = [
                        'subject_id' => $subject->SubjectId,
                        'short_name' => $subject->ShortName,
                        'mark'       => $markValue,
                        'grade'      => $studentMark->GRADE ?? null,
                        'max'        => $subject->Max
                    ];

                    if ($markValue !== 'AB' && is_numeric($markValue)) {
                        $studentRow['total'] += $markValue;
                    }

                    $studentRow['max_total'] += $subject->Max;
                }

                // ✅ Calculate Percentage
                if ($studentRow['max_total'] > 0) {
                    $studentRow['percentage'] =
                        round(($studentRow['total'] / $studentRow['max_total']) * 100, 2);
                }

                $report[] = $studentRow;
            }

            // ✅ 4. Get Class Charge
            $classCharge = DB::selectOne(
                "SELECT * FROM public.fn_get_class_charge(?, ?, ?)",
                [$accYear, $standardId, $divisionId]
            );

            // ✅ 5. Get Grade Settings
            $gradeSettings = DB::select(
                "SELECT * FROM public.fn_exam_type_wise_report_students_grade_setting_show(?)",
                [1]
            );

            // ✅ Assign Grade Based On Percentage
            foreach ($report as &$student) {

                foreach ($gradeSettings as $grade) {

                    if (
                        $student['percentage'] >= $grade->PercentageMin &&
                        $student['percentage'] <= $grade->PercentageMax
                    ) {
                        $student['grade'] = $grade->GradeSettingName;
                    }
                }
            }

            // ✅ 6. Get Failed Grades
            $failedGrades = DB::select(
                "SELECT * FROM public.fn_exam_type_wise_report_find_failed_students(?)",
                [1]
            );

            $failedNames = collect($failedGrades)->pluck('GradeSettingName')->toArray();

            foreach ($report as &$student) {
                if (in_array($student['grade'], $failedNames)) {
                    $student['failed'] = true;
                } else {
                    $student['failed'] = false;
                }
            }

            return response()->json([
                'status' => 200,
                'class_charge' => $classCharge->employeeName ?? null,
                'max_total' => $maxTotal,
                'data' => $report
            ]);
        } catch (\Throwable $e) {

            return response()->json([
                'status' => 500,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ]);
        }
    }

    public function termWiseReport(Request $request)
    {
        $accYear     = $request->acc_year;
        $standardId  = $request->standard_id;
        $divisionId  = $request->division_id;
        $examTermId  = $request->exam_term_id;
        $orderBy     = $request->order_by;

        $report = [];
        $grandMaxTotal = 0;

        // ✅ 1. Students
        $students = DB::select("
        SELECT *
        FROM public.\"ExamTermWiseReportAdmnoAndNameShow\"(?, ?, ?, ?)
    ", [$accYear, $standardId, $divisionId, $orderBy]);

        if (empty($students)) {
            return response()->json([]);
        }

        // ✅ 2. Exam Types
        $examTypes = DB::select("
        SELECT *
        FROM public.\"ExamTermWiseReportExamTypeShow\"(?, ?, ?, ?)
    ", [$accYear, $standardId, $divisionId, $examTermId]);

        foreach ($students as $student) {

            $studentRow = [
                'admno' => $student->admno,
                'name'  => $student->name,
                'exam_types' => [],
                'grand_total' => 0
            ];

            foreach ($examTypes as $type) {

                $subjects = DB::select("
                SELECT *
                FROM public.\"ExamTermWiseReportSubjectShow\"(?, ?, ?, ?, ?)
            ", [$accYear, $standardId, $divisionId, $examTermId, $type->ExamTypeId]);

                $typeTotal = 0;
                $maxTotal  = 0;
                $subjectData = [];

                foreach ($subjects as $subject) {

                    $marks = DB::select("
                    SELECT *
                    FROM public.\"fn_exam_type_wise_report_admno_mark_grade_show\"(
                        ?, ?, ?, ?, ?, ?, ?
                    )
                ", [
                        $examTermId,
                        $type->ExamTypeId,
                        $subject->SubjectId,
                        $standardId,
                        $divisionId,
                        $accYear,
                        $orderBy
                    ]);

                    // Find current student mark
                    $studentMark = collect($marks)
                        ->where('Admno', $student->admno)
                        ->first();

                    $mark  = $studentMark->Mark  ?? 0;
                    $grade = $studentMark->Grade ?? '';

                    if ($mark !== 'AB') {
                        $typeTotal += (float)$mark;
                    }

                    $maxTotal += (float)$subject->MaxMark;

                    $subjectData[] = [
                        'subject' => $subject->ShortName,
                        'max_mark' => $subject->MaxMark,
                        'mark' => $mark,
                        'grade' => $grade
                    ];
                }

                $grandMaxTotal += $maxTotal;
                $studentRow['grand_total'] += $typeTotal;

                $studentRow['exam_types'][] = [
                    'exam_type' => $type->ExamTypeName,
                    'subjects'  => $subjectData,
                    'type_total' => round($typeTotal, 2),
                    'type_max_total' => $maxTotal
                ];
            }

            $report[] = $studentRow;
        }

        return response()->json([
            'data' => $report
        ]);
    }
}