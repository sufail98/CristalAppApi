<?php

namespace App\Http\Controllers;

use App\Models\FeedMaster;
use App\Models\FeedMasterFiles;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;



class FeedMasterController extends Controller
{
    public function index(Request $request)
    {
        try {

            $branchId = $request->branchId;
            $userId   = $request->userId;

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_feedmaster(?, ?)',
                [$branchId, $userId]
            );

            $baseUrl = url('uploads/feedmaster');

            $data = collect($result)->map(function ($item) use ($baseUrl) {

                // Decode StandardId
                $item->StandardId = !empty($item->StandardId)
                    ? json_decode($item->StandardId, true)
                    : [];

                // Decode Images
                $images = !empty($item->Images)
                    ? json_decode($item->Images, true)
                    : [];

                // Convert to full URLs
                $item->Image = is_array($images)
                    ? array_map(function ($img) use ($baseUrl) {
                        return !empty($img)
                            ? $baseUrl . '/' . ltrim($img, '/')
                            : null;
                    }, $images)
                    : [];

                unset($item->Images);

                return $item;
            });

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $data->values()
            ]);
        } catch (\Throwable $e) {

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ]);
        }
    }



    public function show($id)
    {
        try {

            // 🔹 Get FeedMaster
            $feedResult = DB::select(
                'SELECT * FROM public.get_feedmaster_byid(?)',
                [$id]
            );

            if (empty($feedResult)) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'Feed not found'
                ], 404);
            }

            $feed = (array) $feedResult[0];

            // 🔹 Get Files
            $filesResult = DB::select(
                'SELECT * FROM public.get_feedmasterfiles_byfeedid(?)',
                [$id]
            );

            // Convert image path to full URL
            $feed['files'] = array_map(function ($file) {
                return url($file->Image);   // Converts to full path
            }, $filesResult);

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $feed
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

            // ==========================================
            // LOCK table and get max id safely
            // ==========================================

            $feedId = (FeedMaster::max('feedId') ?? 0) + 1;

            // ==========================================
            // Decode Standard JSON
            // ==========================================
            $standardData = [];

            if (!empty($request->StandardId)) {

                $decoded = is_array($request->StandardId)
                    ? $request->StandardId
                    : json_decode($request->StandardId, true);

                if (is_array($decoded)) {
                    foreach ($decoded as $item) {
                        $standardData[] = [
                            'StandardId' => $item['StandardId'] ?? null,
                            'DivisionId' => $item['DivisionId'] ?? null
                        ];
                    }
                }
            }

            $standardJson = json_encode($standardData);

            // ==========================================
            // Insert Master
            // ==========================================
            DB::select(
                'SELECT public.insert_feedmaster(?, ?, ?, ?, ?, ?, ?, ?,?,?)',
                [
                    $feedId,
                    $request->feedText,
                    $request->feedTarget,
                    $standardJson,
                    $request->userId,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $request->CreatedUser,
                    $request->AccYear,
                    $request->videoUrl
                ]
            );

            // ==========================================
            // Insert Files
            // ==========================================
            if ($request->hasFile('FeedMasterFiles')) {

                foreach ($request->file('FeedMasterFiles') as $file) {


                    $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

                    $filePath = $file->storeAs('feed', $fileName, 'public');

                    $imagePath = 'storage/' . $filePath;

                    DB::select(
                        'SELECT public.insert_feedmasterfiles(?, ?, ?, ?, ?, ?, ?, ?)',
                        [
                            (FeedMasterFiles::max('FileId') ?? 0) + 1,


                            $feedId,
                            $imagePath,
                            $request->branchId,
                            now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                            $request->CreatedUser,
                            null,
                            null
                        ]
                    );
                }
            }

            DB::commit();

            return response()->json([
                'status'  => 201,
                'error'   => false,
                'message' => 'Feed Created Successfully',
            ], 201);
        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }



    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {

            $now = now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');

            // ==========================
            // Check Feed Exists
            // ==========================
            $master = DB::table('tbl_FeedMaster')
                ->where('feedId', $id)
                ->first();

            if (!$master) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'Feed Not Found',
                ], 404);
            }

            // ==========================
            // Decode Standard JSON
            // ==========================
            $standardData = [];

            if (!empty($request->StandardId)) {

                $decoded = is_array($request->StandardId)
                    ? $request->StandardId
                    : json_decode($request->StandardId, true);

                if (is_array($decoded)) {
                    foreach ($decoded as $item) {
                        $standardData[] = [
                            'StandardId' => $item['StandardId'] ?? null,
                            'DivisionId' => $item['DivisionId'] ?? null
                        ];
                    }
                }
            }

            $standardJson = json_encode($standardData);

            // ==========================
            // Update Master (NO AccYear)
            // ==========================
            DB::select(
                'SELECT public.update_feedmaster(?, ?, ?, ?, ?, ?, ?, ?,?, ?)',
                [
                    $id,
                    $request->feedText,
                    $request->feedTarget,
                    $standardJson,
                    $request->userId,
                    $request->branchId,
                    $now,
                    $request->ModifiedUser,
                    $request->AccYear,
                    $request->videoUrl
                ]
            );

            // ==========================
            // Replace Images If New Uploaded
            // ==========================
            if ($request->hasFile('FeedMasterFiles')) {

                // 1️⃣ Get Old Files
                $oldFiles = DB::select(
                    'SELECT * FROM public.get_feedmasterfiles_byfeedid(?)',
                    [$id]
                );

                // 2️⃣ Delete DB Records
                DB::select(
                    'SELECT public.delete_feedmasterfiles_by_feedid(?)',
                    [$id]
                );

                // 3️⃣ Delete Physical Files
                foreach ($oldFiles as $file) {

                    if (!empty($file->Image)) {

                        $storagePath = str_replace('storage/', '', $file->Image);

                        if (Storage::disk('public')->exists($storagePath)) {
                            Storage::disk('public')->delete($storagePath);
                        }
                    }
                }

                // 4️⃣ Insert New Files
                foreach ($request->file('FeedMasterFiles') as $file) {

                    if ($file->isValid()) {

                        $FileId = (FeedMasterFiles::max('FileId') ?? 0) + 1;

                        $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

                        $filePath = $file->storeAs('feed', $fileName, 'public');

                        $imagePath = 'storage/' . $filePath;

                        DB::select(
                            'SELECT public.insert_feedmasterfiles(?, ?, ?, ?, ?, ?, ?, ?)',
                            [
                                $FileId,
                                $id,
                                $imagePath,
                                $request->branchId,
                                $master->CreatedDate,
                                $master->CreatedUser,
                                $now,
                                $request->ModifiedUser
                            ]
                        );
                    }
                }
            }

            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Feed Updated Successfully',
            ]);
        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }




    public function destroy($id)
    {
        DB::beginTransaction();

        try {

            // ==========================
            // Check Feed Exists
            // ==========================
            $master = DB::table('tbl_FeedMaster')
                ->where('feedId', $id)
                ->first();

            if (!$master) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'Feed Not Found',
                ], 404);
            }

            // ==========================
            // Get All Files
            // ==========================
            $files = DB::select(
                'SELECT * FROM public.get_feedmasterfiles_byfeedid(?)',
                [$id]
            );

            // ==========================
            // Delete Physical Files
            // ==========================
            foreach ($files as $file) {

                if (!empty($file->Image)) {

                    // Remove "storage/" from DB path
                    $storagePath = str_replace('storage/', '', $file->Image);

                    if (Storage::disk('public')->exists($storagePath)) {
                        Storage::disk('public')->delete($storagePath);
                    }
                }
            }

            // ==========================
            // Delete Files Records
            // ==========================
            DB::statement(
                'SELECT public.delete_feedmasterfiles_by_feedid(?)',
                [$id]
            );

            // ==========================
            // Delete Master Record
            // ==========================
            DB::statement(
                'SELECT public.delete_feedmaster(?)',
                [$id]
            );

            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Feed Deleted Successfully',
            ]);
        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function feedReport(Request $request)
    {
        $standardId   = $request->input('standardId') ?? $request->input('StandardId');
        $divisionId   = $request->input('divisionId') ?? $request->input('DivisionId');
        $fromDateTime = $request->input('fromDateTime') ?? $request->input('FromDateTime');

        $admissionNo  = $request->input('admissionNo')
            ?? $request->input('AdmissionNo')
            ?? $request->input('admNo');

        $branchId = $request->input('branchId');

        $page    = (int) $request->input('page', 1);
        $perPage = (int) $request->input('per_page', 10);
        $offset  = ($page - 1) * $perPage;

        try {

            $fnParams = [
                'standardId'   => $standardId,
                'divisionId'   => $divisionId,
                'fromDateTime' => $fromDateTime,
                'branchId'     => $branchId,
                'limit'        => $perPage,
                'offset'       => $offset,
                'admissionNo'  => $admissionNo,
            ];

            $result = DB::select(
                'SELECT * FROM public.get_feed_report_with_files(?::jsonb)',
                [json_encode($fnParams)]
            );

            $totalResult = DB::selectOne(
                'SELECT public.get_feed_report_with_files_count(?::jsonb) as total',
                [json_encode($fnParams)]
            );

            $total = $totalResult->total ?? 0;

            $result = collect($result)->map(function ($item) {

                $item->StandardId = $item->StandardId ? json_decode($item->StandardId, true) : [];

                $item->Files = $item->Files
                    ? collect(json_decode($item->Files, true))->map(function ($file) {
                        $file['Image'] = !empty($file['Image']) ? url($file['Image']) : null;
                        return $file;
                    })->toArray()
                    : [];

                $item->Image = $item->Image
                    ? collect(json_decode($item->Image, true))->map(function ($img) {
                        return !empty($img) ? url($img) : null;
                    })->filter()->values()->toArray()
                    : [];

                $item->Subjects = $item->Subjects ? json_decode($item->Subjects, true) : [];

                $item->IsLiked = filter_var($item->IsLiked, FILTER_VALIDATE_BOOLEAN);

                if ($item->CreatedDate) {
                    $dt = \Carbon\Carbon::parse($item->CreatedDate);
                    $item->CreatedDateFormatted = $dt->format('d-m-Y');
                    $item->CreatedTime = $dt->format('h:i A');
                }

                if ($item->ModifiedDate) {
                    $dt = \Carbon\Carbon::parse($item->ModifiedDate);
                    $item->ModifiedDateFormatted = $dt->format('d-m-Y');
                    $item->ModifiedTime = $dt->format('h:i A');
                }

                return $item;
            });

            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => $result,
                'pagination' => [
                    'total' => $total,
                    'per_page' => $perPage,
                    'current_page' => $page,
                    'last_page' => ceil($total / $perPage),
                    'from' => $total ? $offset + 1 : null,
                    'to' => $offset + count($result),
                ],
                'message' => 'Feed master report fetched successfully'
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ]);
        }
    }


    public function setAction(Request $request)
    {
        $data = $request->validate([
            'admission_id' => ['required', 'integer'],
            'feed_id'      => ['required', 'integer'],
            'branch_id'    => ['required', 'integer'],
            'type'         => ['required', Rule::in(['like', 'shared'])],
            'value'        => ['sometimes', 'boolean'], // default true
        ]);

        $value = $data['value'] ?? true;

        try {
            $result = DB::transaction(function () use ($data, $value) {

                $rows = DB::select(
                    'select * from public.fn_set_feed_action(?, ?, ?, ?, ?)',
                    [
                        $data['admission_id'],
                        $data['feed_id'],
                        $data['branch_id'],
                        $data['type'],
                        $value
                    ]
                );

                return $rows[0] ?? null;
            });

            return response()->json([
                'success' => true,
                'data'    => $result,
            ], 200);
        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    public function NoticeDashBoard(Request $request)
    {
        try {

            $accYear = $request->accYear ?? null;
            $userId  = $request->userId ?? null;

            $totalfeedcount = DB::select(
                'SELECT * FROM public.get_total_feed_count(?, ?)',
                [
                    $accYear !== null ? (int)$accYear : null,
                    $userId !== null ? (string)$userId : null
                ]
            );

            $totalclassdiarycount = DB::select(
                'SELECT * FROM public.get_total_classdiary_count(?, ?)',
                [
                    $accYear !== null ? (int)$accYear : null,
                    $userId !== null ? (string)$userId : null
                ]
            );

            $latestfeeds = DB::select(
                'SELECT * FROM public.get_latest_feeds(?, ?)',
                [
                    $accYear !== null ? (int)$accYear : null,
                    $userId !== null ? (string)$userId : null
                ]
            );

            // ✅ FIX: Decode StandardId JSON string
            $latestfeeds = collect($latestfeeds)->map(function ($item) {
                if (isset($item->StandardId) && is_string($item->StandardId)) {
                    $item->StandardId = json_decode($item->StandardId, true);
                }
                return $item;
            })->values();

            $standardwisefeedcount = DB::select(
                'SELECT * FROM public.get_standardwise_feed_count(?, ?)',
                [
                    $accYear !== null ? (int)$accYear : null,
                    $userId !== null ? (string)$userId : null
                ]
            );

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Notice Dashboard details fetched successfully',
                'data'    => [
                    'totalfeeds'            => $totalfeedcount,
                    'totalclassdiarycount'  => $totalclassdiarycount,
                    'latestfeeds'           => $latestfeeds,
                    'standardwisefeedcount' => $standardwisefeedcount
                ]
            ]);
        } catch (\Throwable $e) {

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
