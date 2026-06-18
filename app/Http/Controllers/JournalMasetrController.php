<?php

namespace App\Http\Controllers;

use App\Helpers\ActivityHelper;
use App\Models\JournalMaster;
use App\Models\JournalDetails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class JournalMasetrController extends Controller
{
    /**
     * List Journal Voucher
     */
    public function index(Request $request)
    {
        $limit = (int) ($request->limits ?? 10);
        $page  = (int) ($request->page ?? 1);

        $journal = DB::select('SELECT * FROM public.get_journal_master_list(?,?,?,?,?,?,?)', [
            $request->fromDate,           // fromDate
            $request->toDate,              // toDate
            $request->limits,              // limits
            $request->page,              // page
            $request->branchId,            // branchId
            $request->vouchercode,
            $request->userId
        ]);

        $collection = collect($journal);

        $total = $collection->count();

        // Manual pagination
        $paginated = $collection
            ->skip(($page - 1) * $limit)
            ->take($limit)
            ->values();

        return response()->json([
            'status' => 200,
            'error' => false,
            'message' => 'Journal Voucher Retrieved Successfully',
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
     * Get Journal Voucher by id
     */
    public function show($id)
    {
        $journal = DB::select('SELECT * FROM public.get_journal_master_byid(?)', [$id]);

        // Check if found
        if (empty($journal)) {
            return response()->json([
                'status' => 404,
                'error' => true,
                'message' => 'Journal Voucher Not Found',
            ], 404);
        }

        // Convert to object (since DB::select returns an array)
        $journal = (array) $journal[0];

        // Step 2: Get Receipt details using receiptMasterId
        $journalDetails = DB::select('SELECT * FROM public.get_journal_details_byid(?)', [$journal['JournalMasterId']]);

        // Step 3: Attach Receipt details to master data
        $journal['journalDetails'] = $journalDetails;

        // Step 4: Return combined JSON response
        return response()->json([
            'status' => 200,
            'error' => false,
            'message' => 'Journal Voucher Retrieved Successfully',
            'data' => $journal,
        ], 200);
    }


    /**
     * Create Journal Voucher
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $branchId = (int) $request->input('branchId', 1);
            $voucherType = $request->input('voucherType');
            $yearId = (int) $request->input('yearId', 1);

            $codeData = voucherNoGeneration($voucherType, $branchId, $yearId);
            $nextId = (DB::table('tbl_JournalMaster')->max('JournalMasterId') ?? 0) + 1;

            // Insert Journal Voucher
            $result = DB::select('SELECT public.insert_journal_master(
                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?) AS out_JournalMasterId', [
                $codeData['table_pk'],  // journalMasterId
                $codeData['voucherNo'],  // voucherNo
                $codeData['suffixPrefixId'],  // suffixPrefixId
                $codeData['voucherCode'],  // JournalNo
                $request->date,
                $request->narration,
                $request->totalAmount,
                $request->costCentreId,
                $request->referenceNo,
                $request->referenceDate,
                $request->postedStatus,
                $request->postedBy,
                $request->postedDate,
                $request->branchId,
                now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                $request->createdUser
            ]);
            // dd($result);
            $journal = JournalMaster::find($result[0]->out_journalmasterid);

            // Insert into journalDetails
            if ($request->has('journalDetails')) {
                foreach ($request->journalDetails as $sd) {
                    $result = DB::select('SELECT public.insert_journal_details(
                    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?) AS "out_JournalDetailsId"', [
                        (JournalDetails::max('JournalDetailsId') ?? 0) + 1,
                        $journal->JournalMasterId,
                        $sd['ledgerId'],
                        $sd['credit'],
                        $sd['debit'],
                        $sd['currencyConversionId'],
                        $request->exchangeRate,
                        $request->exchangeDate,
                        $sd['lineIndex'],
                        $sd['Narration'],
                        $sd['RefNo'],
                        $sd['costCentreId'],
                        $sd['branchId'],
                        now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                        $request->createdUser,
                        NULL, // ModifiedDate
                        NULL  // ModifiedUser
                    ]);

                    $result = DB::select('SELECT * FROM insert_ledger_posting(?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                        $journal->date,               // date
                        'Journal Voucher',             // voucherType
                        $journal->voucherNo,          // voucherNo
                        $sd['ledgerId'],              // ledgerId
                        $sd['debit'],                // debit
                        $sd['credit'],                // credit
                        $journal->JournalNo,         // InvoiceNo
                        $sd['Narration'],             // Narration
                        $sd['costCentreId'],          // costCentreId
                        'Journal',                   // PostingType
                        $request->exchangeRate,      // exchangeRate
                        $request->exchangeDate,      // exchangeDate
                        $request->branchId,              // branchId
                        $journal->CreatedUser       // CreatedUser
                    ]);
                }
            }

            if ($request->has('partyDetails')) {
                foreach ($request->partyDetails as $pd) {
                    // Partybalance Posting
                    $result = DB::select('SELECT * FROM insert_party_balance(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                        $pd['date'],                     // date
                        $pd['ledgerId'],                 // ledgerId
                        'Journal Voucher',                  // voucherType
                        $journal->voucherNo,                 // voucherNo
                        $pd['againstVoucherType'],       // againstVoucherType
                        $pd['againstvoucherNo'],           // againstvoucherNo
                        $pd['referenceType'],           // referenceType
                        $pd['debit'],                     // debit
                        $pd['credit'],                  // credit
                        $pd['creditPeriod'],             // creditPeriod
                        $pd['currencyConversionId'],   // currencyConversionId
                        $journal->JournalNo,                 // invoiceNo
                        $pd['referenceNo'],                  // referenceNo
                        $pd['BillAmount'],                     // BillAmount
                        $pd['date'],                        // invoiceDate
                        $journal->costCentreId,              // costCentreId
                        $request->exchangeRate,              // exchangeRate
                        $request->exchangeDate,              // exchangeDate
                        $journal->branchId,                  // branchId
                        $journal->CreatedUser              // CreatedUser
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'status' => 201,
                'error' => false,
                'message' => 'Journal Voucher Inserted Successfully'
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
     * Update Journal Voucher
     */
    public function update(Request $request, $id)
    {
        $journal = JournalMaster::find($id);

        if (!$journal) {
            return response()->json([
                'status' => 404,
                'error' => true,
                'message' => 'Journal Voucher Not Found',
            ], 404);
        }
        $oldValue = $journal->totalAmount;

        DB::beginTransaction();
        try {

            // Update Journal Voucher
            $result = DB::select('SELECT * FROM public.update_journal_master(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                $id,
                $request->date,
                $request->narration,
                $request->totalAmount,
                $request->costCentreId,
                $request->ReferenceNo,
                $request->ReferenceDate,
                $request->postedStatus,
                $request->postedBy,
                $request->postedDate,
                $request->branchId,
                now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                $request->ModifiedUser
            ]);

            if ($request->has('journalDetails')) {
                DB::select('SELECT delete_ledger_posting_for_paymentVoucher(?, ?)', [
                    'Journal Voucher', // voucherType
                    $journal->voucherNo // voucherNo
                ]);
                DB::select('SELECT delete_journal_details_byid(?)', [$journal->JournalMasterId]);

                foreach ($request->journalDetails as $sd) {
                    $result = DB::select('SELECT public.insert_journal_details(
                    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?) AS "out_JournalDetailsId"', [
                        (JournalDetails::max('JournalDetailsId') ?? 0) + 1,
                        $journal->JournalMasterId,
                        $sd['ledgerId'],
                        $sd['credit'],
                        $sd['debit'],
                        $sd['currencyConversionId'],
                        $request->exchangeRate,
                        $request->exchangeDate,
                        $sd['lineIndex'],
                        $sd['Narration'],
                        $sd['RefNo'],
                        $sd['costCentreId'],
                        $sd['branchId'],
                        now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                        $request->CreatedUser,
                        NULL, // ModifiedDate
                        NULL  // ModifiedUser
                    ]);

                    $result = DB::select('SELECT * FROM insert_ledger_posting(?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                        $journal->date,               // date
                        'Journal Voucher',             // voucherType
                        $journal->voucherNo,          // voucherNo
                        $sd['ledgerId'],              // ledgerId
                        $sd['debit'],                // debit
                        $sd['credit'],                // credit
                        $journal->JournalNo,         // InvoiceNo
                        $sd['Narration'],             // Narration
                        $sd['costCentreId'],          // costCentreId
                        'Journal',                   // PostingType
                        $request->exchangeRate,      // exchangeRate
                        $request->exchangeDate,      // exchangeDate
                        $request->branchId,             // branchId
                        $journal->CreatedUser       // CreatedUser
                    ]);
                }
            }

            if ($request->has('partyDetails')) {

                DB::select('SELECT delete_partybalance(?, ?)', [
                    'Journal Voucher', // voucherType
                    $journal->voucherNo // voucherNo
                ]);
                foreach ($request->partyDetails as $pd) {
                    // Partybalance Posting
                    $result = DB::select('SELECT * FROM insert_party_balance(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                        $pd['date'],                     // date
                        $pd['ledgerId'],                 // ledgerId
                        'Journal Voucher',                  // voucherType
                        $journal->voucherNo,                 // voucherNo
                        $pd['againstVoucherType'],       // againstVoucherType
                        $pd['againstvoucherNo'],           // againstvoucherNo
                        $pd['referenceType'],           // referenceType
                        $pd['debit'],                     // debit
                        $pd['credit'],                  // credit
                        $pd['creditPeriod'],             // creditPeriod
                        $pd['currencyConversionId'],   // currencyConversionId
                        $journal->JournalNo,                 // invoiceNo
                        $pd['referenceNo'],                  // referenceNo
                        $pd['BillAmount'],                     // BillAmount
                        $pd['date'],                        // invoiceDate
                        $journal->costCentreId,              // costCentreId
                        $request->exchangeRate,              // exchangeRate
                        $request->exchangeDate,              // exchangeDate
                        $journal->branchId,                  // branchId
                        $journal->CreatedUser              // CreatedUser
                    ]);
                }
            }
            // ActivityHelper::logActivity(
            //     auth()->id() ?? 0,
            //     'Journal Voucher Update',
            //     'Journal Voucher',
            //     'UPDATED',
            //     $journal->branchId,
            //     $request->ModifiedUser ?? 'System',
            //     $journal->JournalMasterId,
            //     $journal->voucherNo,
            //     $journal->date,
            //     $oldValue,
            //     $request->totalAmount
            // );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Journal Voucher Updated Successfully'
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
     * Delete Journal Voucher
     */
    public function destroy($id)
    {
        $journal = JournalMaster::find($id);

        if (!$journal) {
            return response()->json([
                'status' => 404,
                'error' => true,
                'message' => 'Journal Voucher Not Found',
            ], 404);
        }
        $oldValue = $journal->totalAmount;
        DB::beginTransaction();
        try {
            DB::select('SELECT delete_journal_details_byid(?)', [$id]);
            DB::statement('SELECT public.delete_journal_master_byid(?)', [$id]);

            DB::select('SELECT delete_ledger_posting_for_paymentVoucher(?, ?)', [
                'Journal Voucher', // voucherType
                $journal->voucherNo // voucherNo
            ]);

            DB::select('SELECT delete_partybalance(?, ?)', [
                'Journal Voucher', // voucherType
                $journal->voucherNo // voucherNo
            ]);
            // ActivityHelper::logActivity(
            //     auth()->id() ?? 0,
            //     'Journal Voucher Delete',
            //     'Journal Voucher',
            //     'DELETED',
            //     $journal->branchId,
            //     $journal->ModifiedUser ?? 'System',
            //     $journal->JournalMasterId,
            //     $journal->voucherNo,
            //     $journal->date,
            //     $oldValue,
            //     0
            // );
            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Journal Voucher Deleted Successfully',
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

    public function journalReport(Request $request)
    {
        try {
            $fromdate     = $request->fromdate;
            $todate       = $request->todate;
            $branchid     = (int) ($request->branchid ?? 1);
            $costcentreid = $request->costcentreid ?: 0;
            $ledgerid     = $request->ledgerid ?: 0;
            $detailed     = filter_var($request->detailed ?? true, FILTER_VALIDATE_BOOLEAN);

            // ✅ NEW: userId
            $userid       = $request->userid ?? null;

            $data = DB::select(
                'SELECT * FROM "journal_report_fill"(?,?,?,?,?,?,?)',
                [
                    $fromdate,
                    $todate,
                    $branchid,
                    $costcentreid,
                    $ledgerid,
                    $detailed ? true : false,
                    $userid
                ]
            );

            return response()->json([
                'status'  => 200,
                'errors'  => false,
                'data'    => $data,
                'message' => 'Journal Report Data Fetched successfully',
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
