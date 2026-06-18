<?php

namespace App\Http\Controllers;

use App\Helpers\ActivityHelper;
use App\Models\PaymentMaster;
use App\Models\PaymentDetails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;


class PaymentMasterController extends Controller
{
    /**
     * List Payment Voucher
     */
    public function index(Request $request)
    {
        $limit = (int) ($request->limits ?? 10);
        $page  = (int) ($request->page ?? 1);

        $payment = DB::select('SELECT * FROM public.get_payment_voucher_master_list(?,?,?,?,?,?,?)', [
            $request->fromDate,           // fromDate
            $request->toDate,              // toDate
            $request->limits,              // limits
            $request->page,              // page
            $request->branchId,            // branchId
            $request->vouchercode,
            $request->userId
        ]);

        $collection = collect($payment);

        $total = $collection->count();

        // Manual pagination
        $paginated = $collection
            ->skip(($page - 1) * $limit)
            ->take($limit)
            ->values();

        return response()->json([
            'status' => 200,
            'error' => false,
            'message' => 'Payment Voucher Retrieved Successfully',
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
     * Get Payment Voucher by id
     */
    public function show($id)
    {
        $payment = DB::select('SELECT * FROM public.get_payment_master_data_byid(?)', [$id]);

        // Check if found
        if (empty($payment)) {
            return response()->json([
                'status' => 404,
                'error' => true,
                'message' => 'Payment Voucher Not Found',
            ], 404);
        }

        // Convert to object (since DB::select returns an array)
        $payment = (array) $payment[0];

        // Step 2: Get Receipt details using receiptMasterId
        $paymentDetails = DB::select('SELECT * FROM public.get_payment_details_by_masterid(?)', [$payment['paymentMasterId']]);

        // Step 3: Attach Receipt details to master data
        $payment['paymentDetails'] = $paymentDetails;

        // Step 4: Return combined JSON response
        return response()->json([
            'status' => 200,
            'error' => false,
            'message' => 'Payment Voucher Retrieved Successfully',
            'data' => $payment,
        ], 200);
    }


    /**
     * Create Payment Voucher
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            // $branchId = (int) $request->input('branchId', 1);
            // $voucherType = $request->input('voucherType');
            // $yearId = (int) $request->input('yearId', 1);

            // $codeData = voucherNoGeneration($voucherType, $branchId, $yearId);
            $nextId = DB::table('tbl_PaymentMaster')
                ->max('paymentMasterId');

            $nextId = ($nextId ?? 0) + 1;
            // Insert Payment Voucher
            $result = DB::select(
                'SELECT public.insert_payment_master(
				?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
				) AS "out_paymentMasterId"',
                [
                    $nextId, // paymentMasterId
                    $request->voucherNo ?? null,            // voucherNo
                    $request->suffixPrefixId ?? null,    // suffixPrefixId
                    $codeData->voucherCode ?? null,       // paymentNo
                    $request->date,                 // date
                    $request->ledgerId,             // ledgerId
                    $request->narration,              // narration
                    $request->totalAmount,          // totalAmount
                    $request->costCentreId,         // costCentreId
                    $request->ReferenceNo,          // ReferenceNo
                    $request->ReferenceDate,        // ReferenceDate
                    $request->postedStatus,         // postedStatus
                    $request->postedBy,                // postedBy
                    $request->postedDate,           // postedDate
                    $request->branchId,             // branchId
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),          // CreatedDate
                    $request->CreatedUser           // CreatedUser
                ]
            );

            $payment = PaymentMaster::find($result[0]->out_paymentMasterId);

            if ($payment->totalAmount > 0) {
                $result = DB::select('SELECT * FROM insert_ledger_posting(?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                    $payment->date,           // date
                    'Payment Voucher',         // voucherType
                    $payment->voucherNo,  // voucherNo
                    $payment->ledgerId,          // ledgerId
                    0,    // debit
                    $payment->totalAmount,                        // credit
                    $payment->paymentNo,         // InvoiceNo
                    $payment->narration,         // Narration
                    $payment->costCentreId,      // costCentreId
                    'Payment',                   // PostingType
                    $request->exchangeRate,      // exchangeRate
                    $request->exchangeDate,      // exchangeDate
                    $payment->branchId,          // branchId
                    $request->CreatedUser   // CreatedUser
                ]);
            }

            // Insert into tbl_PaymentDetails
            if ($request->has('paymentDetails')) {
                foreach ($request->paymentDetails as $sd) {
                    $result = DB::select(
                        'SELECT public.insert_payment_details(
							?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
						) AS "out_paymentDetailsId"',
                        [
                            (PaymentDetails::max('paymentDetailsId') ?? 0) + 1,  // paymentDetailsId (or generate one before)
                            $payment->paymentMasterId,        // paymentMasterId
                            $sd['ledgerId'],                  // ledgerId
                            $sd['amount'],                    // amount
                            $sd['currencyConversionId'],      // currencyConversionId
                            $request->exchangeRate,           // exchangeRate
                            $request->exchangeDate,           // exchangeDate
                            $sd['chequeNo'],                  // chequeNo
                            $sd['chequeDate'],                // chequeDate
                            $sd['lineIndex'],                 // lineIndex
                            $sd['narration'],                 // Narration
                            $request->branchId,               // branchId
                            now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'), // CreatedDate
                            $request->CreatedUser,               // CreatedUser
                            NULL,             // ModifiedDate
                            NULL              // ModifiedUser
                        ]
                    );

                    $result = DB::select('SELECT * FROM insert_ledger_posting(?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                        $payment->date,               // date
                        'Payment Voucher',             // voucherType
                        $payment->voucherNo,          // voucherNo
                        $sd['ledgerId'],              // ledgerId
                        $sd['amount'],                // debit
                        0,                            // credit
                        $payment->paymentNo,         // InvoiceNo
                        $sd['narration'],             // Narration
                        $payment->costCentreId,      // costCentreId
                        'Payment',                   // PostingType
                        $request->exchangeRate,      // exchangeRate
                        $request->exchangeDate,      // exchangeDate
                        $request->branchId,          // branchId
                        $request->CreatedUser       // CreatedUser
                    ]);
                }
            }

            if ($request->has('partyDetails')) {
                foreach ($request->partyDetails as $pd) {
                    // Partybalance Posting
                    $result = DB::select('SELECT * FROM insert_party_balance(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                        $pd['date'],                     // date
                        $payment->ledgerId,                 // ledgerId
                        'Payment Voucher',                  // voucherType
                        $payment->voucherNo,                 // voucherNo
                        $pd['againstVoucherType'],       // againstVoucherType
                        $pd['againstvoucherNo'],           // againstvoucherNo
                        $pd['referenceType'],           // referenceType
                        $pd['Amount'],                     // debit
                        0,                              // credit
                        $pd['creditPeriod'],             // creditPeriod
                        $pd['currencyConversionId'],   // currencyConversionId
                        $payment->paymentNo,                 // invoiceNo
                        $pd['referenceNo'],                  // referenceNo
                        $pd['BillAmount'],                     // BillAmount
                        $pd['date'],                        // invoiceDate
                        $payment->costCentreId,              // costCentreId
                        $request->exchangeRate,              // exchangeRate
                        $request->exchangeDate,              // exchangeDate
                        $payment->branchId,                  // branchId
                        $request->CreatedUser              // CreatedUser
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'status' => 201,
                'error' => false,
                'message' => 'Payment Voucher Inserted Successfully'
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
     * Update Payment Voucher
     */
    public function update(Request $request, $id)
    {
        $payment = PaymentMaster::find($id);

        if (!$payment) {
            return response()->json([
                'status' => 404,
                'error' => true,
                'message' => 'Payment Voucher Not Found',
            ], 404);
        }

        $oldValue = $payment->totalAmount;

        DB::beginTransaction();
        try {

            // Update Payment Master
            $result = DB::select('SELECT * FROM public.update_payment_master(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                (int) $id,
                $request->date,
                (int) $request->ledgerId,
                $request->narration,
                (float) $request->totalAmount,
                (int) $request->costCentreId,
                $request->ReferenceNo,
                $request->ReferenceDate,
                $request->postedStatus,
                $request->postedBy,
                $request->postedDate,
                (int) $request->branchId,
                now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                $request->ModifiedUser
            ]);

            // Re-fetch updated payment
            $payment = PaymentMaster::find($id);

            // Delete & Re-insert Ledger Posting for Master
            if ($payment->totalAmount > 0) {
                DB::select('SELECT delete_ledger_posting_for_paymentVoucher(?, ?)', [
                    'Payment Voucher',
                    (string) $payment->voucherNo
                ]);

                DB::select('SELECT * FROM insert_ledger_posting(?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                    $payment->date,
                    'Payment Voucher',
                    (string) $payment->voucherNo,
                    (int) $payment->ledgerId,
                    0,
                    (float) $payment->totalAmount,
                    (string) $payment->paymentNo,
                    $payment->narration,
                    (int) $payment->costCentreId,
                    'Payment',
                    (float) $request->exchangeRate,
                    $request->exchangeDate,
                    (int) $payment->branchId,
                    $payment->CreatedUser
                ]);
            }

            // Delete & Re-insert Payment Details
            if ($request->has('paymentDetails')) {
                DB::select('SELECT delete_payment_details_byid(?)', [
                    (int) $payment->paymentMasterId
                ]);

                foreach ($request->paymentDetails as $sd) {
                    DB::select(
                        'SELECT public.insert_payment_details(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?) AS "out_paymentDetailsId"',
                        [
                            (int) (PaymentDetails::max('paymentDetailsId') ?? 0) + 1,
                            (int) $payment->paymentMasterId,
                            (int) $sd['ledgerId'],
                            (float) $sd['amount'],
                            (int) $sd['currencyConversionId'],
                            (float) $request->exchangeRate,
                            $request->exchangeDate,
                            $sd['chequeNo'] ?? null,
                            $sd['chequeDate'] ?? null,
                            (int) $sd['lineIndex'],
                            $sd['narration'] ?? null,
                            (int) $request->branchId,
                            null,                                                           // CreatedDate
                            null,                                                           // CreatedUser
                            now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),     // ModifiedDate
                            $request->ModifiedUser                                          // ModifiedUser
                        ]
                    );

                    DB::select('SELECT * FROM insert_ledger_posting(?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                        $payment->date,
                        'Payment Voucher',
                        (string) $payment->voucherNo,
                        (int) $sd['ledgerId'],
                        (float) $sd['amount'],
                        0,
                        (string) $payment->paymentNo,
                        $sd['narration'] ?? null,
                        (int) $payment->costCentreId,
                        'Payment',
                        (float) $request->exchangeRate,
                        $request->exchangeDate,
                        (int) $request->branchId,
                        $payment->CreatedUser
                    ]);
                }
            }

            // Delete & Re-insert Party Balance
            if ($request->has('partyDetails')) {
                DB::select('SELECT delete_partybalance(?, ?)', [
                    'Payment Voucher',
                    (string) $payment->voucherNo
                ]);

                foreach ($request->partyDetails as $pd) {
                    DB::select('SELECT * FROM insert_party_balance(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                        $pd['date'],
                        (int) $payment->ledgerId,
                        'Payment Voucher',
                        (string) $payment->voucherNo,
                        $pd['againstVoucherType'],
                        $pd['againstvoucherNo'],
                        $pd['referenceType'],
                        (float) $pd['Amount'],
                        0,
                        (int) $pd['creditPeriod'],
                        (int) $pd['currencyConversionId'],
                        (string) $payment->paymentNo,
                        $pd['referenceNo'],
                        (float) $pd['BillAmount'],
                        $pd['date'],
                        (int) $payment->costCentreId,
                        (float) $request->exchangeRate,
                        $request->exchangeDate,
                        (int) $payment->branchId,
                        $payment->CreatedUser
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Payment Voucher Updated Successfully'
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
     * Delete Payment Voucher
     */
    public function destroy($id)
    {
        $payment = PaymentMaster::find($id);

        if (!$payment) {
            return response()->json([
                'status' => 404,
                'error' => true,
                'message' => 'Payment Voucher Not Found',
            ], 404);
        }
        $oldValue = $payment->totalAmount;
        DB::beginTransaction();
        try {
            DB::select('SELECT delete_payment_details_byid(?)', [$id]);
            DB::statement('SELECT public.delete_payment_master_byid(?)', [$id]);

            DB::select('SELECT delete_ledger_posting_for_paymentVoucher(?, ?)', [
                'Payment Voucher', // voucherType
                $payment->voucherNo // voucherNo
            ]);

            DB::select('SELECT delete_partybalance(?, ?)', [
                'Payment Voucher', // voucherType
                $payment->voucherNo // voucherNo
            ]);
            // ActivityHelper::logActivity(
            //     auth()->id() ?? 0,
            //     'Payment Voucher Delete',
            //     'Payment Voucher',
            //     'DELETED',
            //     $payment->branchId,
            //     $payment->ModifiedUser ?? 'System',
            //     $payment->paymentMasterId,
            //     $payment->voucherNo,
            //     $payment->date,
            //     $oldValue,
            //     0
            // );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Payment Voucher Deleted Successfully',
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

    public function paymentReport(Request $request)
    {
        try {
            $fromdate     = $request->fromdate;
            $todate       = $request->todate;
            $ledgerid     = $request->ledgerid ?: 0;
            $branchid     = (int) ($request->branchid ?? 1);
            $detailed     = filter_var($request->detailed ?? true, FILTER_VALIDATE_BOOLEAN);
            $ledgername   = $request->ledgername ?: null;
            $costcentreid = $request->costcentreid ?: null;
            $userId       = $request->userId ?? null;

            $data = DB::select(
                'SELECT * FROM "payment_report_fill"(?,?,?,?,?,?,?,?)',
                [
                    $fromdate,
                    $todate,
                    $ledgerid,
                    $branchid,
                    $detailed ? 'true' : 'false',
                    $ledgername,
                    $costcentreid,
                    $userId
                ]
            );

            return response()->json([
                'status'  => 200,
                'errors'  => false,
                'data'    => $data,
                'message' => 'Payment Report Data Fetched successfully',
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