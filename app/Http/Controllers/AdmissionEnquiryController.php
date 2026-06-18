<?php

namespace App\Http\Controllers;
use App\Models\AdmissionEnquiry;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class AdmissionEnquiryController extends Controller
{

    public function index(Request $request)
    {
        try {

            $branchId = $request->input('branchId');
            $userId   = $request->input('userId');

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

            $result = DB::select(
                'SELECT * FROM public.get_admission_enquiry_list(?, ?)',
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
    public function show($EnquiryId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_admission_enquiry_by_id(?)',
            [$EnquiryId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'admission enquiry not found'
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

            // ✅ Force JSON parse
            $data = json_decode($request->getContent(), true);

            if (!$data) {
                return response()->json([
                    'status' => 400,
                    'error' => true,
                    'message' => 'Invalid JSON'
                ]);
            }

            $enquiryId = (AdmissionEnquiry::max('EnquiryId') ?? 0) + 1;

            $voucherNo = (AdmissionEnquiry::where('AccYear', $data['AccYear'])
                            ->max('VoucherNo') ?? 0) + 1;

            $result = DB::select(
                'SELECT * FROM public.insert_admission_enquiry(
                    ?::bigint, ?::varchar, ?::varchar, ?::date, ?::varchar,
                    ?::varchar, ?::int, ?::varchar, ?::varchar, ?::int,
                    ?::date, ?::date, ?::date, ?::boolean, ?::int,
                    ?::timestamp, ?::varchar, ?::bigint
                )',
                [
                    $enquiryId,
                    $data['AccYear'],
                    $data['RegistrationNo'],
                    $data['Edate'],
                    $data['Name'],
                    $data['FatherName'],
                    $data['PlaceId'],
                    $data['PhoneNo'],
                    $data['MobileNo'],
                    $data['StandardId'],
                    $data['DOB'],
                    $data['Lastdate'],
                    $data['Tentativedate'],
                    $data['JoinedStatus'],
                    $data['branchId'],
                    now(),
                    $data['CreatedUser'],
                    $voucherNo
                ]
            );

            DB::commit();

            return response()->json([
                'status' => 201,
                'error' => false,
                'message' => 'Inserted Successfully',
            ]);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage(),
            ]);
        }
    }


    public function update(Request $request, $EnquiryId)
    {
        DB::beginTransaction();

         try {
         $Enquiry = AdmissionEnquiry::find($EnquiryId);

         if (!$Enquiry) {
            return response()->json([
                'status' => 404,
                'error'  => true,
                'message'=> 'EnquiryId not found',
            ], 404);
        }

        DB::select(
            'SELECT public.update_admission_enquiry(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $EnquiryId,
                $request->AccYear,
                $request->RegistrationNo,
                $request->Edate,
                $request->Name,
                $request->FatherName,
                $request->PlaceId,
                $request->PhoneNo,
                $request->MobileNo,
                $request->StandardId,
                $request->DOB,
                $request->Lastdate,
                $request->Tentativedate,
                $request->JoinedStatus,
                $request->branchId,
                now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'), // ✅ correct now
                $request->ModifiedUser
            ]
        );



        DB::commit();

        return response()->json([
            'status' => 200,
            'error'  => false,
            'message'=> 'admissionEnquiry updated successfully',
        ]);

         } catch (\Throwable $e) {
         DB::rollBack();

         return response()->json([
            'status' => 500,
            'error'  => true,
            'message'=> $e->getMessage(),
          ], 500);
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
		try {
            $EnquiryId = AdmissionEnquiry::find($id);
            
            if (empty($EnquiryId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'EnquiryId not found',
                ], 404);
            }

            DB::select('SELECT delete_admission_enquiry(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'EnquiryId deleted successfully',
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

    public function AdmissionEnquirygenerateRegNo(Request $request)
{
    try {

        $request->validate([
            'AccYear' => 'required'
        ]);

        $result = DB::selectOne(
            'SELECT * FROM public.generate_registration_no(?)',
            [$request->AccYear]
        );

        return response()->json([
            'status' => 200,
            'error' => false,
            'voucher_no' => $result->voucherno,
            'registration_no' => $result->regno
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'status' => 500,
            'error' => true,
            'message' => $e->getMessage()
        ]);
    }
}

    public function admissionEnquiryReport(Request $request)
    {
        try {

            $data = DB::select(
                'SELECT * FROM public.admission_enquiry_report(?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $request->accyear,
                    $request->class,
                    $request->status,
                    $request->place,
                    $request->name,
                    $request->fromDate,
                    $request->toDate,
                    $request->userId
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
