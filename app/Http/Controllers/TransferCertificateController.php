<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransferCertificate;
use Illuminate\Support\Facades\DB;


class TransferCertificateController extends Controller
{
    public function index(Request $request)
    {
        try {

            $branchId = $request->branchId;
            $userId   = $request->userId;

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_transfer_certificates(?, ?)',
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
    public function show($transferId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_transfer_certificate_by_id(?)',
            [$transferId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'transferId not found'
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
        //dd($request->all());
       DB::beginTransaction();
       try {
            $result = DB::select(
                'SELECT public.insert_transfer_certificate(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                [
                    (TransferCertificate::max('transferId') ?? 0) + 1,

                    $request->tcNo,
                    $request->accYear,
                    $request->admisionNo,
                    $request->recognizedSchool,
                    $request->name,
                    $request->parentrelationship,
                    $request->identification,
                    $request->nationality,
                    $request->religionandCommunity,
                    $request->belongsTo,
                    $request->dateofBirth,
                    $request->dateofBirthInWords,
                    $request->standard,
                    $request->standardInWords,
                    $request->dateOfAdmission,
                    $request->higherStandard,
                    $request->higherStandardWord,
                    $request->feesDue,
                    $request->feeConcession,
                    $request->lastDate,
                    $request->removedDate,
                    $request->dateofApplication,
                    $request->dateofIssue,
                    $request->reason,
                    $request->intendsProceeding,
                    $request->dateofVaccination,
                    $request->schoolDaysDate,
                    $request->schoolDaysAttended,
                    $request->generalConduct,
                    $request->place,
                    $request->date,
                    $request->MotherName,
                    $request->StdonAdm,
                    $request->Higher_Std,
                    $request->Higher_StdInWords,
                    $request->Games,
                    $request->Failed,
                    $request->Sub1,
                    $request->Sub2,
                    $request->Sub3,
                    $request->Sub4,
                    $request->Sub5,
                    $request->Sub6,
                    $request->LastAppearExam,
                    $request->Remark,
                    $request->NCC,
                    $request->IssuedAccYear,
                    $request->DateOfFirstAdmission,
                    $request->StandardFirstAdmission,
                    $request->Address,
                    $request->StdId,
                    $request->DivId,
                    $request->PassOrFail,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),   // CreatedDate
                    $request->CreatedUser   // CreatedUser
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
    public function update(Request $request, $transferId)
    {
        DB::beginTransaction();

        try {
            $transfer = TransferCertificate::find($transferId);

            if (!$transfer) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message'=> 'Transfer Certificate not found',
                ], 404);
            }

            DB::select(
                'SELECT * FROM public.update_transfer_certificate(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                [
                    $transferId,

                    $request->tcNo,
                    $request->accYear,
                    $request->admisionNo,
                    $request->recognizedSchool,
                    $request->name,
                    $request->parentrelationship,
                    $request->identification,
                    $request->nationality,
                    $request->religionandCommunity,
                    $request->belongsTo,
                    $request->dateofBirth,
                    $request->dateofBirthInWords,
                    $request->standard,
                    $request->standardInWords,
                    $request->dateOfAdmission,
                    $request->higherStandard,
                    $request->higherStandardWord,
                    $request->feesDue,
                    $request->feeConcession,
                    $request->lastDate,
                    $request->removedDate,
                    $request->dateofApplication,
                    $request->dateofIssue,
                    $request->reason,
                    $request->intendsProceeding,
                    $request->dateofVaccination,
                    $request->schoolDaysDate,
                    $request->schoolDaysAttended,
                    $request->generalConduct,
                    $request->place,
                    $request->date,
                    $request->MotherName,
                    $request->StdonAdm,
                    $request->Higher_Std,
                    $request->Higher_StdInWords,
                    $request->Games,
                    $request->Failed,
                    $request->Sub1,
                    $request->Sub2,
                    $request->Sub3,
                    $request->Sub4,
                    $request->Sub5,
                    $request->Sub6,
                    $request->LastAppearExam,
                    $request->Remark,
                    $request->NCC,
                    $request->IssuedAccYear,
                    $request->DateOfFirstAdmission,
                    $request->StandardFirstAdmission,
                    $request->Address,
                    $request->StdId,
                    $request->DivId,
                    $request->PassOrFail,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'), // ModifiedDate
                    $request->ModifiedUser
                ]
            );

            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Updated Successfully',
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
    public function destroy($id)
    {
        DB::beginTransaction();
		try {
            $transferId = TransferCertificate::find($id);
            
            if (empty($transferId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'transferId not found',
                ], 404);
            }

            DB::select('SELECT delete_transfer_certificate(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'transfercertificate deleted successfully',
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
