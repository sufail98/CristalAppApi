<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeDocuments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;


class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        try {

            $branchId = $request->branchId;
            $userId   = $request->userId;

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

            $result = DB::select(
                'SELECT * FROM public.get_employees(?, ?)',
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
    public function show($employeeId)
    {
        try {

            $result = DB::select(
                'SELECT * FROM public.get_employee_by_id(?)',
                [$employeeId]
            );

            if (empty($result)) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'employee not found'
                ], 404);
            }

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $result[0]
            ], 200);
        } catch (\Throwable $e) {

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $qualifications = json_encode($request->qualifications ?? []);

            // Cast active to proper boolean
            $active = filter_var($request->active, FILTER_VALIDATE_BOOLEAN);
            $newEmployeeId = (Employee::max('employeeId') ?? 0) + 1;

            // Handle image upload
            $empPhoto = null;
            if ($request->hasFile('empPhoto')) {
                $file = $request->file('empPhoto');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/employee_photos'), $filename);
                $empPhoto = url('uploads/employee_photos/' . $filename); // full URL path
            }

            $result = DB::select(
                'SELECT public.insert_employee(?::bigint, ?, ?, ?::date, ?, ?, ?, ?, ?, ?, ?, ?::date, ?, ?::boolean, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?::integer, ?::timestamp, ?, ?, ?, ?, ?, ?, ?)',
                [
                    (Employee::max('employeeId') ?? 0) + 1,
                    $request->employeeName,
                    $request->designationId,
                    $request->dob,                                                      // required date
                    $request->maritalStatus,
                    $request->gender,
                    $request->qualification,
                    $request->address,
                    $request->phoneNo,
                    $request->mobileNo,
                    $request->email,
                    $request->joiningDate,                                              // required date
                    $request->terminationDate ? $request->terminationDate : null,       // nullable date
                    $active,
                    $request->narration,
                    $request->bloodGroup,
                    $request->employeeCode,
                    $request->voucherNo,
                    $request->suffixPrefixId,
                    $request->EmployeeCategoryId,
                    $request->Guardian,
                    $request->Relation,
                    $request->Remark,
                    $request->BankName,
                    $request->BranchName,
                    $request->AccountNo,
                    $request->IFSCCode,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $request->CreatedUser,
                    $request->Iqamanumber,
                    $request->Iqamavalidity ? $request->Iqamavalidity : null,          // nullable date
                    $request->Passportno,
                    $request->Passportvalidity ? $request->Passportvalidity : null,    // nullable date
                    $qualifications,
                    $empPhoto,                                                          // full URL
                ]
            );

            // Check what the function returned
            $returnValue = $result[0]->insert_employee ?? null;

            if ($returnValue !== 'SUCCESS') {
                throw new \Exception('Function error: ' . $returnValue);
            }
            if ($request->hasFile('document')) {
                $uploadedFiles = $request->file('document', []);

                foreach ($uploadedFiles as $index => $file) {
                    if (!$file instanceof \Illuminate\Http\UploadedFile || !$file->isValid()) {
                        continue;
                    }

                    $originalFileName = $file->getClientOriginalName();
                    $filename = time() . '_' . $originalFileName;

                    $filePath = $file->storeAs('documents', $filename, 'public');

                    $docName = is_array($request->document_name)
                        ? ($request->document_name[$index] ?? $originalFileName)
                        : ($request->document_name ?? $originalFileName);

                    $branchId = is_array($request->document_branchId)
                        ? ($request->document_branchId[$index] ?? $request->branchId ?? null)
                        : ($request->document_branchId ?? $request->branchId ?? null);

                    EmployeeDocuments::create([
                        'employeeId'      => $newEmployeeId,
                        'document_name' => $docName,
                        'file'          => $filePath,
                        'branchId'      => $branchId,
                        'createdUser'   => $request->CreatedUser ?? null,
                        'createdDate'   => now('Asia/Kolkata'),
                    ]);
                }
            } elseif ($request->has('document') && is_array($request->document)) {
                foreach ($request->document as $index => $docData) {
                    $filePath = !empty($docData['fileName'])
                        ? 'documents/' . $docData['fileName']
                        : null;

                    EmployeeDocuments::create([
                        'employeeId'      => $newEmployeeId,
                        'document_name' => $docData['document_name'] ?? 'Document ' . ($index + 1),
                        'file'          => $filePath,
                        'branchId'      => $docData['branchId'] ?? $request->branchId ?? null,
                        'createdUser'   => $request->CreatedUser ?? null,
                        'createdDate'   => now('Asia/Kolkata'),
                    ]);
                }
            }
            DB::commit();

            return response()->json([
                'status'  => 201,
                'error'   => false,
                'message' => 'Inserted Successfully',
                'photo'   => $empPhoto,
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
            $qualifications = json_encode($request->qualifications ?? []);
            $active = filter_var($request->active, FILTER_VALIDATE_BOOLEAN);

            // Handle image upload
            $empPhoto = $request->empPhoto ?? null;
            if ($request->hasFile('empPhoto')) {
                $file = $request->file('empPhoto');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/employee_photos'), $filename);
                $empPhoto = url('uploads/employee_photos/' . $filename);
            }

            $result = DB::select(
                'SELECT public.update_employee(?::bigint, ?, ?, ?::date, ?, ?, ?, ?, ?, ?, ?, ?::date, ?, ?::boolean, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?::integer, ?::timestamp, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $id,
                    $request->employeeName,
                    $request->designationId,
                    $request->dob,
                    $request->maritalStatus,
                    $request->gender,
                    $request->qualification,
                    $request->address,
                    $request->phoneNo,
                    $request->mobileNo,
                    $request->email,
                    $request->joiningDate,
                    $request->terminationDate ? $request->terminationDate : null,
                    $active,
                    $request->narration,
                    $request->bloodGroup,
                    $request->employeeCode,
                    $request->voucherNo,
                    $request->suffixPrefixId,
                    $request->EmployeeCategoryId,
                    $request->Guardian,
                    $request->Relation,
                    $request->Remark,
                    $request->BankName,
                    $request->BranchName,
                    $request->AccountNo,
                    $request->IFSCCode,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $request->ModifiedUser,
                    $request->Iqamanumber,
                    $request->Iqamavalidity ? $request->Iqamavalidity : null,
                    $request->Passportno,
                    $request->Passportvalidity ? $request->Passportvalidity : null,
                    $qualifications,
                    $empPhoto,
                ]
            );

            $returnValue = $result[0]->update_employee ?? null;

            // if ($returnValue !== 'SUCCESS') {
            //     throw new \Exception('Function error: ' . $returnValue);
            // }


            // Get all documents of this employee
            $oldDocuments = EmployeeDocuments::where('employeeId', $id)->get();

            // Delete files from storage
            foreach ($oldDocuments as $doc) {
                if ($doc->file && Storage::disk('public')->exists($doc->file)) {
                    Storage::disk('public')->delete($doc->file);
                }
            }

            // Delete from database
            EmployeeDocuments::where('employeeId', $id)->delete();

            if ($request->hasFile('document')) {

                foreach ($request->file('document') as $index => $file) {

                    if (!$file->isValid()) continue;

                    $filename = time() . '_' . $file->getClientOriginalName();
                    $filePath = $file->storeAs('documents', $filename, 'public');

                    $docName = $request->document_name[$index]
                        ?? $file->getClientOriginalName();

                    $branchId = $request->document_branchId[$index]
                        ?? $request->branchId
                        ?? null;

                    EmployeeDocuments::create([
                        'employeeId'   => $id,
                        'document_name' => $docName,
                        'file'         => $filePath,
                        'branchId'     => $branchId,
                        'createdUser'  => $request->ModifiedUser ?? null,
                        'createdDate'  => now('Asia/Kolkata'),
                    ]);
                }
            }
            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Updated Successfully',
                'photo'   => $empPhoto,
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
            $employeeId = Employee::find($id);

            if (empty($employeeId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'employee not found',
                ], 404);
            }
            $documents = EmployeeDocuments::where('employeeId', $id)->get();

            foreach ($documents as $doc) {
                if ($doc->file && Storage::disk('public')->exists($doc->file)) {
                    Storage::disk('public')->delete($doc->file);
                }
            }

            EmployeeDocuments::where('employeeId', $id)->delete();
            DB::select('SELECT delete_employee(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'employee deleted successfully',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
