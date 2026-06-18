<?php

namespace App\Http\Controllers;

use App\Models\AccountLedger;
use App\Models\ShippingAddress;
use App\Models\Partybalance;
use App\Models\LedgerPosting;
use App\Models\AccountGroup;
use App\Models\LedgerDocuments;
use Exception;
use GrahamCampbell\ResultType\Success;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use PhpParser\Node\Stmt\Return_;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AccountLedgerController extends Controller
{
    /**
     * List all AccountLedger
     */
    public function All($id)
    {
        $AccountLedger = DB::select('SELECT * FROM public.get_all_account_ledgers(?)', [$id]);

        return response()->json([
            'status' => 200,
            'error' => false,
            'message' => 'AccountLedger retrieved successfully',
            'data' => $AccountLedger,
        ]);
    }
    /**
     * List AccountLedger
     */
    public function index(Request $request)
    {
        // show without posted group ids ledgers
        //  Expect posted ids as array, e.g. { "group_ids": [5, 6, 28, 29] }
        $groupIds = $request->input('group_ids', []);
        $branchId = $request->input('branchId');

        if (empty($groupIds)) {
            return response()->json([
                'status' => 400,
                'error' => true,
                'message' => 'No group IDs provided',
                'data' => []
            ], 400);
        }

        if (!$branchId) {
            return response()->json([
                'status' => 400,
                'error' => true,
                'message' => 'Branch ID is required',
                'data' => []
            ], 400);
        }

        // Create placeholders for safe parameter binding
        $placeholders = implode(',', array_fill(0, count($groupIds), '?'));

        $sql = "
            WITH RECURSIVE GroupInMainGroupP AS (
                -- Base case
                SELECT
                    \"groupId\",
                    \"groupUnder\",
                    1 AS \"HierarchyLevel\",
                    ARRAY[\"groupId\"] AS path
                FROM \"tbl_AccountGroup\"
                WHERE \"groupId\" IN ($placeholders)

                UNION ALL

                -- Recursive case
                SELECT
                    e.\"groupId\",
                    e.\"groupUnder\",
                    g.\"HierarchyLevel\" + 1,
                    g.path || e.\"groupId\"
                FROM \"tbl_AccountGroup\" e
                JOIN GroupInMainGroupP g
                    ON e.\"groupUnder\" = g.\"groupId\"
                WHERE
                    g.\"HierarchyLevel\" < 10
                    AND NOT e.\"groupId\" = ANY (g.path)   -- 🔥 stops infinite loop
            )

            SELECT DISTINCT
                A.\"groupId\",
                A.\"accountGroupName\",
                A.\"groupUnder\"
            FROM \"tbl_AccountGroup\" A
            JOIN GroupInMainGroupP G
                ON A.\"groupId\" = G.\"groupId\"
            ORDER BY A.\"accountGroupName\" ASC
            ";

        // Run query with bindings
        $result = \DB::select($sql, $groupIds);
        // Extract group IDs from result
        $excludedGroupIds = collect($result)->pluck('groupId')->toArray();

        $AccountLedger = AccountLedger::whereNotIn('groupId', $excludedGroupIds)
            ->whereRaw(
                'EXISTS (
                SELECT 1
                FROM jsonb_array_elements("branchId") AS b
                WHERE (b->>\'branchId\')::int = ?
            )',
                [$branchId]
            )
            ->orderBy('ledgerName', 'asc')
            ->get();

        return response()->json([
            'status' => 200,
            'error' => false,
            'message' => 'AccountLedger retrieved successfully',
            'data' => $AccountLedger,
        ]);
    }


    public function bankledgers(Request $request)
    {
        // Expect posted ids as array, e.g. { "group_ids": [5, 6] }
        $groupIds = $request->input('group_ids', []);
        $branchId = $request->input('branchId');

        if (empty($groupIds)) {
            return response()->json([
                'status' => 400,
                'error' => true,
                'message' => 'No group IDs provided',
                'data' => []
            ], 400);
        }

        if (!$branchId) {
            return response()->json([
                'status' => 400,
                'error'  => true,
                'message' => 'Branch ID is required',
                'data'   => []
            ], 400);
        }

        // Create placeholders for safe parameter binding
        $placeholders = implode(',', array_fill(0, count($groupIds), '?'));

        $sql = "
            WITH RECURSIVE GroupInMainGroupP AS (
                -- Base case
                SELECT
                    \"groupId\",
                    \"groupUnder\",
                    1 AS \"HierarchyLevel\",
                    ARRAY[\"groupId\"] AS path
                FROM \"tbl_AccountGroup\"
                WHERE \"groupId\" IN ($placeholders)

                UNION ALL

                -- Recursive case
                SELECT
                    e.\"groupId\",
                    e.\"groupUnder\",
                    g.\"HierarchyLevel\" + 1,
                    g.path || e.\"groupId\"
                FROM \"tbl_AccountGroup\" e
                JOIN GroupInMainGroupP g
                    ON e.\"groupUnder\" = g.\"groupId\"
                WHERE
                    g.\"HierarchyLevel\" < 10
                    AND NOT e.\"groupId\" = ANY (g.path)
            )

            SELECT DISTINCT
                A.\"groupId\",
                A.\"accountGroupName\",
                A.\"groupUnder\"
            FROM \"tbl_AccountGroup\" A
            JOIN GroupInMainGroupP G
                ON A.\"groupId\" = G.\"groupId\"
            ORDER BY A.\"accountGroupName\" ASC
            ";

        // Run query with bindings
        $result = \DB::select($sql, $groupIds);
        // Extract group IDs from result
        $excludedGroupIds = collect($result)->pluck('groupId')->toArray();

        $AccountLedger = AccountLedger::whereIn('groupId', $excludedGroupIds)
            ->whereRaw(
                'EXISTS (
                SELECT 1
                FROM jsonb_array_elements("branchId") AS b
                WHERE (b->>\'branchId\')::int = ?
            )',
                [$branchId]
            )
            ->orderBy('ledgerName', 'asc')
            ->get();

        return response()->json([
            'status' => 200,
            'error' => false,
            'message' => 'AccountLedger retrieved successfully',
            'data' => $AccountLedger,
        ]);
    }

    public function customersupplierLedgers(Request $request)
    {
        $ledgerTypes = $request->input('ledgerTypes', []);
        $branchId    = $request->input('branchId');

        if (empty($ledgerTypes)) {
            return response()->json([
                'status' => 400,
                'error' => true,
                'message' => 'Not Found ledger Type',
                'data' => []
            ], 400);
        }

        if (!$branchId) {
            return response()->json([
                'status' => 400,
                'error'  => true,
                'message' => 'Branch ID is required',
                'data'   => []
            ], 400);
        }

        $ledgers = AccountLedger::whereIn('ledgerType', $ledgerTypes)
            ->whereRaw(
                'EXISTS (
							SELECT 1
							FROM jsonb_array_elements("branchId") AS b
							WHERE (b->>\'branchId\')::int = ?
						)',
                [$branchId]
            )
            ->orderBy('ledgerName', 'asc')
            ->get();

        return response()->json([
            'status'  => 200,
            'error'   => false,
            'message' => 'AccountLedger retrieved successfully',
            'data'    => $ledgers,
        ]);
    }

    /**
     * Get AccountLedger by id
     */
    public function show($id)
    {
        $AccountLedger = AccountLedger::with([
            // 'ShippingAddress',
            // 'LedgerDocuments',
        ])->find($id);

        if (!$AccountLedger) {
            return response()->json([
                'status' => 404,
                'error' => true,
                'message' => 'AccountLedger not found',
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'error' => false,
            'message' => 'AccountLedger retrieved successfully',
            'data' => $AccountLedger,
        ]);
    }


    /**
     * Create AccountLedger
     */
    public function store(Request $request)
    {
        // Log::debug('ledger Incoming Request:', $request->all());
        DB::beginTransaction();
        try {

            // Check for duplicate ledgerName
            if (
                $request->has('ledgerName') &&
                AccountLedger::whereRaw('LOWER("ledgerName") = ?', [strtolower($request->ledgerName)])->exists()
            ) {
                return response()->json([
                    'status' => 409,
                    'error' => true,
                    'message' => 'Ledger Name Already Exists !',
                ], 409);
            }

            // Check for duplicate ledgerCode
            if (
                $request->has('ledgerCode') &&
                AccountLedger::whereRaw('LOWER("ledgerCode") = ?', [strtolower($request->ledgerCode)])->exists()
            ) {
                return response()->json([
                    'status' => 409,
                    'error' => true,
                    'message' => 'Ledger Code Already Exists !',
                ], 409);
            }

            $AccountLedger = new AccountLedger();

            $maxledgerId = (AccountLedger::max('ledgerId') ?? 0) + 1;
            $AccountLedger->ledgerId = $maxledgerId;
            if ($request->has('ledgerName')) $AccountLedger->ledgerName = $request->ledgerName;
            if ($request->has('groupId')) $AccountLedger->groupId = $request->groupId;
            if ($request->has('billBybill')) $AccountLedger->billBybill = $request->billBybill;
            // if ($request->has('openingBalance')) $AccountLedger->openingBalance = $request->openingBalance;
            // if ($request->has('crOrDr')) $AccountLedger->crOrDr = $request->crOrDr;
            if ($request->has('narration')) $AccountLedger->narration = $request->narration;
            if ($request->has('nameArb')) $AccountLedger->nameArb = $request->nameArb;
            if ($request->has('accountNo')) $AccountLedger->accountNo = $request->accountNo;
            if ($request->has('address')) $AccountLedger->address = $request->address;
            if ($request->has('phoneNo')) $AccountLedger->phoneNo = $request->phoneNo;
            if ($request->has('faxNo')) $AccountLedger->faxNo = $request->faxNo;
            if ($request->has('email')) $AccountLedger->email = $request->email;
            if ($request->has('creditPeriod')) $AccountLedger->creditPeriod = $request->creditPeriod;
            if ($request->has('creditLimit')) $AccountLedger->creditLimit = $request->creditLimit;
            if ($request->has('pricingLevelId')) $AccountLedger->pricingLevelId = $request->pricingLevelId;
            if ($request->has('currencyId')) $AccountLedger->currencyId = $request->currencyId;
            if ($request->has('interestOrNot')) $AccountLedger->interestOrNot = $request->interestOrNot;
            if ($request->hasFile('image')) {

                $file = $request->file('image');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('public/ledger_photos', $filename);
                $AccountLedger->image = $filename;
            }

            $branchDetails = [];

            if ($request->filled('branchDetails') && is_array($request->branchDetails)) {
                $branchDetails = collect($request->branchDetails)
                    ->map(function ($item) {
                        return [
                            'branchId'        => (int) $item['branchId'],
                            'openingBalance'  => (float) $item['openingBalance'],
                            'crOrDr'          => $item['crOrDr'],
                        ];
                    })
                    ->values()
                    ->toArray();

                $AccountLedger->branchId = $branchDetails; // JSON stored
            }

            if ($request->has('marketId')) $AccountLedger->marketId = $request->marketId;
            $AccountLedger->default = false;
            if ($request->has('tinNumber')) $AccountLedger->tinNumber = $request->tinNumber;
            if ($request->has('cstNumber')) $AccountLedger->cstNumber = $request->cstNumber;
            if ($request->has('panNumber')) $AccountLedger->panNumber = $request->panNumber;
            if ($request->has('extraDate')) $AccountLedger->extraDate = $request->extraDate;
            if ($request->has('extra1')) $AccountLedger->extra1 = $request->extra1;
            if ($request->has('extra2')) $AccountLedger->extra2 = $request->extra2;
            if ($request->has('areaId')) $AccountLedger->areaId = $request->areaId;
            if ($request->has('ledgerCode')) $AccountLedger->ledgerCode = $request->ledgerCode;
            if ($request->has('BuildingNo')) $AccountLedger->BuildingNo = $request->BuildingNo;
            if ($request->has('AdditionalNo')) $AccountLedger->AdditionalNo = $request->AdditionalNo;
            if ($request->has('StreetName')) $AccountLedger->StreetName = $request->StreetName;
            if ($request->has('PostboxNo')) $AccountLedger->PostboxNo = $request->PostboxNo;
            if ($request->has('CityName')) $AccountLedger->CityName = $request->CityName;
            if ($request->has('Country')) $AccountLedger->Country = $request->Country;
            if ($request->has('creditLimitStatus')) $AccountLedger->creditLimitStatus = $request->creditLimitStatus;
            if ($request->has('bankaccname')) $AccountLedger->bankaccname = $request->bankaccname;
            if ($request->has('bankname')) $AccountLedger->bankname = $request->bankname;
            if ($request->has('ibanno')) $AccountLedger->ibanno = $request->ibanno;
            if ($request->has('District')) $AccountLedger->District = $request->District;
            if ($request->has('StreetNameArb')) $AccountLedger->StreetNameArb = $request->StreetNameArb;
            if ($request->has('BuildingNoArb')) $AccountLedger->BuildingNoArb = $request->BuildingNoArb;
            if ($request->has('CityNameArb')) $AccountLedger->CityNameArb = $request->CityNameArb;
            if ($request->has('DistrictArb')) $AccountLedger->DistrictArb = $request->DistrictArb;
            if ($request->has('CountryArb')) $AccountLedger->CountryArb = $request->CountryArb;
            if ($request->has('AdditionalNoArb')) $AccountLedger->AdditionalNoArb = $request->AdditionalNoArb;
            if ($request->has('PostboxNoArb')) $AccountLedger->PostboxNoArb = $request->PostboxNoArb;
            if ($request->has('bankBranchName')) $AccountLedger->bankBranchName = $request->bankBranchName;
            if ($request->has('bankSwiftCode')) $AccountLedger->bankSwiftCode = $request->bankSwiftCode;
            if ($request->has('AddressArabic')) $AccountLedger->AddressArabic = $request->AddressArabic;
            if ($request->has('ledgerType')) $AccountLedger->ledgerType = $request->ledgerType;
            if ($request->has('routeId')) $AccountLedger->routeId = $request->routeId;

            $AccountLedger->CreatedDate = now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            if ($request->has('CreatedUser')) $AccountLedger->CreatedUser = $request->CreatedUser;

            $AccountLedger->save();

            // Insert into tbl_ShippingAddress
            // if ($request->has('ShippingAddress')) {

            //     $sd = $request->ShippingAddress;

            //     if (isset($sd['Isdefault']) && $sd['Isdefault'] == true) {
            //         ShippingAddress::where('ledgerId', $AccountLedger->ledgerId)
            //             ->update(['Isdefault' => false]);
            //     }

            //     ShippingAddress::create([
            //         'ledgerId'        => $AccountLedger->ledgerId,
            //         'address1'          => $sd['address1'],
            //         'address2'        => $sd['address2'],
            //         'address3'        => $sd['address3'],
            //         'address4'        => $sd['address4'],
            //         'Isdefault'       => $sd['Isdefault'],
            //         'CreatedDate'     => now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
            //         'CreatedUser'     => $request->CreatedUser ?? null,
            //     ]);
            // }


            foreach ($branchDetails as $branch) {
                $debit = 0;
                $credit = 0;

                if ($branch['openingBalance'] > 0) {
                    if ($branch['crOrDr'] === 'Cr') {
                        $credit = $branch['openingBalance'];
                    } else {
                        $debit = $branch['openingBalance'];
                    }


                    // Insert Ledger Postings
                    LedgerPosting::addPosting([
                        'date'         => $request->activeFinancialYear_fromDate,
                        'voucherType'  => 'Opening Balance',
                        'voucherNo'    => $AccountLedger->ledgerId,
                        'ledgerId'     => $AccountLedger->ledgerId,
                        'debit'        => $debit,
                        'credit'       => $credit,
                        'InvoiceNo'    => $AccountLedger->ledgerCode,
                        'Narration'    => $AccountLedger->narration,
                        'costCentreId' => 1,
                        'PostingType'  => 'Opening',
                        'exchangeRate' => $request->exchangeRate,
                        'exchangeDate' => $request->exchangeDate,
                        'branchId'     => $branch['branchId'],
                        'CreatedUser'  => $AccountLedger->CreatedUser,
                    ]);
                }
                $result = AccountGroup::getUnderGroups();
                // if ($AccountLedger->billBybill == true && count($result) >= 1) {
                //     // Partybalance Posting
                //     $debit = $branch['crOrDr'] === 'Dr' ? $branch['openingBalance'] : 0;
                //     $credit = $branch['crOrDr'] === 'Cr' ? $branch['openingBalance'] : 0;

                //     Partybalance::addPosting([
                //         'date'                     => $request->activeFinancialYear_fromDate,
                //         'ledgerId'                 => $AccountLedger->ledgerId,
                //         'voucherType'              => 'Opening Balance',
                //         'voucherNo'                => $AccountLedger->ledgerId,
                //         'againstVoucherType'    => 'NA',
                //         'againstvoucherNo'      => 'NA',
                //         'referenceType'            => 'new',
                //         'debit'                    => $debit,
                //         'credit'                 => $credit,
                //         'creditPeriod'          => $AccountLedger->creditPeriod,
                //         'currencyConversionId'     => $request->currencyConversionId,
                //         'invoiceNo'             => $AccountLedger->ledgerCode,
                //         'referenceNo'             => $AccountLedger->narration,
                //         'BillAmount'              => $branch['openingBalance'],
                //         'invoiceDate'              => $request->activeFinancialYear_fromDate,
                //         'costCentreId'             => 1,
                //         'exchangeRate'             => $request->exchangeRate,
                //         'exchangeDate'             => $request->exchangeDate,
                //         'branchId'              => $branch['branchId'],
                //         'CreatedUser'              => $request->CreatedUser,
                //     ]);
                // }
            }
            // Handle Document Uploads
            if ($request->hasFile('document')) {
                $uploadedFiles = $request->file('document', []);


                foreach ($uploadedFiles as $index => $file) {

                    if (!$file instanceof \Illuminate\Http\UploadedFile || !$file->isValid()) {
                        continue;
                    }


                    // $originalFileName = $file->getClientOriginalName();


                    // $filePath = $file->storeAs('documents', $originalFileName, 'public');
                    $originalFileName = $file->getClientOriginalName();
                    $filename = time() . '_' . $originalFileName;


                    $filePath = $file->storeAs(
                        'documents',
                        $filename,
                        'public'
                    );


                    $docName = is_array($request->document_name)
                        ? ($request->document_name[$index] ?? $originalFileName)
                        : ($request->document_name ?? $originalFileName);

                    $branchId = is_array($request->document_branchId)
                        ? ($request->document_branchId[$index] ?? $request->branchId ?? null)
                        : ($request->document_branchId ?? $request->branchId ?? null);

                    // LedgerDocuments::create([
                    //     'ledgerId'      => $AccountLedger->ledgerId,
                    //     'document_name' => $docName,
                    //     'file'          => $filePath,
                    //     'branchId'      => $branchId,
                    //     'createdUser'   => $request->CreatedUser ?? null,
                    //     'createdDate'   => now('Asia/Kolkata'),
                    // ]);
                }
            } elseif ($request->has('document') && is_array($request->document)) {

                foreach ($request->document as $index => $docData) {


                    $filePath = !empty($docData['fileName'])
                        ? 'documents/' . $docData['fileName']
                        : null;
                    // dd($filePath);
                    // LedgerDocuments::create([
                    //     'ledgerId'      => $AccountLedger->ledgerId,
                    //     'document_name' => $docData['document_name'] ?? 'Document ' . ($index + 1),
                    //     'file'          => $filePath,
                    //     'branchId'      => $docData['branchId'] ?? $request->branchId ?? null,
                    //     'createdUser'   => $request->CreatedUser ?? null,
                    //     'createdDate'   => now('Asia/Kolkata'),
                    // ]);
                }
            }



            // dd("7777");


            DB::commit();

            return response()->json([
                'status' => 201,
                'error' => false,
                'message' => 'AccountLedger Created Successfully'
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
     * Update AccountLedger
     */
    public function update(Request $request, $id)
    {
        $AccountLedger = AccountLedger::find($id);

        if (!$AccountLedger) {
            return response()->json([
                'status' => 404,
                'error' => true,
                'message' => 'AccountLedger not found',
            ], 404);
        }

        DB::beginTransaction();
        try {

            if (
                $request->has('ledgerName') &&
                AccountLedger::whereRaw('LOWER("ledgerName") = ?', [strtolower($request->ledgerName)])
                ->where('ledgerId', '!=', $id)
                ->exists()
            ) {
                return response()->json([
                    'status' => 409,
                    'error' => true,
                    'message' => 'Ledger Name Already Exists !',
                ], 409);
            }

            if (
                $request->has('ledgerCode') &&
                AccountLedger::whereRaw('LOWER("ledgerCode") = ?', [strtolower($request->ledgerCode)])
                ->where('ledgerId', '!=', $id)
                ->exists()
            ) {
                return response()->json([
                    'status' => 409,
                    'error' => true,
                    'message' => 'Ledger Code Already Exists !',
                ], 409);
            }

            if ($request->has('ledgerName')) $AccountLedger->ledgerName = $request->ledgerName;
            if ($request->has('groupId')) $AccountLedger->groupId = $request->groupId;
            if ($request->has('billBybill')) $AccountLedger->billBybill = $request->billBybill;
            // if ($request->has('openingBalance')) $AccountLedger->openingBalance = $request->openingBalance;
            // if ($request->has('crOrDr')) $AccountLedger->crOrDr = $request->crOrDr;
            if ($request->has('narration')) $AccountLedger->narration = $request->narration;
            if ($request->has('nameArb')) $AccountLedger->nameArb = $request->nameArb;
            if ($request->has('accountNo')) $AccountLedger->accountNo = $request->accountNo;
            if ($request->has('address')) $AccountLedger->address = $request->address;
            if ($request->has('phoneNo')) $AccountLedger->phoneNo = $request->phoneNo;
            if ($request->has('faxNo')) $AccountLedger->faxNo = $request->faxNo;
            if ($request->has('email')) $AccountLedger->email = $request->email;
            if ($request->has('creditPeriod')) $AccountLedger->creditPeriod = $request->creditPeriod;
            if ($request->has('creditLimit')) $AccountLedger->creditLimit = $request->creditLimit;
            if ($request->has('pricingLevelId')) $AccountLedger->pricingLevelId = $request->pricingLevelId;
            if ($request->has('currencyId')) $AccountLedger->currencyId = $request->currencyId;
            if ($request->has('interestOrNot')) $AccountLedger->interestOrNot = $request->interestOrNot;
            $branchDetails = [];

            if ($request->filled('branchDetails') && is_array($request->branchDetails)) {
                $branchDetails = collect($request->branchDetails)
                    ->map(function ($item) {
                        return [
                            'branchId'        => (int) $item['branchId'],
                            'openingBalance'  => (float) $item['openingBalance'],
                            'crOrDr'          => $item['crOrDr'],
                        ];
                    })
                    ->values()
                    ->toArray();

                $AccountLedger->branchId = $branchDetails; // JSON stored
            }
            if ($request->has('marketId')) $AccountLedger->marketId = $request->marketId;
            if ($request->has('tinNumber')) $AccountLedger->tinNumber = $request->tinNumber;
            if ($request->has('cstNumber')) $AccountLedger->cstNumber = $request->cstNumber;
            if ($request->has('panNumber')) $AccountLedger->panNumber = $request->panNumber;
            if ($request->has('extraDate')) $AccountLedger->extraDate = $request->extraDate;
            if ($request->has('extra1')) $AccountLedger->extra1 = $request->extra1;
            if ($request->has('extra2')) $AccountLedger->extra2 = $request->extra2;
            if ($request->has('areaId')) $AccountLedger->areaId = $request->areaId;
            if ($request->has('ledgerCode')) $AccountLedger->ledgerCode = $request->ledgerCode;
            if ($request->has('BuildingNo')) $AccountLedger->BuildingNo = $request->BuildingNo;
            if ($request->has('AdditionalNo')) $AccountLedger->AdditionalNo = $request->AdditionalNo;
            if ($request->has('StreetName')) $AccountLedger->StreetName = $request->StreetName;
            if ($request->has('PostboxNo')) $AccountLedger->PostboxNo = $request->PostboxNo;
            if ($request->has('CityName')) $AccountLedger->CityName = $request->CityName;
            if ($request->has('Country')) $AccountLedger->Country = $request->Country;
            if ($request->has('creditLimitStatus')) $AccountLedger->creditLimitStatus = $request->creditLimitStatus;
            if ($request->has('bankaccname')) $AccountLedger->bankaccname = $request->bankaccname;
            if ($request->has('bankname')) $AccountLedger->bankname = $request->bankname;
            if ($request->has('ibanno')) $AccountLedger->ibanno = $request->ibanno;
            if ($request->has('District')) $AccountLedger->District = $request->District;
            if ($request->has('StreetNameArb')) $AccountLedger->StreetNameArb = $request->StreetNameArb;
            if ($request->has('BuildingNoArb')) $AccountLedger->BuildingNoArb = $request->BuildingNoArb;
            if ($request->has('CityNameArb')) $AccountLedger->CityNameArb = $request->CityNameArb;
            if ($request->has('DistrictArb')) $AccountLedger->DistrictArb = $request->DistrictArb;
            if ($request->has('CountryArb')) $AccountLedger->CountryArb = $request->CountryArb;
            if ($request->has('AdditionalNoArb')) $AccountLedger->AdditionalNoArb = $request->AdditionalNoArb;
            if ($request->has('PostboxNoArb')) $AccountLedger->PostboxNoArb = $request->PostboxNoArb;
            if ($request->has('bankBranchName')) $AccountLedger->bankBranchName = $request->bankBranchName;
            if ($request->has('bankSwiftCode')) $AccountLedger->bankSwiftCode = $request->bankSwiftCode;
            if ($request->has('AddressArabic')) $AccountLedger->AddressArabic = $request->AddressArabic;
            if ($request->has('ledgerType')) $AccountLedger->ledgerType = $request->ledgerType;
            if ($request->has('routeId')) $AccountLedger->routeId = $request->routeId;

            $AccountLedger->ModifiedDate = now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            if ($request->has('ModifiedUser')) $AccountLedger->ModifiedUser = $request->ModifiedUser;
            if ($request->hasFile('image') && $request->file('image')->isValid()) {


                if ($AccountLedger->image && Storage::exists('public/ledger_photos/' . $AccountLedger->image)) {
                    Storage::delete('public/ledger_photos/' . $AccountLedger->image);
                }


                $file = $request->file('image');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('public/ledger_photos', $filename);
                $AccountLedger->image = $filename;
            }
            $AccountLedger->save();


            // Insert into tbl_ShippingAddress
            // if ($request->has('ShippingAddress')) {
            //     ShippingAddress::where('Isdefault', true)
            //         ->where('ledgerId', $id)
            //         ->delete();

            //     $sd = $request->ShippingAddress;
            //     ShippingAddress::create([
            //         'ledgerId'        => $AccountLedger->ledgerId,
            //         'address1'          => $sd['address1'],
            //         'address2'        => $sd['address2'],
            //         'address3'        => $sd['address3'],
            //         'address4'        => $sd['address4'],
            //         'Isdefault'       => $sd['Isdefault'],
            //         'CreatedDate'     => now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
            //         'CreatedUser'     => $request->ModifiedUser ?? null,
            //     ]);
            // }


            if (!empty($branchDetails)) {

                // Insert Ledger Postings
                LedgerPosting::where('voucherType', 'Opening Balance')
                    ->where('voucherNo', $id)
                    ->where('ledgerId', $id)
                    ->delete();
                // Partybalance::where('voucherType', 'Opening Balance')
                //     ->where('voucherNo', $id)
                //     ->where('ledgerId', $id)
                //     ->delete();
                foreach ($branchDetails as $branch) {

                    $debit = 0;
                    $credit = 0;
                    if ($branch['openingBalance'] > 0) {

                        if ($branch['crOrDr'] === 'Cr') {
                            $credit = $branch['openingBalance'];
                        } else {
                            $debit = $branch['openingBalance'];
                        }

                        LedgerPosting::addPosting([
                            'date'         => $request->activeFinancialYear_fromDate,
                            'voucherType'  => 'Opening Balance',
                            'voucherNo'    => $AccountLedger->ledgerId,
                            'ledgerId'     => $AccountLedger->ledgerId,
                            'debit'        => $debit,
                            'credit'       => $credit,
                            'InvoiceNo'    => $AccountLedger->ledgerCode,
                            'Narration'    => $AccountLedger->narration,
                            'costCentreId' => 1,
                            'PostingType'  => 'Opening',
                            'exchangeRate' => $request->exchangeRate,
                            'exchangeDate' => $request->exchangeDate,
                            'branchId'     => $branch['branchId'],
                            'CreatedUser'  => $request->ModifiedUser,
                        ]);
                    }
                    $result = AccountGroup::getUnderGroups();
                    // if ($AccountLedger->billBybill == true && count($result) >= 1) {
                    //     // Partybalance Posting

                    //     Partybalance::addPosting([
                    //         'date'                     => $request->activeFinancialYear_fromDate,
                    //         'ledgerId'                 => $AccountLedger->ledgerId,
                    //         'voucherType'              => 'Opening Balance',
                    //         'voucherNo'                => $AccountLedger->ledgerId,
                    //         'againstVoucherType'    => 'NA',
                    //         'againstvoucherNo'      => 'NA',
                    //         'referenceType'            => 'new',
                    //         'debit'                    => $debit,
                    //         'credit'                 => $credit,
                    //         'creditPeriod'          => $AccountLedger->creditPeriod,
                    //         'currencyConversionId'     => $request->currencyConversionId,
                    //         'invoiceNo'             => $AccountLedger->ledgerCode,
                    //         'referenceNo'             => $AccountLedger->narration,
                    //         'BillAmount'              => $branch['openingBalance'],
                    //         'invoiceDate'              => $request->activeFinancialYear_fromDate,
                    //         'costCentreId'             => 1,
                    //         'exchangeRate'             => $request->exchangeRate,
                    //         'exchangeDate'             => $request->exchangeDate,
                    //         'branchId'              => $branch['branchId'],
                    //         'CreatedUser'              => $request->ModifiedUser,
                    //     ]);
                    // }
                }
            }



            if ($request->has('document') && is_array($request->input('document'))) {


                // $deletedCount = LedgerDocuments::where('ledgerId', $AccountLedger->ledgerId)->delete();

                $uploadedFiles = [];
                if ($request->hasFile('documents')) {
                    $files = $request->file('documents');
                    $uploadedFiles = is_array($files) ? array_values($files) : [$files];
                }
                $fileIndex = 0;

                foreach ($request->input('document') as $index => $docData) {
                    $docName = $docData['document_name'] ?? 'Document ' . ($index + 1);
                    $branchId = $docData['branchId'] ?? $request->branchId ?? null;
                    $hasNewFile = ($docData['hasNewFile'] ?? '0') === '1';

                    $filePath = null;

                    if ($hasNewFile && isset($uploadedFiles[$fileIndex]) && $uploadedFiles[$fileIndex]->isValid()) {
                        $file = $uploadedFiles[$fileIndex];
                        $filename = time() . '_' . $file->getClientOriginalName();
                        $filePath = $file->storeAs('documents', $filename, 'public');
                        $fileIndex++;
                    } else {
                        $filePath = !empty($docData['fileName']) ? $docData['fileName'] : null;
                    }

                    // if (!empty($docName) || !empty($filePath)) {
                    //     LedgerDocuments::create([
                    //         'ledgerId'      => $AccountLedger->ledgerId,
                    //         'document_name' => $docName,
                    //         'file'          => $filePath,
                    //         'branchId'      => $branchId,
                    //         'createdUser'   => $request->ModifiedUser ?? null,
                    //         'createdDate'   => now('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    //     ]);
                    // }
                }
            } elseif ($request->hasFile('document')) {
                // LedgerDocuments::where('ledgerId', $AccountLedger->ledgerId)->delete();
                $uploadedFiles = $request->file('document');
                if (!is_array($uploadedFiles)) {
                    $uploadedFiles = [$uploadedFiles];
                }
                // foreach ($uploadedFiles as $index => $file) {
                //     if (!$file->isValid()) continue;
                //     $filename = time() . '_' . $file->getClientOriginalName();
                //     $filePath = $file->storeAs('documents', $filename, 'public');
                //     LedgerDocuments::create([
                //         'ledgerId'      => $AccountLedger->ledgerId,
                //         'document_name' => $file->getClientOriginalName(),
                //         'file'          => $filePath,
                //         'branchId'      => $request->branchId ?? null,
                //         'createdUser'   => $request->ModifiedUser ?? null,
                //         'createdDate'   => now('Asia/Kolkata')->format('Y-m-d H:i:s'),
                //     ]);
                // }
            }


            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'AccountLedger Updated Successfully'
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
     * Delete AccountLedger
     */
    public function destroy($id)
    {
        $AccountLedger = AccountLedger::find($id);

        if (!$AccountLedger) {
            return response()->json([
                'status' => 404,
                'error' => true,
                'message' => 'AccountLedger not found',
            ], 404);
        }

        DB::beginTransaction();
        try {
            DB::select('SELECT delete_ledger_posting_for_paymentVoucher(?, ?)', [
                'Opening Balance', // voucherType
                $id // voucherNo
            ]);

            DB::select('SELECT delete_partybalance(?, ?)', [
                'Opening Balance', // voucherType
                $id // voucherNo
            ]);

            // ShippingAddress::where('ledgerId', $id)->delete();
            // $ledgerDocs = LedgerDocuments::where('ledgerId', $id)->get();
            // foreach ($ledgerDocs as $doc) {
            //     if (Storage::exists($doc->file)) {
            //         Storage::delete($doc->file);
            //     }
            // }
            // LedgerDocuments::where('ledgerId', $id)->delete();
            $AccountLedger->delete();
            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'AccountLedger deleted successfully',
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

    public function getLedgerBalance(Request $request)
    {
        $ledgerId = $request->input('ledgerId');
        $branchId = $request->input('branchId');
        $currencyId = $request->input('currencyId');

        // Call PostgreSQL function
        $result = DB::select("
            SELECT * FROM get_current_ledger_balance(?, ?, ?)
        ", [$ledgerId, $branchId, $currencyId]);

        return response()->json([
            'status' => 200,
            'error' => false,
            'message' => 'Ledger Balance',
            'data' => $result[0] ?? null
        ]);
    }

    public function AccountledgerDetailedReport(Request $request)
    {
        $result = DB::select('SELECT * FROM public.accountledger_detailed_report(?, ?, ?, ?, ?, ?, ?)', [
            $request->fromDate,
            $request->toDate,
            (int) $request->branchId,
            (int) $request->ledgerId,
            (int) $request->currencyId,
            (bool) $request->isShowOpeningBalance,
            $request->costCentreId ?? 'All'
        ]);

        return response()->json([
            'status'  => 200,
            'error'   => false,
            'message' => 'Account Ledger Report Retrieved Successfully',
            'data'    => $result,
        ]);
    }








    public function storedefaultdata()
    {
        DB::beginTransaction();
        try {

            $data = [
                ['ledgerId' => 1, 'ledgerName' => 'Cash', 'groupId' => 8, 'ledgerCode' => 1, 'default' => true],
                ['ledgerId' => 2, 'ledgerName' => 'Vat payable', 'groupId' => 10, 'ledgerCode' => 2, 'default' => true],
                ['ledgerId' => 3, 'ledgerName' => 'Vat Refundable', 'groupId' => 9, 'ledgerCode' => 3, 'default' => true],
                ['ledgerId' => 4, 'ledgerName' => 'P D C Payable', 'groupId' => 41, 'ledgerCode' => 4, 'default' => true],
                ['ledgerId' => 5, 'ledgerName' => 'P D C Receivable', 'groupId' => 42, 'ledgerCode' => 5, 'default' => true],
                ['ledgerId' => 6, 'ledgerName' => 'Purchase Account', 'groupId' => 23, 'ledgerCode' => 6, 'default' => true],
                ['ledgerId' => 7, 'ledgerName' => 'Sales Account', 'groupId' => 25, 'ledgerCode' => 7, 'default' => true],
                ['ledgerId' => 8, 'ledgerName' => 'Interest Receivable', 'groupId' => 9, 'ledgerCode' => 8, 'default' => true],
                ['ledgerId' => 9, 'ledgerName' => 'Interest Payable', 'groupId' => 10, 'ledgerCode' => 9, 'default' => true],
                ['ledgerId' => 10, 'ledgerName' => 'Salary', 'groupId' => 16, 'ledgerCode' => 10, 'default' => true],
                ['ledgerId' => 11, 'ledgerName' => 'Rent', 'groupId' => 16, 'ledgerCode' => 11, 'default' => true],
                ['ledgerId' => 12, 'ledgerName' => 'Advertisement', 'groupId' => 16, 'ledgerCode' => 12, 'default' => true],
                ['ledgerId' => 13, 'ledgerName' => 'Transportation', 'groupId' => 12, 'ledgerCode' => 13, 'default' => true],
                ['ledgerId' => 14, 'ledgerName' => 'Wages', 'groupId' => 12, 'ledgerCode' => 14, 'default' => true],
                ['ledgerId' => 15, 'ledgerName' => 'Loading and Unloading', 'groupId' => 12, 'ledgerCode' => 15, 'default' => true],
                ['ledgerId' => 16, 'ledgerName' => 'Bank Charges', 'groupId' => 16, 'ledgerCode' => 16, 'default' => true],
                ['ledgerId' => 17, 'ledgerName' => 'Interest Paid', 'groupId' => 16, 'ledgerCode' => 17, 'default' => true],
                ['ledgerId' => 18, 'ledgerName' => 'Interest Received', 'groupId' => 17, 'ledgerCode' => 18, 'default' => true],
                ['ledgerId' => 19, 'ledgerName' => 'Discount Allowed', 'groupId' => 16, 'ledgerCode' => 19, 'default' => true],
                ['ledgerId' => 20, 'ledgerName' => 'Discount Received', 'groupId' => 17, 'ledgerCode' => 20, 'default' => true],
                ['ledgerId' => 21, 'ledgerName' => 'Forex Gain/Loss', 'groupId' => 16, 'ledgerCode' => 21, 'default' => true],
                ['ledgerId' => 22, 'ledgerName' => 'Advance Payment', 'groupId' => 9, 'ledgerCode' => 22, 'default' => true],
                ['ledgerId' => 23, 'ledgerName' => 'Excise Duty', 'groupId' => 12, 'ledgerCode' => 23, 'default' => true],
                ['ledgerId' => 27, 'ledgerName' => 'Service Account', 'groupId' => 25, 'ledgerCode' => 27, 'default' => true],
                ['ledgerId' => 28, 'ledgerName' => 'Tailoring Income', 'groupId' => 13, 'ledgerCode' => 28, 'default' => true],
                ['ledgerId' => 29, 'ledgerName' => 'Round Off', 'groupId' => 13, 'ledgerCode' => 29, 'default' => true],
            ];

            AccountLedger::insert($data);

            DB::commit();

            return response()->json([
                'status' => 201,
                'error' => false,
                'message' => 'Default Account Ledgers Added successfully'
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

    // address book report
    public function addressBookReport(Request $request)
    {
        try {
            $request->validate([
                'branchId' => 'required',
                'groupId'  => 'required|integer',
                'name'     => 'nullable|string',
                'address'  => 'nullable|string',
                'phoneno'  => 'nullable|string',
                'email'    => 'nullable|string',
            ]);

            $rows = DB::select(
                'SELECT * FROM addressbookfill(?,?,?,?,?,?)',
                [
                    $request->branchId,
                    $request->groupId,
                    $request->name ?? '',
                    $request->address ?? '',
                    $request->phoneno ?? '',
                    $request->email ?? '',
                ]
            );

            foreach ($rows as $row) {
                $row->data = json_decode($row->data, true);
            }

            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => $rows
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function DetailedLedgerReport(Request $request)
    {
        try {
            $branchId     = $request->branchId;
            $currencyId   = $request->currencyId;
            $fromDate     = $request->fromDate;
            $toDate       = $request->toDate;
            $ledgerId     = $request->ledgerId;
            $ledgerName   = $request->ledgerName ?? '';
            $data = DB::select(
                'SELECT * FROM public."transaction_book_detailed"(?, ?, ?, ?, ?, ?)',
                [
                    $branchId,
                    $currencyId,
                    $fromDate,
                    $toDate,
                    $ledgerId,
                    $ledgerName
                ]
            );

            return response()->json([
                'status' => 200,
                'errors' => false,
                'data' => $data,
                'message' => 'Detailed Ledger Report Data Fetched successfully',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function DayBook(Request $request)
    {
        try {
            $fromDate    = $request->fromDate;
            $toDate      = $request->toDate;
            $branchId    = $request->branchId;
            $currencyId  = $request->currencyId;
            $isCondensed = $request->isCondensed;
            $ledgerName  = $request->ledgerName ?? '';
            $data = DB::select(
                'SELECT * FROM "day_book"(?, ?, ?, ?, ?, ?)',
                [
                    $fromDate,
                    $toDate,
                    $branchId,
                    $currencyId,
                    $isCondensed,
                    $ledgerName
                ]
            );
            return response()->json([
                'status' => 200,
                'errors' => false,
                'data' => $data,
                'message' => ' Day Book Report Data Fetched successfully',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage(),
            ]);
        }
    }


    public function generateLedgerCode(Request $request)
    {
        try {
            DB::beginTransaction();

            $result = DB::selectOne(
                'SELECT generate_ledger_code(?, ?) AS ledger_code',
                [
                    $request->groupId,
                    $request->branchId
                ]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'errors' => false,
                'data' => $result->ledger_code,
                'message' => ' LedgerCode Generated Successfully',
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage(),
            ]);
        }
    }
    public function ProfitAndLossReport(Request $request)
    {
        try {
            $fromDate   = $request->input('from_date');
            $toDate     = $request->input('to_date');
            $branchId   = (int) $request->input('branch_id');
            $currencyId = (int) $request->input('currency_id');

            $rows = DB::select(
                'SELECT * FROM public.profit_and_loss_analysis(?, ?, ?, ?)',
                [
                    $fromDate,
                    $toDate,
                    $branchId,
                    $currencyId
                ]
            );

            /* Group data by particular */
            $groupedData = collect($rows)
                ->groupBy('particular')
                ->map(function ($items) {
                    return $items->map(function ($row) {
                        return [
                            'groupid'   => $row->groupid,
                            'groupname' => $row->groupname,
                            'debit'     => $row->debit,
                            'credit'    => $row->credit,
                        ];
                    })->values();
                });

            return response()->json([
                'status'  => 200,
                'errors'  => false,
                'data'    => $groupedData,
                'message' => 'Profit And Loss Report Data Fetched successfully',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 500,
                'errors'  => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    public function ProfitAndLossDetailedReport(Request $request)
    {
        try {
            $fromDate   = $request->from_date;
            $toDate     = $request->to_date;
            $branchId   = (int) $request->branch_id;
            $currencyId = (int) $request->currency_id;

            $rows = DB::select(
                'SELECT * FROM public.profit_and_loss_analysis_detailed(?, ?, ?, ?)',
                [
                    $fromDate,
                    $toDate,
                    $branchId,
                    $currencyId
                ]
            );

            if (empty($rows)) {
                return response()->json([
                    'status'  => 204,
                    'errors'  => false,
                    'message' => 'No data found for selected period',
                    'data'    => []
                ], 200);
            }

            /*
        |--------------------------------------------------------------------------
        | Group rows by Particular (Purchase, Sales, etc.)
        |--------------------------------------------------------------------------
        */
            $grouped = [];

            foreach ($rows as $row) {
                $grouped[$row->particular][] = [
                    'ledger_id'   => $row->ledger_id,
                    'ledger_name' => $row->ledger_name,
                    'balance'     => (float) $row->balance
                ];
            }

            return response()->json([
                'status'  => 200,
                'errors'  => false,
                'data'    => $grouped,
                'message' => 'Profit And Loss Detailed Report Data Fetched successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 500,
                'errors'  => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    public function TrailBalance(Request $request)
    {
        try {
            // dd($request);
            $rows = DB::select(
                'SELECT * FROM public."profit_and_loss_analysis_detailed_by_groupid_for_trial_balance"( ?, ?, ?, ?, ?, ?, ?)',
                [
                    $request->fromDate,
                    $request->toDate,
                    $request->branchId,
                    $request->groupId ?? 0,
                    $request->currencyId,
                    $request->ledgerName ?? '',
                    $request->reportType ?? 'Detailed'
                ]
            );

            if (empty($rows)) {
                return response()->json([
                    'status'  => 204,
                    'error'   => false,
                    'message' => 'No data found',
                    'data'    => []
                ]);
            }

            $collection = collect($rows);

            /* ================= GROUP WISE ================= */

            $groupWise = $collection
                ->groupBy('groupId')
                ->map(function ($items) {

                    $groupDebit  = $items->sum(fn($row) => (float) ($row->Debit ?? 0));
                    $groupCredit = $items->sum(fn($row) => (float) ($row->Credit ?? 0));

                    return [
                        'groupId'     => (int) $items->first()->groupId,
                        'groupName'   => $items->first()->groupName,

                        'groupDebit'  => $groupDebit,
                        'groupCredit' => $groupCredit,

                        'ledgers' => $items->map(function ($row) {
                            return [
                                'ledgerId'   => (int) $row->ledgerId,
                                'ledgerName' => $row->ledgerName,
                                'Opening'    => $row->Opening ?? "0",
                                'Debit'      => (float) ($row->Debit ?? 0),
                                'Credit'     => (float) ($row->Credit ?? 0),
                            ];
                        })->values()
                    ];
                })
                ->values();

            /* ================= GRAND TOTAL ================= */

            $grandDebit  = $collection->sum(fn($row) => (float) ($row->Debit ?? 0));
            $grandCredit = $collection->sum(fn($row) => (float) ($row->Credit ?? 0));

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Trial Balance group-wise list fetched successfully',

                'grandTotal' => [
                    'Debit'  => $grandDebit,
                    'Credit' => $grandCredit
                ],

                'data' => $groupWise
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function BalanceSheet(Request $request)
    {
        try {
            $toDate = $request->toDate;
            $branchId = $request->branchId;
            $currencyId = $request->currencyId;
            $data = DB::select(
                'SELECT * FROM public."balance_sheet"( ?, ?, ?)',
                [

                    $toDate,
                    $branchId,

                    $currencyId,

                ]
            );
            if (empty($data)) {
                return response()->json([
                    'status'  => 204,
                    'error'   => false,
                    'message' => 'No data found for selected period',
                    'data'    => []
                ], 200);
            }
            return response()->json([
                'status' => 200,
                'errors' => false,
                'data' => $data,
                'message' => '  Balance Sheet Report Data Fetched successfully',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage(),
            ]);
        }
    }
    public function Detailed(Request $request)
    {
        try {
            $toDate     = $request->toDate;
            $branchId   = $request->branchId;
            $currencyId = $request->currencyId;
            $groupId    = $request->group_id;
            $isAsset    = $request->is_asset;

            $data = DB::select(
                'SELECT * FROM public."balance_sheet_detailed"(?, ?, ?, ?, ?)',
                [
                    $toDate,
                    $branchId,
                    $currencyId,
                    $groupId,
                    $isAsset
                ]
            );

            if (empty($data)) {
                return response()->json([
                    'status'  => 204,
                    'error'   => false,
                    'message' => 'No data found for selected period',
                    'data'    => []
                ], 200);
            }

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'data'    => $data,
                'message' => 'Balance Sheet Detailed Report Data fetched successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function openingStockValueFIFO(Request $request)
    {
        try {
            $date       = $request->date;
            $fromDate   = $request->from_date;
            $branchId   = $request->branch_id;
            $currencyId = $request->currency_id;

            $data = DB::select(
                'SELECT * FROM public."stock_value_on_date_by_fifo_for_opening_stock_for_balancesheet"(?, ?, ?, ?)',
                [
                    $date,
                    $branchId,
                    $currencyId,
                    $fromDate
                ]
            );

            if (empty($data)) {
                return response()->json([
                    'status'  => 200,
                    'error'   => false,
                    'message' => 'No opening stock found',
                    'data'    => []
                ]);
            }

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Opening stock value Fetched successfully',
                'data'    => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function upToDate(Request $request)
    {


        try {
            $date       = $request->date;
            $branchId   = $request->branch_id;
            $currencyId = $request->currency_id;

            $data = DB::select(
                'SELECT * FROM public."profit_and_loss_analysis_up_to_date"(?, ?, ?)',
                [
                    $date,
                    $branchId,
                    $currencyId
                ]
            );

            return response()->json([
                'status'  => true,
                'message' => empty($data)
                    ? 'No Profit & Loss data found'
                    : 'Profit & Loss data fetched successfully',
                'data'    => $data
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to fetch Profit & Loss data',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function openingStockFIFO(Request $request)
    {


        try {
            $date        = $request->date;
            $branchId    = $request->branch_id;
            $currencyId  = $request->currency_id;
            $fromDate    = $request->from_date;

            $data = DB::select(
                'SELECT * FROM public."bk_stock_value_on_date_by_fifo_for_opening_stock"(?, ?, ?,?)',
                [
                    $date,
                    $branchId,
                    $currencyId,
                    $fromDate
                ]
            );

            return response()->json([
                'status'  => true,
                'message' => empty($data)
                    ? 'Opening stock FIFO data not found'
                    : 'Opening stock FIFO data fetched successfully',
                'data'    => $data
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to fetch Profit & Loss data',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
    public function CashFlow(Request $request)
    {


        try {
            $branchId    = $request->branch_id;
            $currencyId  = $request->currency_id;
            $fromDate    = $request->from_date;
            $ToDate        = $request->to_date;
            $FilterBy        = $request->filter_by;
            $Month        = $request->month;
            $Year        = $request->year;
            $GroupId        = $request->group_id;
            $LedgerId        = $request->ledger_id;


            $data = DB::select(
                'SELECT * FROM cash_flow_summery(?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $branchId,
                    $currencyId,
                    $fromDate,
                    $ToDate,
                    $FilterBy,
                    $Month,
                    $Year,
                    $GroupId,
                    $LedgerId,
                ]
            );

            return response()->json([
                'status'  => true,
                'message' => empty($data)
                    ? 'No cash flow data found'
                    : 'Cash flow data fetched successfully',
                'data'    => $data
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to fetch  data',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
    public function fundFlow(Request $request)
    {
        try {

            $fromDate   = $request->from_date;
            $toDate     = $request->to_date;
            $branchId   = (int) $request->branch_id;
            $currencyId = (int) $request->currency_id;

            $data = DB::select(
                'SELECT * FROM public."fund_flow"(?, ?, ?, ?)',
                [
                    $fromDate,
                    $toDate,
                    $branchId,
                    $currencyId
                ]
            );

            return response()->json([
                'status'  => true,
                'message' => empty($data)
                    ? 'No Fund Flow data found'
                    : 'Fund Flow data fetched successfully',
                'data'    => $data
            ], 200);
        } catch (\Throwable $e) {

            return response()->json([
                'status'  => false,
                'message' => 'Failed to fetch fund flow data',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
    public function fundFlowDetailed(Request $request)
    {
        try {

            $fromDate   = $request->from_date;
            $toDate     = $request->to_date;
            $branchId   = (int) $request->branch_id;
            $currencyId = (int) $request->currency_id;
            $groupId   = $request->group_id;
            $isAsset = $request->is_asset;

            $data = DB::select(
                'SELECT * FROM public."fund_flow_detailed"(?, ?, ?, ?,? ,?)',
                [
                    $fromDate,
                    $toDate,
                    $branchId,
                    $currencyId,
                    $groupId,
                    $isAsset
                ]
            );

            return response()->json([
                'status'  => true,
                'message' => empty($data)
                    ? 'No Fund Flow Detialed data found'
                    : 'Fund Flow Detialed data fetched successfully',
                'data'    => $data
            ], 200);
        } catch (\Throwable $e) {

            return response()->json([
                'status'  => false,
                'message' => 'Failed to fetch fund flow data',
                'error'   => $e->getMessage()
            ], 500);
        }
    }





    public function AccountLedgerViewAllByCondition(Request $request)
    {
        try {
            $branchId   = $request->branch_id;
            $groupId   = $request->group_id;
            $startText = $request->start_text;

            $data = DB::select(
                'SELECT * FROM public."account_ledger_view_all_by_condition"(?, ?, ?)',
                [
                    $branchId,
                    $groupId,
                    $startText
                ]
            );

            return response()->json([
                'status'  => true,
                'message' => empty($data)
                    ? 'No account ledgers data found'
                    : 'account ledgers data fetched successfully',
                'data'    => $data
            ], 200);
        } catch (\Throwable $e) {

            return response()->json([
                'status'  => false,
                'message' => 'Failed to fetch account ledgers',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function payable(Request $request)
    {
        try {
            $ageingDate = $request->ageingDate;
            $optional   = false;
            $branchId   = $request->branchId;
            $status     = $request->status;
            $ledgerId   = $request->ledgerId;
            $currencyId = $request->currencyId;
            $ledgerBy   = $request->ledgerBy;
            $ledgerName = $request->ledgerName ?? '';

            $data = DB::select(
                'SELECT * FROM public."ageing_report_fill_by_payable"(?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $ageingDate,
                    $optional,
                    $branchId,
                    $status,
                    $ledgerId,
                    $currencyId,
                    $ledgerBy,
                    $ledgerName
                ]
            );

            return response()->json([
                'status'  => true,
                'message' => empty($data)
                    ? 'No  data found'
                    : 'Ageing payable data fetched successfully',
                'data'    => $data
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to fetch account ledgers',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
    public function receivable(Request $request)
    {
        try {
            $ageingDate = $request->ageingDate ?: now()->toDateString();
            $branchId   = $request->branchId   ? (int) $request->branchId   : null;
            $status     = $request->status     ?: null;
            $ledgerId   = $request->ledgerId   ? (int) $request->ledgerId   : null;
            $currencyId = $request->currencyId ? (int) $request->currencyId : null;
            $ledgerBy   = $request->ledgerBy   ? (int) $request->ledgerBy   : null;
            $salesmanId = $request->salesmanId ?: null;
            $ledgerName = $request->ledgerName ?: null;

            $data = DB::select(
                'SELECT * FROM public."ageing_report_fill_by_receivable"(?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $ageingDate,
                    $branchId,
                    $status,
                    $ledgerId,
                    $currencyId,
                    $ledgerBy,
                    $salesmanId,
                    $ledgerName
                ]
            );

            return response()->json([
                'status'  => true,
                'message' => empty($data) ? 'No data found' : 'Ageing receivable data fetched successfully',
                'data'    => $data
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to fetch ageing report',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function accountLedgerReport(Request $request)
    {
        try {
            $fromDate   = $request->input('fromDate');
            $toDate     = $request->input('toDate');
            $branchId   = $request->input('branchId');
            $currencyId = $request->input('currencyId');
            $ledgerName = $request->input('ledgerName', '');
            $ledgerReport = DB::select(
                'SELECT * FROM public."account_ledger_report_fill"(?, ?, ?, ?, ?)',
                [$fromDate, $toDate, $branchId, $currencyId, $ledgerName]
            );
            return response()->json([
                'status' => true,
                'message' => 'Ledger report fetched successfully',
                'data' => $ledgerReport,
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
