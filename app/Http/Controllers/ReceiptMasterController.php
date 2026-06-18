<?php

namespace App\Http\Controllers;

use App\Models\ReceiptMaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReceiptMasterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $limit = (int) ($request->limits ?? 10);
        $page  = (int) ($request->page ?? 1);

        $receipt = DB::select('SELECT * FROM public.get_receipt_master_list(?,?,?,?,?,?,?)', [
            $request->fromDate,           // fromDate
            $request->toDate,              // toDate
            $request->limits,              // limits
            $request->page,              // page
            $request->branchId,            // branchId
            $request->voucherCode ?? '',
            $request->userId
        ]);

        $collection = collect($receipt);

        $total = $collection->count();

        // Manual pagination
        $paginated = $collection
            ->skip(($page - 1) * $limit)
            ->take($limit)
            ->values();

        return response()->json([
            'status' => 200,
            'error' => false,
            'message' => 'Sales Receipt Retrieved Successfully',
            'data' => $paginated,
            'meta'    => [
                'total'       => $total,
                'page'        => $page,
                'limit'       => $limit,
                'total_pages' => ceil($total / $limit),
            ]
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $branchId = (int) $request->input('branchId', 1);
            $voucherType = $request->input('voucherType');
            $yearId = (int) $request->input('yearId', 1);

            $codeData = voucherNoGeneration($voucherType, $branchId, $yearId);

            // Insert ReceiptMaster
            $receiptMasterId = DB::selectOne('SELECT public.insert_receipt_master(
				?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
			) AS "receiptMasterId"', [
                $codeData['voucherNo'],
                $codeData['suffixPrefixId'],
                $codeData['voucherCode'],
                // $request->voucherNo,
                // $request->suffixPrefixId,
                // $request->voucherCode,

                $request->date,
                $request->ledgerId,
                $request->narration,
                $request->totalAmount,
                $request->userId,
                $request->employeeId,
                $request->costCentreId,
                $request->ReferenceNo,
                $request->ReferenceDate,
                $request->postedStatus,
                $request->postedBy,
                $request->postedDate,
                $request->vanExecutiveId,
                $request->branchId,
                $request->CreatedUser,
                now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s')
            ])->receiptMasterId;

            $receipt = ReceiptMaster::find($receiptMasterId);

            if ($receipt->totalAmount > 0) {
                $result = DB::select('SELECT * FROM insert_ledger_posting(?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                    $receipt->date,           // date
                    'Receipt Voucher',         // voucherType
                    $receipt->voucherNo,  // voucherNo
                    $receipt->ledgerId,          // ledgerId
                    $receipt->totalAmount,    // debit
                    0,                        // credit
                    $receipt->receiptNo,         // InvoiceNo
                    $receipt->narration,         // Narration
                    $receipt->costCentreId,      // costCentreId
                    'Receipt',                   // PostingType
                    $receipt->exchangeRate,      // exchangeRate
                    $receipt->exchangeDate,      // exchangeDate
                    $receipt->branchId,          // branchId
                    $request->CreatedUser   // CreatedUser
                ]);
            }

            // Insert into tbl_SalesReturnDetails1
            if ($request->has('receiptDetails')) {
                foreach ($request->receiptDetails as $sd) {
                    DB::select('SELECT public.insert_receipt_details(
						?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
					) AS "receiptDetailsId"', [
                        $receipt->receiptMasterId,         // receiptMasterId
                        $sd['SlNo'],                          // SlNo
                        $sd['ledgerId'],                      // ledgerId
                        $sd['amount'],                      // amount
                        $sd['Narration'],                  // Narration
                        $sd['chequeNo'],                   // chequeNo
                        $sd['chequeDate'],               // chequeDate
                        $sd['currencyConversionId'],    // currencyConversionId
                        $request->exchangeRate,         // exchangeRate
                        $request->exchangeDate,         // exchangeDate
                        $request->CreatedUser,   // ✅ correct position
                        $request->branchId             // CreatedUser
                    ]);

                    $result = DB::select('SELECT * FROM insert_ledger_posting(?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                        $receipt->date,               // date
                        'Receipt Voucher',             // voucherType
                        $receipt->voucherNo,          // voucherNo
                        $sd['ledgerId'],              // ledgerId
                        0,                            // debit
                        $sd['amount'],                // credit
                        $receipt->receiptNo,         // InvoiceNo
                        $receipt->narration,         // Narration
                        $receipt->costCentreId,      // costCentreId
                        'Receipt',                   // PostingType
                        $receipt->exchangeRate,      // exchangeRate
                        $receipt->exchangeDate,      // exchangeDate
                        $receipt->branchId,          // branchId
                        $request->CreatedUser       // CreatedUser
                    ]);
                }
            }

            // if ($request->has('partyDetails')) {
            //     foreach ($request->partyDetails as $pd) {
            //         // Partybalance Posting
            //         $result = DB::select('SELECT * FROM insert_party_balance(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
            //             $pd['date'],                     // date
            //             $receipt->ledgerId,                 // ledgerId
            //             'Receipt Voucher',                  // voucherType
            //             $receipt->voucherNo,                 // voucherNo
            //             $pd['againstVoucherType'],       // againstVoucherType
            //             $pd['againstvoucherNo'],           // againstvoucherNo
            //             $pd['referenceType'],           // referenceType
            //             $pd['Amount'],                     // debit
            //             0,                              // credit
            //             $pd['creditPeriod'],             // creditPeriod
            //             $pd['currencyConversionId'],   // currencyConversionId
            //             $receipt->receiptNo,                 // invoiceNo
            //             $pd['referenceNo'],                  // referenceNo
            //             $pd['BillAmount'],                     // BillAmount
            //             $pd['date'],                        // invoiceDate
            //             $receipt->costCentreId,              // costCentreId
            //             $request->exchangeRate,              // exchangeRate
            //             $request->exchangeDate,              // exchangeDate
            //             $receipt->branchId,                  // branchId
            //             $request->CreatedUser              // CreatedUser
            //         ]);
            //     }
            // }

            DB::commit();

            return response()->json([
                'status' => 201,
                'error' => false,
                'message' => 'Sales Receipt Inserted Successfully'
            ], 201);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $receipt = DB::select('SELECT * FROM public.get_receipt_master_data_byid(?::bigint)', [$id]);

        if (empty($receipt)) {
            return response()->json([
                'status' => 404,
                'error' => true,
                'message' => 'Sales Receipt Not Found',
            ], 404);
        }

        $receipt = (array) $receipt[0];

        $receiptDetails = DB::select('SELECT * FROM public.get_receipt_details_by_master_id(?::bigint)', [$receipt['receiptMasterId']]);

        $receipt['receiptDetails'] = $receiptDetails;

        return response()->json([
            'status' => 200,
            'error' => false,
            'message' => 'Sales Receipt Retrieved Successfully',
            'data' => $receipt,
        ], 200);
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
    public function update(Request $request, $id)
    {
        $receipt = ReceiptMaster::find($id);

        if (!$receipt) {
            return response()->json([
                'status' => 404,
                'error' => true,
                'message' => 'Sales Receipt Not Found',
            ], 404);
        }

        $oldValue = $receipt->totalAmount;

        DB::beginTransaction();
        try {

            // Update Sales Receipt Master
            DB::select('SELECT * FROM update_receipt_master(
            ?::bigint, ?::timestamp, ?::integer, ?::text, ?::numeric,
            ?::varchar, ?::integer, ?::integer, ?::varchar, ?::timestamp,
            ?::varchar, ?::varchar, ?::timestamp, ?::varchar, ?::integer, ?::varchar
        )', [
                $id,
                $request->date,
                $request->ledgerId,
                $request->narration,
                $request->totalAmount,
                $request->userId,
                $request->employeeId,
                $request->costCentreId,
                $request->ReferenceNo,
                $request->ReferenceDate,
                $request->postedStatus,
                $request->postedBy,
                $request->postedDate,
                $request->vanExecutiveId,
                $request->branchId,
                $request->ModifiedUser
            ]);

            if ($receipt->totalAmount > 0) {

                // Delete existing ledger posting
                DB::select('SELECT delete_ledger_posting(?::character varying, ?::character varying)', [
                    'Receipt Voucher',
                    $receipt->voucherNo
                ]);

                // Insert ledger posting for master
                DB::select('SELECT * FROM insert_ledger_posting(
                ?::timestamp, ?::varchar, ?::varchar, ?::varchar, ?::numeric,
                ?::numeric, ?::varchar, ?::text, ?::integer, ?::varchar,
                ?::numeric, ?::timestamp, ?::integer, ?::varchar
            )', [
                    $receipt->date,
                    'Receipt Voucher',
                    $receipt->voucherNo,
                    (string) $receipt->ledgerId,
                    $receipt->totalAmount,
                    0,
                    $receipt->receiptNo,
                    $receipt->narration,
                    $receipt->costCentreId,
                    'Receipt',
                    $receipt->exchangeRate ?? 1,
                    $receipt->exchangeDate ?? now(),
                    $receipt->branchId,
                    $request->CreatedUser
                ]);
            }

            if ($request->has('receiptDetails')) {

                // Delete existing receipt details
                DB::select('SELECT delete_receipt_details(?::bigint)', [
                    $receipt->receiptMasterId
                ]);

                foreach ($request->receiptDetails as $sd) {

                    // Insert receipt detail
                    DB::select('SELECT public.insert_receipt_details(
                    ?::bigint, ?::integer, ?::integer, ?::numeric, ?::text,
                    ?::varchar, ?::timestamp, ?::integer, ?::numeric, ?::timestamp,
                    ?::varchar, ?::integer
                ) AS "receiptDetailsId"', [
                        $receipt->receiptMasterId,
                        $sd['SlNo'],
                        $sd['ledgerId'],
                        $sd['amount'],
                        $sd['Narration'],
                        $sd['chequeNo'],
                        $sd['chequeDate'],
                        $sd['currencyConversionId'],
                        $request->exchangeRate ?? 1,
                        $request->exchangeDate ?? now(),
                        $request->CreatedUser,
                        $request->branchId
                    ]);

                    // Insert ledger posting for each detail
                    DB::select('SELECT * FROM insert_ledger_posting(
                    ?::timestamp, ?::varchar, ?::varchar, ?::varchar, ?::numeric,
                    ?::numeric, ?::varchar, ?::text, ?::integer, ?::varchar,
                    ?::numeric, ?::timestamp, ?::integer, ?::varchar
                )', [
                        $receipt->date,
                        'Receipt Voucher',
                        $receipt->voucherNo,
                        (string) $sd['ledgerId'],
                        0,
                        $sd['amount'],
                        $receipt->receiptNo,
                        $receipt->narration,
                        $receipt->costCentreId,
                        'Receipt',
                        $request->exchangeRate ?? 1,
                        $request->exchangeDate ?? now(),
                        $receipt->branchId,
                        $request->CreatedUser
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Sales Receipt Updated Successfully'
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

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $receipt = ReceiptMaster::find($id);

        if (!$receipt) {
            return response()->json([
                'status' => 404,
                'error' => true,
                'message' => 'Sales Receipt Not Found',
            ], 404);
        }

        $oldValue = $receipt->totalAmount;

        DB::beginTransaction();
        try {
            DB::table('tbl_Receiptdetails')
                ->where('receiptMasterId', $receipt->receiptMasterId)
                ->delete();

            DB::table('tbl_LedgerPosting')
                ->where('voucherType', 'Receipt Voucher')
                ->where('voucherNo', $receipt->voucherNo)
                ->delete();

            // ActivityHelper::logActivity(
            //     auth()->id() ?? 0,
            //     'Sales Receipt Delete',
            //     'Sales Receipt',
            //     'DELETED',
            //     $receipt->branchId,
            //     $receipt->ModifiedUser ?? 'System',
            //     $receipt->receiptMasterId,
            //     $receipt->voucherNo,
            //     $receipt->date,
            //     $oldValue,
            //     0
            // );

            $receipt->delete();

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Sales Receipt Deleted Successfully',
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
    public function receiptReport(Request $request)
    {
        try {
            $fromdate     = $request->fromdate;
            $todate       = $request->todate;
            $ledgerid     = $request->ledgerid     ?: null;
            $branchid     = $request->branchid;
            $detailed     = filter_var($request->detailed, FILTER_VALIDATE_BOOLEAN);
            $ledgername   = $request->ledgername   ?: null;
            $employeeid   = $request->employeeid   ?: null;
            $userid       = $request->userid       ?: null;
            $costcentreid = $request->costcentreid ?: null;



            $data = DB::select(
                'SELECT * FROM "receipt_report_fill"(?,?,?,?,?,?,?,?,?)',
                [
                    $fromdate,
                    $todate,
                    $ledgerid,
                    $branchid,
                    $detailed ? 'true' : 'false',
                    $ledgername,
                    $employeeid,
                    $userid,
                    $costcentreid
                ]
            );

            return response()->json([
                'status'  => 200,
                'errors'  => false,
                'data'    => $data,
                'message' => 'Receipt Report Data Fetched successfully',
            ], 200);
        } catch (ValidationException $e) {
            return response()->json([
                'status'  => 422,
                'errors'  => true,
                'message' => 'Validation failed',
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
