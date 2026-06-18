<?php

namespace App\Http\Controllers;

use App\Events\DiaryCreated;
use App\Models\ClassDiary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;



class ClassDiaryController extends Controller
{
    public function index(Request $request)
    {
        try {

            $branchId = $request->input('branchId');
            $accyear  = $request->input('accyear');
            $fromDate = $request->input('fromDate');
            $toDate   = $request->input('toDate');
            $userId   = $request->input('userId');

            // Handle null / type conversion
            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $accyear  = ($accyear === 'null' || $accyear === null) ? null : $accyear;
            $fromDate = ($fromDate === 'null' || $fromDate === null) ? null : $fromDate;
            $toDate   = ($toDate === 'null' || $toDate === null) ? null : $toDate;
            $userId   = ($userId === 'null' || $userId === null) ? null : $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_classdiary(?, ?, ?, ?, ?)',
                [$branchId, $accyear, $fromDate, $toDate, $userId]
            );

            if (empty($result)) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'No diaries found'
                ], 404);
            }

            $data = array_map(function ($item) {

                $row = (array) $item;

                if (!empty($row['files'])) {
                    $files = is_array($row['files'])
                        ? $row['files']
                        : json_decode($row['files'], true);

                    if (is_array($files)) {
                        $row['files'] = array_map(function ($file) {
                            return asset('storage/' . $file);
                        }, $files);
                    }
                }

                return $row;
            }, $result);

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $data
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }




    public function show($diaryId)
    {
        try {

            $result = DB::select(
                'SELECT * FROM public.get_classdiary_by_id(?)',
                [(int) $diaryId]
            );

            if (empty($result)) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'Diary not found'
                ], 404);
            }

            $data = (array) $result[0];

            // ✅ Convert file paths to full URLs
            if (!empty($data['files'])) {

                $files = json_decode($data['files'], true);

                if (is_array($files)) {
                    $data['files'] = array_map(function ($file) {
                        return asset('storage/' . $file);
                    }, $files);
                }
            }

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $data
            ], 200);
        } catch (\Throwable $e) {

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    //
    public function store(Request $request)
{
    DB::beginTransaction();

    try {

        $diaryId = (ClassDiary::max('diaryId') ?? 0) + 1;

        /*
        |--------------------------------------------------------------------------
        | ✅ HANDLE FILE UPLOAD (SINGLE + MULTIPLE SAFE)
        |--------------------------------------------------------------------------
        */

        $uploadedFiles = [];

        if ($request->hasFile('files')) {

            $files = $request->file('files');

            if (!is_array($files)) {
                $files = [$files];
            }

            foreach ($files as $file) {

                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

                $filePath = $file->storeAs('classdiary', $fileName, 'public');

                $uploadedFiles[] = $filePath;
            }
        }

        $filesJson = !empty($uploadedFiles)
            ? json_encode($uploadedFiles)
            : null;

        $videoUrl = $request->videoUrl
            ? json_encode($request->videoUrl)
            : null;

        DB::statement(
            'SELECT public.insert_classdiary(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $diaryId,
                $request->AccYear,
                $request->StandardId ?: null,
                $request->DivisionId ?: null,
                $request->SubjectId ?: null,
                $request->EmployeeId === 'null' ? null : $request->EmployeeId,
                $request->diaryType,
                $request->diaryTitle,
                $request->Description,
                $request->diaryDate ?: null,
                $request->dueDate ?: null,
                filter_var($request->isActive, FILTER_VALIDATE_BOOLEAN),
                filter_var($request->isFavourite, FILTER_VALIDATE_BOOLEAN),
                $request->branchId,
                now(),
                $request->CreatedUser,
                $filesJson,
                $videoUrl
            ]
        );

        DB::commit();
 //   broadcast(new DiaryCreated(
            //         $diary->id,
            //         $diary->title,
            //         $diary->standard_id,
            //         $diary->division_id
            //     ));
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



    public function update(Request $request, $diaryId)
    {
        DB::beginTransaction();

        try {
            // Fetch existing record
            $existing = DB::select(
                'SELECT * FROM public.get_classdiary_by_id(?)',
                [(int) $diaryId]
            );

            if (empty($existing)) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message' => 'Diary not found'
                ], 404);
            }

            $existing = (array) $existing[0];

            // ✅ Delete old files if they exist
            if (!empty($existing['files'])) {
                $oldFiles = json_decode($existing['files'], true);
                if (is_array($oldFiles)) {
                    foreach ($oldFiles as $file) {
                        $path = storage_path('app/public/' . $file);
                        if (file_exists($path)) {
                            unlink($path);
                        }
                    }
                }
            }

            // ✅ Handle new file uploads
            $uploadedFiles = [];
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $filePath = $file->storeAs('classdiary', $fileName, 'public');
                    $uploadedFiles[] = $filePath;
                }
            }

            $filesJson = !empty($uploadedFiles) ? json_encode($uploadedFiles) : null;

            // ✅ Call PostgreSQL update function
            DB::select(
                'SELECT public.update_classdiary(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $diaryId,
                    $request->AccYear,
                    $request->StandardId,
                    $request->DivisionId,
                    $request->SubjectId,
                    $request->EmployeeId,
                    $request->diaryType,
                    $request->diaryTitle,
                    $request->Description,
                    $request->diaryDate,
                    $request->dueDate,
                    $request->isActive,
                    $request->isFavourite,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $request->ModifiedUser,
                    $filesJson,
                    $request->videoUrl
                ]
            );

            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Updated Successfully',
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


    public function destroy($diaryId)
    {
        DB::beginTransaction();

        try {
            // Get existing diary
            $existing = DB::select(
                'SELECT * FROM public.get_classdiary_by_id(?)',
                [(int) $diaryId]
            );

            if (empty($existing)) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message' => 'Diary not found'
                ], 404);
            }

            $existing = (array) $existing[0];

            // Delete files from storage
            if (!empty($existing['files'])) {
                $files = json_decode($existing['files'], true);
                if (is_array($files)) {
                    foreach ($files as $file) {
                        $path = storage_path('app/public/' . $file);
                        if (file_exists($path)) {
                            unlink($path);
                        }
                    }
                }
            }

            // Call PostgreSQL delete function
            DB::select(
                'SELECT public.delete_classdiary(?)',
                [$diaryId]
            );

            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Diary deleted successfully'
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

    public function getAdmissionClassDiary(Request $request)
    {
        try {

            $admno   = $request->AdmNo;
            $accyear = $request->AccYear;
            $userId = $request->userId;

            $data = DB::select(
                'SELECT * FROM public.get_admission_classdiary(?, ?, ?)',
                [$admno, $accyear, $userId]

            );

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

    public function getAdmissionClassDiaryBystdanddiv(Request $request)
    {
        try {

            $accyear      = $request->AccYear;
            $stdIdOnAdm   = $request->StdIdOnAdm;
            $divIdOnAdm   = $request->DivIdOnAdm;
            $userId   = $request->userId;


            $result = DB::select(
                'SELECT * FROM public.get_classdiary_by_std_div(?, ?, ?, ?)',
                [$accyear, $stdIdOnAdm, $divIdOnAdm, $userId]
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
}