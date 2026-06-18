<?php

namespace App\Http\Controllers;

use App\Models\StudentMedicare;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


use Illuminate\Http\Request;

class StudentMedicareController extends Controller
{


    public function index(Request $request)
    {
        try {

            $data = DB::select(
                'SELECT * FROM public.get_all_student_medicare(?, ?)',
                [
                    $request->branchId,
                    $request->userId
                ]
            );

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $data
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function show($id)
    {
        try {

            $result = DB::select(
                'SELECT * FROM public.get_student_medicare_by_id(?)',
                [$id]
            );

            if (empty($result)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'Record not found'
                ], 404);
            }

            $data = $result[0];

            // ✅ Use Laravel route (fix 403 issue)
            if (!empty($data->Report)) {
                $data->Report = url('file-view/' . $data->Report);
            } else {
                $data->Report = null;
            }

            return response()->json([
                'status' => 200,
                'error' => false,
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



    public function store(Request $request)
    {
        DB::beginTransaction();

        try {

            // ✅ File Upload Handling
            $report = null;

            if ($request->hasFile('Report')) {

                $file = $request->file('Report');

                // Folder: medical_reports/ADM01
                $folder = 'medical_reports/' . strtoupper($request->Admno);

                // Unique file name
                $fileName = time() . '_' . Str::slug(
                    pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)
                ) . '.' . $file->getClientOriginalExtension();

                // Store file
                $file->storeAs($folder, $fileName, 'public');

                // Save path
                $report = $folder . '/' . $fileName;
            }

            // ✅ Insert into DB using function
            $result = DB::select(
                'SELECT public.insert_student_medicare(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    (StudentMedicare::max('MId') ?? 0) + 1,

                    $request->Admno,
                    $request->AccYear,
                    $request->Doctor,
                    $request->Hospital,
                    $request->Prescription,
                    $request->Date,
                    $request->Medicine,
                    $request->ConsultationFee,
                    $request->MedicineAmount,
                    $report, // ✅ file path
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $request->CreatedUser
                ]
            );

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
        DB::beginTransaction();

        try {

            $existing = DB::table('tbl_StudentMedicare')
                ->where('MId', $id)
                ->first();

            if (!$existing) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'Record not found'
                ], 404);
            }

            $oldFilePath = $existing->Report; // ✅ store old file
            $reportPath = $oldFilePath;

            // ✅ Upload new file FIRST
            if ($request->hasFile('Report')) {

                $file = $request->file('Report');

                $folder = 'medical_reports/' . strtoupper($request->Admno ?? $existing->Admno);

                $fileName = time() . '_' . pathinfo(
                    $file->getClientOriginalName(),
                    PATHINFO_FILENAME
                ) . '.' . $file->getClientOriginalExtension();

                $file->storeAs($folder, $fileName, 'public');

                $reportPath = $folder . '/' . $fileName;
            }

            // ✅ Update DB
            DB::select(
                'SELECT public.update_student_medicare(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $id,
                    $request->Admno ?? $existing->Admno,
                    $request->AccYear ?? $existing->AccYear,
                    $request->Doctor ?? $existing->Doctor,
                    $request->Hospital ?? $existing->Hospital,
                    $request->Prescription ?? $existing->Prescription,
                    $request->Date ?? $existing->Date,
                    $request->Medicine ?? $existing->Medicine,
                    $request->ConsultationFee ?? $existing->ConsultationFee,
                    $request->MedicineAmount ?? $existing->MedicineAmount,
                    $reportPath,
                    $request->branchId ?? $existing->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $request->ModifiedUser ?? $existing->ModifiedUser
                ]
            );

            DB::commit();

            // ✅ DELETE OLD FILE AFTER SUCCESS
            if ($request->hasFile('Report') && !empty($oldFilePath)) {
                if (Storage::disk('public')->exists($oldFilePath)) {
                    Storage::disk('public')->delete($oldFilePath);
                }
            }

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Updated Successfully',
            ]);
        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();

        try {

            // ✅ MUST exist before using it anywhere
            $record = DB::table('tbl_StudentMedicare')
                ->where('MId', $id)
                ->first();

            if (!$record) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'Record not found'
                ]);
            }

            // ✅ File delete
            if (!empty($record->Report)) {

                $path = $record->Report;

                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }

                $publicPath = public_path($path);
                if (file_exists($publicPath)) {
                    unlink($publicPath);
                }
            }

            // ✅ DB function call
            $result = DB::select(
                'SELECT * FROM public.delete_student_medicare(?)',
                [$id]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,

                'message' => 'Deleted successfully'
            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ]);
        }
    }
    public function report(Request $request)
    {
        try {

            $data = DB::select(
                'SELECT * FROM public.student_medicare_report(
                    :p_branchid,
                    :p_userid,
                    :p_admno,
                    :p_accyear,
                    :p_hospital,
                    :p_date,
                    :p_medicine
                )',
                [
                    'p_branchid' => $request->branchId,
                    'p_userid'   => $request->userId,
                    'p_admno'    => $request->admno,
                    'p_accyear'  => $request->accYear,
                    'p_hospital' => $request->hospital,
                    'p_date'     => $request->date,
                    'p_medicine' => $request->medicine,
                ]
            );

            return response()->json([
                'status' => true,
                'message' => 'Student Medicare Report fetched successfully',
                'data' => $data
            ], 200);
        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => 'Error fetching report',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}