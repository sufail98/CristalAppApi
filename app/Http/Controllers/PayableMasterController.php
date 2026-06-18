<?php

namespace App\Http\Controllers;

use App\Helpers\ActivityHelper;
use App\Models\PayableMaster;
use App\Models\PayableDetails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PayableMasterController extends Controller
{
    /**
     * List Payable Voucher
     */
    public function index(Request $request)
    {
        $limit = (int) ($request->limits ?? 10);
        $page  = (int) ($request->page ?? 1);

        $payable = DB::select('SELECT * FROM public.get_all_payable_master(?,?,?,?,?,?,?)', [
            $request->fromDate,           // fromDate
            $request->toDate,              // toDate
            $request->limits,              // limits
            $request->page,              // page
            $request->branchId,            // branchId
            $request->vouchercode,
            $request->userId
        ]);

        $collection = collect($payable);

        $total = $collection->count();

        // Manual pagination
        $paginated = $collection
            ->skip(($page - 1) * $limit)
            ->take($limit)
            ->values();

        return response()->json([
            'status' => 200,
            'error' => false,
            'message' => 'Payable Voucher Retrieved Successfully',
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
     * Get Payable Voucher by id
     */
    public function show($id)
    {
        $payable = DB::select('SELECT * FROM public.get_payable_master_byid(?)', [$id]);

        // Check if found
        if (empty($payable)) {
            return response()->json([
                'status' => 404,
                'error' => true,
                'message' => 'Payable Voucher Not Found',
            ], 404);
        }

        // Convert to object (since DB::select returns an array)
        $payable = (array) $payable[0];

        // Step 2: Get Receipt details using receiptMasterId
        $payableDetails = DB::select('SELECT * FROM public.get_payable_details_byid(?)', [$payable['PayableMasterId']]);

        // Step 3: Attach Receipt details to master data
        $payable['payableDetails'] = $payableDetails;

        // Step 4: Return combined JSON response
        return response()->json([
            'status' => 200,
            'error' => false,
            'message' => 'Payable Voucher Retrieved Successfully',
            'data' => $payable,
        ], 200);
    }


    /**
     * Create Payable Voucher
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $branchId = (int) $request->input('branchId', 1);
            $voucherType = $request->input('voucherType');
            $yearId = (int) $request->input('yearId', 1);

            $codeData = voucherNoGeneration($voucherType, $branchId, $yearId);
            $nextId = (DB::table('tbl_PayableMaster')->max('PayableMasterId') ?? 0) + 1;

            // Insert Payable Voucher
            $result = DB::select(
                'SELECT insert_payable_master(
                    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
                    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
                ) AS out_PayableMasterId',
                [
                    // $codeData['table_pk'],
                    $codeData['table_pk'],                     // PayableMasterId
                    $codeData['voucherNo'],                    // voucherNo
                    $codeData['suffixPrefixId'],               // suffixPrefixId
                    $codeData['voucherCode'],                  // PayableNo
                    $request->date,                         // date
                    $request->ledgerId,                     // ledgerId
                    $request->partyName,                    // partyName
                    $request->partyAddress,                 // partyAddress
                    $request->partyPhone,                   // partyPhone
                    $request->partyVatNo,                   // partyVatNo
                    $request->narration,                    // narration
                    $request->totalTax,                     // totalTax
                    $request->totalAmount,                  // totalAmount
                    $request->costCentreId,                 // costCentreId
                    $request->ReferenceNo,                  // ReferenceNo
                    $request->ReferenceDate,                // ReferenceDate
                    $request->paymentMode,                  // paymentMode
                    $request->CashLedgerId,                 // CashLedgerId
                    $request->CashRefNo,                    // CashRefNo
                    $request->CashAmount,                   // CashAmount
                    $request->BankLedgerId,                 // BankLedgerId
                    $request->BankRefNo,                    // BankRefNo
                    $request->BankAmount,                   // BankAmount
                    $request->BillBalanceAmount,            // BillBalanceAmount
                    $request->taxType,                      // taxType
                    $request->currencyConversionId,         // currencyConversionId
                    $request->exchangeRate,                 // exchangeRate
                    $request->exchangeDate,                 // exchangeDate
                    $request->employeeId,                   // employeeId
                    $request->postedStatus,                 // postedStatus
                    $request->postedBy,                     // postedBy
                    $request->postedDate,                   // postedDate
                    $request->branchId,                     // branchId
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),    // CreatedDate
                    $request->CreatedUser,                  // CreatedUser
                    null,                                   // ModifiedDate
                    null                                    // ModifiedUser
                ]
            );

            // dd($result);
            $payable = PayableMaster::find($result[0]->out_payablemasterid);

            // Insert into payableDetails
            if ($request->has('payableDetails')) {
                foreach ($request->payableDetails as $sd) {
                    $result = DB::select('SELECT insert_payable_details(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?) AS "payableDetailsId"', [
                        (PayableDetails::max('payableDetailsId') ?? 0) + 1,
                        $payable->PayableMasterId,
                        $sd['ledgerId'],
                        $sd['grossAmount'],
                        $sd['discountPercentage'],
                        $sd['netAmount'],
                        $sd['taxId'],
                        $sd['taxType'],
                        $sd['taxAmount'],
                        $sd['amount'],
                        $sd['Narration'],
                        $sd['chequeNo'],
                        $sd['chequeDate'],
                        $sd['lineIndex'],
                        $request->branchId,
                        now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                        $request->CreatedUser,
                        NULL, // ModifiedDate
                        NULL  // ModifiedUser
                    ]);


                    if ($sd['amount'] > 0) {
                        $result = DB::select('SELECT * FROM insert_ledger_posting(?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                            $payable->date,           // date
                            'Payable Voucher',         // voucherType
                            $payable->PayableMasterId,  // voucherNo
                            $sd['ledgerId'],        // ledgerId
                            $sd['amount'],                 // debit
                            0,                          // credit
                            $payable->voucherNo,         // InvoiceNo
                            $payable->narration,         // Narration
                            $payable->costCentreId,      // costCentreId
                            'Payable',                   // PostingType
                            $payable->exchangeRate,      // exchangeRate
                            $payable->exchangeDate,      // exchangeDate
                            $payable->branchId,          // branchId
                            $request->CreatedUser   // CreatedUser
                        ]);
                    }
                }
            }

            if ($payable->totalAmount > 0) {
                $result = DB::select('SELECT * FROM insert_ledger_posting(?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                    $payable->date,           // date
                    'Payable Voucher',         // voucherType
                    $payable->PayableMasterId,  // voucherNo
                    $payable->ledgerId,  // ledgerId
                    0,                          // debit
                    $payable->totalAmount,      // credit
                    $payable->voucherNo,         // InvoiceNo
                    $payable->narration,         // Narration
                    $payable->costCentreId,      // costCentreId
                    'Payable',                   // PostingType
                    $payable->exchangeRate,      // exchangeRate
                    $payable->exchangeDate,      // exchangeDate
                    $payable->branchId,          // branchId
                    $request->CreatedUser   // CreatedUser
                ]);
            }

            if ($payable->totalTax > 0) {
                $result = DB::select('SELECT * FROM insert_ledger_posting(?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                    $payable->date,           // date
                    'Payable Voucher',         // voucherType
                    $payable->PayableMasterId,  // voucherNo
                    $request->vatLedgerId,  // ledgerId
                    $payable->totalTax,         // debit
                    0,                          // credit
                    $payable->voucherNo,         // InvoiceNo
                    $payable->narration,         // Narration
                    $payable->costCentreId,      // costCentreId
                    'Payable',                   // PostingType
                    $payable->exchangeRate,      // exchangeRate
                    $payable->exchangeDate,      // exchangeDate
                    $payable->branchId,          // branchId
                    $request->CreatedUser   // CreatedUser
                ]);
            }

            if ($payable->CashAmount > 0) {
                $result = DB::select('SELECT * FROM insert_ledger_posting(?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                    $payable->date,           // date
                    'Payable Voucher',         // voucherType
                    $payable->PayableMasterId,  // voucherNo
                    $request->CashLedgerId,  // ledgerId
                    0,                      // debit
                    $payable->CashAmount,            // credit
                    $payable->voucherNo,         // InvoiceNo
                    $payable->narration,         // Narration
                    $payable->costCentreId,      // costCentreId
                    'Payable Payment',   // PostingType
                    $payable->exchangeRate,      // exchangeRate
                    $payable->exchangeDate,      // exchangeDate
                    $payable->branchId,          // branchId
                    $request->CreatedUser   // CreatedUser
                ]);
            }

            if ($payable->BankAmount > 0) {
                $result = DB::select('SELECT * FROM insert_ledger_posting(?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                    $payable->date,           // date
                    'Payable Voucher',         // voucherType
                    $payable->PayableMasterId,  // voucherNo
                    $request->BankLedgerId,  // ledgerId
                    0,                      // debit
                    $payable->BankAmount,            // credit
                    $payable->voucherNo,         // InvoiceNo
                    $payable->narration,         // Narration
                    $payable->costCentreId,      // costCentreId
                    'Payable Payment',          // PostingType
                    $payable->exchangeRate,      // exchangeRate
                    $payable->exchangeDate,      // exchangeDate
                    $payable->branchId,          // branchId
                    $request->CreatedUser   // CreatedUser
                ]);
            }

            if (($payable->BankAmount + $payable->CashAmount) > 0) {
                $result = DB::select('SELECT * FROM insert_ledger_posting(?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                    $payable->date,           // date
                    'Payable Voucher',         // voucherType
                    $payable->PayableMasterId,  // voucherNo
                    $request->ledgerId,  // ledgerId
                    ($payable->BankAmount + $payable->CashAmount),                      // debit
                    0,                          // credit
                    $payable->voucherNo,         // InvoiceNo
                    $payable->narration,         // Narration
                    $payable->costCentreId,      // costCentreId
                    'Payable Payment',          // PostingType
                    $payable->exchangeRate,      // exchangeRate
                    $payable->exchangeDate,      // exchangeDate
                    $payable->branchId,          // branchId
                    $request->CreatedUser   // CreatedUser
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => 201,
                'error' => false,
                'message' => 'Payable Voucher Inserted Successfully'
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
     * Update Payable Voucher
     */
    public function update(Request $request, $id)
    {
        // dd($request->all());
        $payable = PayableMaster::find($id);

        if (!$payable) {
            return response()->json([
                'status' => 404,
                'error' => true,
                'message' => 'Payable Voucher Not Found',
            ], 404);
        }
        $oldValue = $payable->totalAmount;

        DB::beginTransaction();
        try {

            // Update Payable Voucher
            DB::select('SELECT update_payable_master(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                $id,
                $request->date,                         // date
                $request->ledgerId,                     // ledgerId
                $request->partyName,                    // partyName
                $request->partyAddress,                 // partyAddress
                $request->partyPhone,                   // partyPhone
                $request->partyVatNo,                   // partyVatNo
                $request->narration,                    // narration
                $request->totalTax,                     // totalTax
                $request->totalAmount,                  // totalAmount
                $request->costCentreId,                 // costCentreId
                $request->ReferenceNo,                  // ReferenceNo
                $request->ReferenceDate,                // ReferenceDate
                $request->paymentMode,                  // paymentMode
                $request->CashLedgerId,                 // CashLedgerId
                $request->CashRefNo,                    // CashRefNo
                $request->CashAmount,                   // CashAmount
                $request->BankLedgerId,                 // BankLedgerId
                $request->BankRefNo,                    // BankRefNo
                $request->BankAmount,                   // BankAmount
                $request->BillBalanceAmount,            // BillBalanceAmount
                $request->taxType,                      // taxType
                $request->currencyConversionId,         // currencyConversionId
                $request->exchangeRate,                 // exchangeRate
                $request->exchangeDate,                 // exchangeDate
                $request->employeeId,                   // employeeId
                $request->postedStatus,                 // postedStatus
                $request->postedBy,                     // postedBy
                $request->postedDate,                   // postedDate
                $request->branchId,                     // branchId
                now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                $request->ModifiedUser
            ]);

            DB::select('SELECT delete_ledger_posting_for_paymentVoucher(?, ?)', [
                'Payable Voucher', // voucherType
                $payable->PayableMasterId // voucherNo
            ]);

            if ($request->has('payableDetails')) {
                DB::select('SELECT delete_payable_details_byid(?)', [$payable->PayableMasterId]);

                foreach ($request->payableDetails as $sd) {
                    $result = DB::select('SELECT insert_payable_details(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?) AS "payableDetailsId"', [
                        (PayableDetails::max('payableDetailsId') ?? 0) + 1,
                        $payable->PayableMasterId,
                        $sd['ledgerId'],
                        $sd['grossAmount'],
                        $sd['discountPercentage'],
                        $sd['netAmount'],
                        $sd['taxId'],
                        $sd['taxType'],
                        $sd['taxAmount'],
                        $sd['amount'],
                        $sd['Narration'],
                        $sd['chequeNo'],
                        $sd['chequeDate'],
                        $sd['lineIndex'],
                        $request->branchId,
                        $payable->CreatedDate,
                        $payable->CreatedUser,
                        now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'), // ModifiedDate
                        $request->ModifiedUser  // ModifiedUser
                    ]);


                    if ($sd['amount'] > 0) {
                        $result = DB::select('SELECT * FROM insert_ledger_posting(?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                            $payable->date,           // date
                            'Payable Voucher',         // voucherType
                            $payable->PayableMasterId,  // voucherNo
                            $sd['ledgerId'],        // ledgerId
                            $sd['amount'],                 // debit
                            0,                          // credit
                            $payable->voucherNo,         // InvoiceNo
                            $payable->narration,         // Narration
                            $payable->costCentreId,      // costCentreId
                            'Payable',                   // PostingType
                            $payable->exchangeRate,      // exchangeRate
                            $payable->exchangeDate,      // exchangeDate
                            $payable->branchId,          // branchId
                            $request->ModifiedUser   // CreatedUser
                        ]);
                    }
                }
            }

            if ($payable->totalAmount > 0) {
                $result = DB::select('SELECT * FROM insert_ledger_posting(?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                    $payable->date,           // date
                    'Payable Voucher',         // voucherType
                    $payable->PayableMasterId,  // voucherNo
                    $payable->ledgerId,  // ledgerId
                    0,                          // debit
                    $payable->totalAmount,      // credit
                    $payable->voucherNo,         // InvoiceNo
                    $payable->narration,         // Narration
                    $payable->costCentreId,      // costCentreId
                    'Payable',                   // PostingType
                    $payable->exchangeRate,      // exchangeRate
                    $payable->exchangeDate,      // exchangeDate
                    $payable->branchId,          // branchId
                    $request->ModifiedUser   // CreatedUser
                ]);
            }

            if ($payable->totalTax > 0) {
                $result = DB::select('SELECT * FROM insert_ledger_posting(?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                    $payable->date,           // date
                    'Payable Voucher',         // voucherType
                    $payable->PayableMasterId,  // voucherNo
                    $request->vatLedgerId,  // ledgerId
                    $payable->totalTax,         // debit
                    0,                          // credit
                    $payable->voucherNo,         // InvoiceNo
                    $payable->narration,         // Narration
                    $payable->costCentreId,      // costCentreId
                    'Payable',                   // PostingType
                    $payable->exchangeRate,      // exchangeRate
                    $payable->exchangeDate,      // exchangeDate
                    $payable->branchId,          // branchId
                    $request->ModifiedUser   // CreatedUser
                ]);
            }

            if ($payable->CashAmount > 0) {
                $result = DB::select('SELECT * FROM insert_ledger_posting(?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                    $payable->date,           // date
                    'Payable Voucher',         // voucherType
                    $payable->PayableMasterId,  // voucherNo
                    $request->CashLedgerId,  // ledgerId
                    0,                      // debit
                    $payable->CashAmount,            // credit
                    $payable->voucherNo,         // InvoiceNo
                    $payable->narration,         // Narration
                    $payable->costCentreId,      // costCentreId
                    'Payable Payment',   // PostingType
                    $payable->exchangeRate,      // exchangeRate
                    $payable->exchangeDate,      // exchangeDate
                    $payable->branchId,          // branchId
                    $request->ModifiedUser   // CreatedUser
                ]);
            }

            if ($payable->BankAmount > 0) {
                $result = DB::select('SELECT * FROM insert_ledger_posting(?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                    $payable->date,           // date
                    'Payable Voucher',         // voucherType
                    $payable->PayableMasterId,  // voucherNo
                    $request->BankLedgerId,  // ledgerId
                    0,                      // debit
                    $payable->BankAmount,            // credit
                    $payable->voucherNo,         // InvoiceNo
                    $payable->narration,         // Narration
                    $payable->costCentreId,      // costCentreId
                    'Payable Payment',          // PostingType
                    $payable->exchangeRate,      // exchangeRate
                    $payable->exchangeDate,      // exchangeDate
                    $payable->branchId,          // branchId
                    $request->ModifiedUser   // CreatedUser
                ]);
            }

            if (($payable->BankAmount + $payable->CashAmount) > 0) {
                $result = DB::select('SELECT * FROM insert_ledger_posting(?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                    $payable->date,           // date
                    'Payable Voucher',         // voucherType
                    $payable->PayableMasterId,  // voucherNo
                    $request->ledgerId,  // ledgerId
                    ($payable->BankAmount + $payable->CashAmount),                      // debit
                    0,                          // credit
                    $payable->voucherNo,         // InvoiceNo
                    $payable->narration,         // Narration
                    $payable->costCentreId,      // costCentreId
                    'Payable Payment',          // PostingType
                    $payable->exchangeRate,      // exchangeRate
                    $payable->exchangeDate,      // exchangeDate
                    $payable->branchId,          // branchId
                    $request->ModifiedUser   // CreatedUser
                ]);
            }
            // ActivityHelper::logActivity(
            //     auth()->id() ?? 0,
            //     'Payable Voucher Update',
            //     'Payable Voucher',
            //     'UPDATED',
            //     $payable->branchId,
            //     $request->ModifiedUser ?? 'System',
            //     $payable->PayableMasterId,
            //     $payable->voucherNo,
            //     $payable->date,
            //     $oldValue,
            //     $request->totalAmount
            // );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Payable Voucher Updated Successfully'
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
     * Delete Payable Voucher
     */
    public function destroy($id)
    {
        $payable = PayableMaster::find($id);

        if (!$payable) {
            return response()->json([
                'status' => 404,
                'error' => true,
                'message' => 'Payable Voucher Not Found',
            ], 404);
        }
        $oldValue = $payable->totalAmount;

        DB::beginTransaction();
        try {
            DB::select('SELECT delete_payable_details_byid(?)', [$id]);

            DB::statement('SELECT public.delete_payable_master_byid(?)', [$id]);

            DB::select('SELECT delete_ledger_posting_for_paymentVoucher(?, ?)', [
                'Payable Voucher', // voucherType
                $payable->PayableMasterId // voucherNo
            ]);
            // ActivityHelper::logActivity(
            //     auth()->id() ?? 0,
            //     'Payable Voucher Delete',
            //     'Payable Voucher',
            //     'DELETED',
            //     $payable->branchId,
            //     $payable->ModifiedUser ?? 'System',
            //     $payable->PayableMasterId,
            //     $payable->voucherNo,
            //     $payable->date,
            //     $oldValue,
            //     0
            // );
            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Payable Voucher Deleted Successfully',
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
    public function payableVoucherReport(Request $request)
{
    try {
        $fromdate     = $request->fromdate;
        $todate       = $request->todate;
        $branchid     = (int) ($request->branchid ?? 1);
        $ledgerid     = $request->ledgerid ?: 'All';
        $costcentreid = $request->costcentreid ?: 'All';
        $paymentmode  = $request->paymentmode ?: 'All';
        $userId = $request->userId ?? null;

        $data = DB::select(
            'SELECT * FROM "payable_voucher_report_fill"(?,?,?,?,?,?,?)',
            [
                $fromdate,
                $todate,
                $branchid,
                $ledgerid,
                $costcentreid,
                $paymentmode,
                $userId
            ]
        );

        return response()->json([
            'status'  => 200,
            'errors'  => false,
            'data'    => $data,
            'message' => 'Payable Voucher Report Data Fetched successfully',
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