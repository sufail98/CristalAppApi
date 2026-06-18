<?php

namespace App\Http\Controllers;

use App\Models\FeePaymentMaster;
use App\Models\FeePaymentDetails;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class FeePaymentMasterController extends Controller
{
    public function index(Request $request)
    {
        try {

            $branchId = $request->input('branchId');
            $userId   = $request->input('userId');

            $branchId = ($branchId === 'null' || $branchId === null)
                ? null
                : (int) $branchId;

            $userId = ($userId === 'null' || $userId === null)
                ? null
                : (int) $userId;

            $data = DB::select(
                'SELECT * FROM public.get_all_feepaymentmaster(?, ?)',
                [$branchId, $userId]
            );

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
    public function show($id)
    {
        try {

            // ✅ Get Master
            $master = DB::select(
                "SELECT * FROM public.get_feepaymentmaster_by_id(?::numeric)",
                [$id]
            );
            if (!$master || count($master) === 0) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'Fee payment master not found'
                ]);
            }
            $masterData = $master[0];

            // ✅ Get Details
            $details = DB::select(
                "SELECT * FROM public.get_feepaymentdetails_by_masterId(?::numeric)",
                [$id]
            );
            $studentData = DB::select(
                "SELECT * FROM public.fn_get_student_profile(?, ?)",
                [$masterData->AccYear, $masterData->Admno]
            );
            // dd($studentData);
            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => [
                    'master' => $master ? $master[0] : null,
                    'details' => $details,
                    'studentData' => $studentData
                ]
            ]);
        } catch (\Exception $e) {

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

            // ✅ Master ID
            $masterId = DB::table('tbl_FeePaymentMaster')
                ->max('FeePaymentMasterId') + 1;

            $branchId = (int) $request->input('branchId', 1);
            $voucherType = $request->input('voucherType');
            $yearId = (int) $request->input('yearId', 1);

            $codeData = voucherNoGeneration($voucherType, $branchId, $yearId);

            // ✅ Insert Master (24 params)
            DB::select(
                "SELECT public.insert_tbl_feepaymentmaster(
                    ?::numeric, ?::varchar, ?::varchar, ?::varchar, ?::date,
                    ?::varchar, ?::varchar, ?::varchar, ?::numeric, ?::numeric,
                    ?::numeric, ?::numeric, ?::numeric, ?::numeric, ?::boolean,
                    ?::varchar, ?::varchar, ?::boolean, ?::varchar, ?::varchar,
                    ?::date, ?::integer, ?::timestamp, ?::varchar
                )",
                [
                    $codeData['table_pk'],
                    $codeData['voucherNo'],
                    $codeData['voucherCode'],
                    $codeData['suffixPrefixId'],
                    $request->Date,
                    (string)$request->Admno,
                    (string)$request->AccYear,
                    (string)$request->LedgerId,
                    $request->TotalAmount,
                    $request->PaidAmount,
                    $request->Balance,
                    $request->Discount,
                    $request->totalTax,
                    $request->totalFloodCess,
                    $request->status,
                    $request->Narration,
                    $request->FinancialYearId,
                    $request->Canceled,
                    $request->postedStatus,
                    $request->PostedBy,
                    $request->PostedDate,
                    $request->branchId,
                    now(),
                    (string)$request->CreatedUser
                ]
            );
            if ($request->PaidAmount > 0) {
                $result = DB::select('SELECT * FROM insert_ledger_posting(?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                    $request->Date,           // date
                    'Fee Collection',         // voucherType
                    $codeData['voucherNo'],  // voucherNo
                    $request->LedgerId,        // ledgerId
                    $request->PaidAmount,                              // debit
                    0,                  // credit
                    $codeData['voucherCode'],         // InvoiceNo
                    $request->Narration,         // Narration
                    null,      // costCentreId
                    'Fee Receipt',                   // PostingType
                    null,      // exchangeRate
                    null,      // exchangeDate
                    $request->branchId,          // branchId
                    $request->CreatedUser   // CreatedUser
                ]);
            }

            // ✅ Insert Details (23 params)
            foreach ($request->details as $detail) {

                $detailsId = DB::table('tbl_FeePaymentDetails')
                    ->max('FeePaymentDetailsId') + 1;

                DB::select(
                    "SELECT public.insert_tbl_feepaymentdetails(
                            ?::numeric, ?::numeric, ?::varchar, ?::numeric, ?::varchar,
                            ?::numeric, ?::numeric, ?::boolean, ?::varchar, ?::date,
                            ?::numeric, ?::date, ?::varchar, ?::varchar, ?::numeric,
                            ?::varchar, ?::varchar, ?::numeric, ?::numeric,
                            ?::timestamp, ?::varchar, ?::timestamp, ?::varchar
                        )",
                    [
                        $detailsId,
                        $codeData['table_pk'],
                        (string)$request->AccYear,
                        $detail['FeeMonthId'],
                        (string)$detail['LedgerId'],
                        $detail['DueAmount'],
                        $detail['PaidAmount'],
                        $detail['PaidStatus'],
                        $detail['ChequeNo'] ?? null,
                        $detail['ChequeDate'] ?? null,
                        $detail['UserId'] ?? null,   // ✅ FIXED HERE
                        $detail['ExtraDate'] ?? null,
                        $detail['Extra1'] ?? null,
                        $detail['Extra2'] ?? null,
                        $detail['FeeAmount'] ?? null,
                        $detail['taxId'] ?? null,
                        $detail['taxType'] ?? null,
                        $detail['taxAmount'] ?? null,
                        $detail['FloodCess'] ?? null,
                        now(),
                        (string)$request->CreatedUser,
                        now(),
                        (string)$request->CreatedUser
                    ]
                );


                $result = DB::select('SELECT * FROM insert_ledger_posting(?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                    $request->Date,           // date
                    'Fee Collection',         // voucherType
                    $codeData['voucherNo'],  // voucherNo
                    $detail['LedgerId'],        // ledgerId
                    0,                              // debit
                    $detail['PaidAmount'],                  // credit
                    $codeData['voucherCode'],         // InvoiceNo
                    $request->Narration,         // Narration
                    null,      // costCentreId
                    'Fee Receipt',                   // PostingType
                    null,      // exchangeRate
                    null,      // exchangeDate
                    $request->branchId,          // branchId
                    $request->CreatedUser   // CreatedUser
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Saved Successfully'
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


    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $fee = FeePaymentMaster::find($id);

            // =========================================
            // ✅ 1. UPDATE MASTER
            // =========================================
            DB::select(
                "SELECT public.update_tbl_feepaymentmaster(
                    ?::numeric, ?::date,
                    ?::varchar, ?::varchar, ?::varchar, ?::numeric, ?::numeric,
                    ?::numeric, ?::numeric, ?::numeric, ?::numeric, ?::boolean,
                    ?::varchar, ?::varchar, ?::boolean, ?::varchar, ?::varchar,
                    ?::date, ?::integer, ?::timestamp, ?::varchar
                )",
                [
                    $id,
                    $request->Date,
                    (string)$request->Admno,
                    (string)$request->AccYear,
                    (string)$request->LedgerId,
                    $request->TotalAmount,
                    $request->PaidAmount,
                    $request->Balance,
                    $request->Discount,
                    $request->totalTax,
                    $request->totalFloodCess,
                    $request->status,
                    $request->Narration,
                    $request->FinancialYearId,
                    $request->Canceled,
                    $request->postedStatus,
                    $request->PostedBy,
                    $request->PostedDate,
                    $request->branchId,
                    now(), // ✅ ModifiedDate
                    (string)$request->ModifiedUser
                ]
            );
            if ($request->PaidAmount > 0) {
                $result = DB::select('SELECT * FROM insert_ledger_posting(?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                    $request->Date,           // date
                    'Fee Collection',         // voucherType
                    $fee->voucherNo,  // voucherNo
                    $request->LedgerId,        // ledgerId
                    $request->PaidAmount,                              // debit
                    0,                  // credit
                    $fee->InvoiceNo,         // InvoiceNo
                    $request->Narration,         // Narration
                    null,      // costCentreId
                    'Fee Receipt',                   // PostingType
                    null,      // exchangeRate
                    null,      // exchangeDate
                    $request->branchId,          // branchId
                    $request->ModifiedUser   // CreatedUser
                ]);
            }


            // =========================================
            // ✅ 2. DELETE OLD DETAILS
            // =========================================
            DB::select(
                "SELECT public.delete_feepaymentdetails_by_masterid(?::numeric)",
                [$id]
            );

            // =========================================
            // ✅ 3. INSERT NEW DETAILS
            // =========================================
            foreach ($request->details as $detail) {

                $detailsId = DB::table('tbl_FeePaymentDetails')
                    ->max('FeePaymentDetailsId') + 1;

                DB::select(
                    "SELECT public.insert_tbl_feepaymentdetails(
                        ?::numeric, ?::numeric, ?::varchar, ?::numeric, ?::varchar,
                        ?::numeric, ?::numeric, ?::boolean, ?::varchar, ?::date,
                        ?::numeric, ?::date, ?::varchar, ?::varchar, ?::numeric,
                        ?::varchar, ?::varchar, ?::numeric, ?::numeric,
                        ?::timestamp, ?::varchar, ?::timestamp, ?::varchar
                    )",
                    [
                        $detailsId,
                        $id,
                        (string)$request->AccYear,
                        $detail['FeeMonthId'],
                        (string)$detail['LedgerId'],
                        $detail['DueAmount'],
                        $detail['PaidAmount'],
                        $detail['PaidStatus'],
                        $detail['ChequeNo'] ?? null,
                        $detail['ChequeDate'] ?? null,
                        $detail['UserId'] ?? null,   // ✅ FIXED (from details)
                        $detail['ExtraDate'] ?? null,
                        $detail['Extra1'] ?? null,
                        $detail['Extra2'] ?? null,
                        $detail['FeeAmount'] ?? null,
                        $detail['taxId'] ?? null,
                        $detail['taxType'] ?? null,
                        $detail['taxAmount'] ?? null,
                        $detail['FloodCess'] ?? null,
                        now(), // CreatedDate
                        (string)$request->ModifiedUser,
                        now(), // ModifiedDate
                        (string)$request->ModifiedUser
                    ]
                );

                $result = DB::select('SELECT * FROM insert_ledger_posting(?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                    $request->Date,           // date
                    'Fee Collection',         // voucherType
                    $fee->voucherNo,  // voucherNo
                    $detail['LedgerId'],        // ledgerId
                    0,                              // debit
                    $detail['PaidAmount'],                  // credit
                    $fee->InvoiceNo,         // InvoiceNo
                    $request->Narration,         // Narration
                    null,      // costCentreId
                    'Fee Receipt',                   // PostingType
                    null,      // exchangeRate
                    null,      // exchangeDate
                    $request->branchId,          // branchId
                    $request->ModifiedUser   // CreatedUser
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Fee Payment Updated Successfully'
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
    public function destroy($id)
    {
        DB::beginTransaction();

        try {

            // ✅ Step 1: Delete Details first
            DB::select(
                "SELECT public.delete_feepaymentdetails_by_masterid(?::numeric)",
                [$id]
            );

            // ✅ Step 2: Delete Master
            DB::select(
                "SELECT public.delete_feepaymentmaster_byid(?::numeric)",
                [$id]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Fee Payment Deleted Successfully'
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
    // public function feePaymentCancelstore(Request $request)
    // {


    //     try {
    //         $result = DB::select(
    //             'SELECT public.fn_insert_fee_payment_cancel(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?) AS id',
    //             [
    //                 $request->FeePaymentDetailsId,
    //                 $request->AccYear,
    //                 $request->AdmNo,
    //                 $request->StandardId,
    //                 $request->DivisionId,
    //                 $request->FeeMonthId,
    //                 $request->LedgerId,
    //                 $request->FeeCancelDate,
    //                 $request->Amount,
    //                 $request->Status,
    //                 $request->branchId,
    //                 $request->CreatedUser
    //             ]
    //         );


    //         return response()->json([
    //             'status' => true,
    //             'message' => 'Fee payment cancel created successfully'
    //         ], 201);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Failed to create fee payment cancel',
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }
    public function feePaymentCancelstore(Request $request)
    {
        DB::beginTransaction();

        try {

            $userId = $request->userId;

            foreach ($request->data as $item) {

                DB::select(
                    'SELECT public.fn_insert_fee_payment_cancel(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?) AS id',
                    [
                        $item['FeePaymentDetailsId'],
                        $item['AccYear'],
                        $item['AdmNo'],
                        $item['StandardId'],
                        $item['DivisionId'],
                        $item['FeeMonthId'],
                        $item['LedgerId'],
                        $item['FeeCancelDate'],
                        $item['Amount'],
                        $item['Status'],
                        $item['branchId'],
                        $item['CreatedUser'],
                        $userId   // ✅ ADDED
                    ]
                );
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Multiple fee payment cancel created successfully'
            ], 201);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Failed to insert multiple records',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function feePaymentCancelindex(Request $request)
    {
        try {
            $branchId = $request->branchId;
            $userId   = $request->userId;

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

            $data = DB::select(
                'SELECT * FROM public.fn_get_fee_payment_cancel_by_branchid(?, ?)',
                [$branchId, $userId]
            );

            return response()->json([
                'status' => true,
                'message' => 'Fee payment cancel list fetched successfully',
                'data' => $data
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch fee payment cancel list',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function feePaymentCanceldestroy(Request $request)
    {
        try {

            $id = $request->FeeCancelId;

            if ($id === null || $id === 'null') {
                return response()->json([
                    'status' => false,
                    'message' => 'FeeCancelId is required'
                ], 422);
            }

            $id = (int) $id;

            $result = DB::select(
                'SELECT public.fn_delete_fee_payment_cancel(?) AS deleted',
                [$id]
            );

            $deleted = $result[0]->deleted ?? false;

            if (!$deleted) {
                return response()->json([
                    'status' => false,
                    'message' => 'Fee payment cancel not found'
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Fee payment cancel deleted successfully'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to delete fee payment cancel',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function feeCollectionGrid(Request $request)
    {

        try {
            $result = DB::select(
                'SELECT * FROM public."feepaymentdatefeecollectiongridfill"(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $request->input('AccYear'),
                    $request->input('FromDate'),
                    $request->input('ToDate'),
                    $request->input('Condensed', ''),
                    $request->input('Detailed', ''),
                    $request->input('VeryDetailed', ''),
                    $request->input('userId'),
                    $request->input('CashBank'),
                    $request->input('AdmNo', ''),
                    $request->input('Standard', 0),
                    $request->input('Division', 0),
                    $request->input('Name', ''),
                    $request->input('ReceiptNo', '')
                ]
            );

            return response()->json([
                'status' => true,
                'message' => 'Fee collection grid fetched successfully',
                'count' => count($result),
                'data' => $result
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function feePendingPaidList(Request $request)
    {

        try {
            $accYear    = $request->input('AccYear');
            $standardId = $request->input('StandardId', 0);
            $divisionId = $request->input('DivisionId', 0);
            $feeMonthId = $request->input('FeeMonthId');
            $criteria   = $request->input('Criteria', null);
            $checkAmnt  = $request->input('CheckAmnt', null);

            $result = DB::select(
                'SELECT * FROM public."feepaymentpendingandpaidlistgridfill"(?, ?, ?, ?, ?, ?)',
                [
                    $accYear,
                    $standardId,
                    $divisionId,
                    $feeMonthId,
                    $criteria,
                    $checkAmnt
                ]
            );

            $paid = [];
            $pending = [];

            foreach ($result as $row) {
                if ($row->ListType === 'PAID') {
                    $paid[] = $row;
                } elseif ($row->ListType === 'PENDING') {
                    $pending[] = $row;
                }
            }

            return response()->json([
                'status'  => true,
                'message' => 'Fee payment pending and paid list fetched successfully',
                'count'   => count($result),
                'paid_count' => count($paid),
                'pending_count' => count($pending),
                'data'    => [
                    'paid'    => $paid,
                    'pending' => $pending
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function getpaidFee(Request $request)
    {
        try {

            $rows = DB::select(
                'SELECT * FROM public.get_paid_fee_by_accyear_admno(?, ?)',
                [$request->accyear, $request->admno]
            );

            return response()->json([
                'success' => true,
                'count' => count($rows),
                'data' => $rows,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getUnpaidFees(Request $request)
    {


        try {
            $accYear = $request->accyear;
            $admno   = $request->admno;

            $feeSettings = DB::select(
                'SELECT * FROM public.fee_payment_student_fee_settings_grid_fill(?, ?)',
                [$accYear, $admno]
            );

            $pendingFees = DB::select(
                'SELECT * FROM public.fee_payment_pending_list_grid_fill(?, ?)',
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
    public function feePaidList(Request $request)
    {
        try {


            $result = DB::select(
                'SELECT * FROM public.fn_get_fee_paid_list(?, ?)',
                [$request->accyear, $request->admno]
            );

            $data = collect($result)->map(function ($item) {
                return [
                    'FeePaymentMasterId' => $item->FeePaymentMasterId,
                    'receiptNo'          => $item->receiptNo,
                    'Date'               => $item->Date,
                    'paymentMode'        => $item->paymentMode,
                    'totalPaidAmount'    => $item->totalPaidAmount,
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

    public function getFeePaymentDashboard($accYear)
    {
        try {

            // ✅ total collected
            $feeCollectedResult = DB::select(
                'SELECT public.get_total_collected(?) AS total',
                [$accYear]
            );

            $feeCollected = $feeCollectedResult[0]->total ?? 0;

            // ✅ month wise
            $monthwiseCollection = DB::select(
                'SELECT * FROM public.get_monthwise_collection(?)',
                [$accYear]
            );

            // ✅ current day collection
            $currentdateResult = DB::select(
                'SELECT public.get_today_collection(?) AS total',
                [$accYear]
            );

            $currentdatecollection = $currentdateResult[0]->total ?? 0;
            //currentday paid student count
            $currentdayfeecount = DB::select(
                'SELECT public.get_today_fee_count(?) AS total',
                [$accYear]
            );
            //type of fee
            $feetypebrakdown = DB::select(
                'SELECT * FROM public.get_fee_type_breakdown(?)',
                [$accYear]
            );
            //collectionbyclass
            $classwisemonthlycollection = DB::select(
                'SELECT * FROM public.class_wise_fee_summary(?::varchar)',
                [$accYear]
            );


            //latest 10 transactions
            $recenttransactions = DB::select(
                'SELECT * FROM public.get_latest_transactions(?)',
                [$accYear]
            );




            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'fee Dashboard details fetched successfully',
                'data'    => [
                    'feecollected' => $feeCollected,
                    'monthwisecollection' => $monthwiseCollection,
                    'currentdaycollection' => $currentdatecollection,
                    'currentdayfeecount' => $currentdayfeecount,
                    'feetypebreakdown' => $feetypebrakdown,
                    'classwisemonthlycollection' => $classwisemonthlycollection,
                    'recenttransactions' => $recenttransactions
                ]
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function FeespotDiscountReport(Request $request)
    {
        try {

            // ✅ Get inputs
            $accyear     = $request->input('accyear');
            $standardid  = $request->input('standardid', 0);
            $divisionid  = $request->input('divisionid', 0);
            $feemonth    = $request->input('feemonth', 0);
            $fromdate    = $request->input('fromdate');
            $todate      = $request->input('todate');

            // ✅ Validation (optional but recommended)
            if (!$accyear || !$fromdate || !$todate) {
                return response()->json([
                    'status' => 400,
                    'error'  => true,
                    'message' => 'accyear, fromdate and todate are required'
                ]);
            }

            // ✅ Call PostgreSQL function
            $data = DB::select(
                'SELECT * FROM public.fee_spot_discount_report(?, ?, ?, ?, ?, ?)',
                [
                    $accyear,
                    $standardid,
                    $divisionid,
                    $feemonth,
                    $fromdate,
                    $todate
                ]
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

    public function feeCollectionReport(Request $request)
    {
        $accyear = $request->accyear;
        $admno   = $request->admno;

        try {
            $data = DB::select(
                'SELECT * FROM public.feecollectionreport(?, ?)',
                [$accyear, $admno]
            );

            // ✅ Grouping data
            $condensed = [];
            $detailed = [];
            $veryDetailed = [];

            foreach ($data as $row) {
                if ($row->ReportType === 'Condensed') {
                    $condensed[] = $row;
                } elseif ($row->ReportType === 'Detailed') {
                    $detailed[] = $row;
                } elseif ($row->ReportType === 'Very Detailed') {
                    $veryDetailed[] = $row;
                }
            }

            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => [
                    'condensed' => $condensed,
                    'detailed' => $detailed,
                    'very_detailed' => $veryDetailed
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function feeHistory(Request $request)
    {
        try {

            $accyear = $request->accyear;
            $admno   = $request->admno;
            $mode    = $request->mode;

            $data = DB::select(
                "SELECT * FROM public.feecollection_history(?, ?, ?)",
                [$accyear, $admno, $mode]
            );

            return response()->json([
                'success' => true,
                'count'   => count($data),
                'data'    => $data
            ], 200);
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}