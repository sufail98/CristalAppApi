<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AppointmentsRegister;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;


class AppointmentsRegisterController extends Controller
{


    public function index(Request $request)
    {
        try {

            $branchId = $request->input('branchId');
            $userId   = $request->input('userId');

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_appointments_register(?, ?)',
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

            // ✅ Get data from PostgreSQL function
            $result = DB::select(
                'SELECT * FROM public.get_appointments_register_by_id(?)',
                [$id]
            );

            // ✅ Check record exists
            if (empty($result)) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message'=> 'Appointment not found'
                ], 404);
            }

            $data = $result[0];

            // ✅ Prepare file path & URL
            $filePath = $data->idProof ?? null;
            $fileUrl  = $filePath ? url($filePath) : null;

            // ✅ Attach both values
            $data->idProof_path = $filePath;   // storage/idproofs/file.png
            $data->idProof_url  = $fileUrl;    // full URL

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

            // ✅ File Upload
            $idproof = null;

            if ($request->hasFile('idProof')) {
                $file = $request->file('idProof');

                $fileName = time() . '_' . preg_replace(
                    '/[^A-Za-z0-9.\-]/',
                    '_',
                    $file->getClientOriginalName()
                );

                $filePath = $file->storeAs('idproofs', $fileName, 'public');

                $idproof = 'storage/' . $filePath;
            }

            // ✅ Generate next ID
            $nextId = (AppointmentsRegister::max('AppointmentsRegisterId') ?? 0) + 1;

            // ✅ Format Date (IMPORTANT)
            $meetingDate = \Carbon\Carbon::parse($request->meeting_date)->format('Y-m-d');

            // ✅ Call PostgreSQL function
            $result = DB::select(
                'SELECT public.insert_appointments_register(?,?,?,?,?,?,?,?,?,?,?,?,?,?) AS message',
                [
                    $nextId,
                    $request->visitor_id,
                    $request->visitorName,
                    $request->Address,
                    $request->Phone,
                    $idproof,
                    $request->staff_id,
                    $meetingDate, // ✅ fixed
                    $request->meeting_time,
                    $request->purpose,
                    $request->status,
                    now(),
                    $request->CreatedUser,
                    $request->branchId
                ]
            );

            DB::commit();

            return response()->json([
                'status'  => 201,
                'error'   => false,
                'message' => $result[0]->message ?? 'Inserted successfully',
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {

            return response()->json([
                'status' => 422,
                'error'  => true,
                'message'=> $e->errors()
            ], 422);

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

            

            // ✅ Find record
            $appointment = AppointmentsRegister::find($id);

            if (!$appointment) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message'=> 'Appointment not found'
                ], 404);
            }

            // ✅ Default: keep old file
            $filePath = $appointment->idProof;

            // ✅ If new file uploaded
            if ($request->hasFile('idProof')) {

                // 🔹 Delete old file (if exists)
                if ($appointment->idProof) {

                    // remove "storage/" from path
                    $oldFile = str_replace('storage/', '', $appointment->idProof);

                    if (Storage::disk('public')->exists($oldFile)) {
                        Storage::disk('public')->delete($oldFile);
                    }
                }

                // 🔹 Upload new file
                $file = $request->file('idProof');

                $fileName = time() . '_' . preg_replace(
                    '/[^A-Za-z0-9.\-]/',
                    '_',
                    $file->getClientOriginalName()
                );

                $newPath = $file->storeAs('idproofs', $fileName, 'public');

                $filePath = 'storage/' . $newPath;
            }

            // ✅ Call PostgreSQL function
            DB::select(
                'SELECT public.update_appointments_register(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $id,
                    $request->visitor_id,
                    $request->visitorName,
                    $request->Address,
                    $request->Phone,
                    $filePath, // ✅ correct file path
                    $request->staff_id,
                    $request->meeting_date,
                    $request->meeting_time,
                    $request->purpose,
                    $request->status,
                    now(),
                    $request->ModifiedUser,
                    $request->branchId


                ]
            );

            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Appointment updated successfully',
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {

            return response()->json([
                'status' => 422,
                'error'  => true,
                'message'=> $e->errors()
            ], 422);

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

            // ✅ Find record
            $appointment = AppointmentsRegister::find($id);

            if (!$appointment) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message'=> 'Appointment not found'
                ], 404);
            }

            // ✅ Delete file (if exists)
            if (!empty($appointment->idProof)) {

                // remove "storage/" prefix
                $filePath = str_replace('storage/', '', $appointment->idProof);

                if (Storage::disk('public')->exists($filePath)) {
                    Storage::disk('public')->delete($filePath);
                }
            }

            // ✅ Delete DB record using function
            $result = DB::selectOne(
                'SELECT public.delete_appointments_register(?) AS message',
                [$id]
            );

            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => $result->message
            ], 200);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function appointmentsRegisterReport(Request $request)
    {
        try {

            $fromDate = $request->from_date ?? null;
            $toDate   = $request->to_date ?? null;
            $userId   = $request->userId ?? null;

            // ✅ Call PostgreSQL function
            $data = DB::select(
                'SELECT * FROM public.appointments_register_report(?, ?, ?)',
                [$fromDate, $toDate,$userId]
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

}
