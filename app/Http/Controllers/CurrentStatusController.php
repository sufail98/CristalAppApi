<?php

namespace App\Http\Controllers;

use App\Models\CurrentStatus;
use App\Models\StudentAdmission;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class CurrentStatusController extends Controller
{
    public function index(Request $request)
    {
        try {

            $branchId = $request->input('branchId');
            $userId   = $request->input('userId');

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_currentstatus(?, ?)',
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
    public function show($CSId)
    {
        try {

            $result = DB::select(
                'SELECT * FROM public.get_currentstatus_byid(?)',
                [$CSId]
            );

            if (empty($result)) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'currentstatus not found'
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
            $data = $request->data;

            // ✅ Validate input format
            if (!is_array($data) || count($data) == 0) {
                return response()->json([
                    'status' => 400,
                    'error'  => true,
                    'message' => 'Invalid data format'
                ], 400);
            }

            // ✅ Collect all Admno values
            $admnos = collect($data)->pluck('Admno')->filter()->unique();

            // ✅ Get existing Admno from DB
            $existingAdmnos = StudentAdmission::whereIn('Admno', $admnos)
                ->pluck('Admno')
                ->toArray();

            // ✅ Find missing Admno
            $missingAdmnos = $admnos->diff($existingAdmnos);

            if ($missingAdmnos->isNotEmpty()) {
                return response()->json([
                    'status'  => 400,
                    'error'   => true,
                    'message' => 'Invalid Admno: ' . $missingAdmnos->implode(', ')
                ], 400);
            }

            // ⚠️ Not recommended but keeping your logic
            $nextId = (CurrentStatus::max('CSId') ?? 0) + 1;

            foreach ($data as $item) {

                DB::select(
                    'SELECT public.insert_currentstatus(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    [
                        $nextId++,
                        $item['AccYear'] ?? null,
                        $item['Admno'] ?? null,
                        $item['StandardId'] ?? null,
                        $item['DivisionId'] ?? null,
                        $item['UpdateStatus'] ?? null,
                        $item['UpdateDate'] ?? null,
                        $item['AdmissionStatus'] ?? null,
                        $item['ActiveStatus'] ?? null,
                        $item['ConsessionTypeId'] ?? null,
                        $item['branchId'] ?? null,
                        now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                        $item['CreatedUser'] ?? null
                    ]
                );
            }

            DB::commit();

            return response()->json([
                'status'  => 201,
                'error'   => false,
                'message' => 'CurrentStatus inserted successfully'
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

    public function update(Request $request, $CSId)
    {
        DB::beginTransaction();

        try {
            $Currentstatus = CurrentStatus::find($CSId);

            // ✅ Check record exists
            if (!$Currentstatus) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message' => 'Currentstatus not found',
                ], 404);
            }

            // ✅ Extract data properly
            $item = $request->data[0] ?? null;

            if (!$item) {
                return response()->json([
                    'status' => 400,
                    'error'  => true,
                    'message' => 'Invalid data format'
                ], 400);
            }

            // ✅ Check Admno exists
            if (!empty($item['Admno'])) {
                $exists = StudentAdmission::where('Admno', $item['Admno'])->exists();

                if (!$exists) {
                    return response()->json([
                        'status'  => 400,
                        'error'   => true,
                        'message' => "Admno {$item['Admno']} does not exist"
                    ], 400);
                }
            }

            // ✅ Call function with correct values
            DB::select(
                'SELECT public.update_currentstatus(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $CSId,
                    $item['AccYear'] ?? null,
                    $item['Admno'] ?? null,
                    $item['StandardId'] ?? null,
                    $item['DivisionId'] ?? null,
                    $item['UpdateStatus'] ?? null,
                    $item['UpdateDate'] ?? null,
                    $item['AdmissionStatus'] ?? null,
                    $item['ActiveStatus'] ?? null,
                    $item['ConsessionTypeId'] ?? null,
                    $item['branchId'] ?? null,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $item['CreatedUser'] ?? null
                ]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error'  => false,
                'message' => 'Currentstatus updated successfully',
            ]);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status' => 500,
                'error'  => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $CSId = CurrentStatus::find($id);

            if (empty($CSId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'CurrentStatus not found',
                ], 404);
            }

            DB::select('SELECT delete_currentstatus(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'CurrentStatus deleted successfully',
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

    public function updateCurrentStatus(Request $request)
    {
        DB::beginTransaction();

        try {
            $data = $request->data ?? [$request->all()]; // supports single + bulk

            if (!is_array($data) || count($data) == 0) {
                return response()->json([
                    'status'  => 400,
                    'error'   => true,
                    'message' => 'Invalid data format'
                ], 400);
            }

            $now = now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');

            $results = [];

            foreach ($data as $item) {

                if (empty($item['AccYear']) || empty($item['Admno']) || empty($item['ModifiedUser'])) {
                    throw new \Exception("AccYear, Admno, and ModifiedUser are required for each record");
                }

                $result = DB::selectOne(
                    'SELECT public.update_currentstatus_by_keys(
                        ?, ?, ?, ?, ?, ?, ?, ?::timestamp, ?
                    ) AS action',
                    [
                        $item['AccYear'],
                        $item['Admno'],
                        $item['StandardId'] ?? null,
                        $item['DivisionId'] ?? null,
                        $item['ActiveStatus'] ?? null,
                        $item['ConsessionTypeId'] ?? null,
                        $item['branchId'] ?? null,
                        $now,
                        $item['ModifiedUser']
                    ]
                );

                $results[] = [
                    'AccYear' => $item['AccYear'],
                    'Admno'   => $item['Admno'],
                    'action'  => $result->action
                ];
            }

            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => ' updated successfully',
                //'data'    => $results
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



    public function UpdateCurrentStatusUpdateStatus(Request $request)
    {
        try {

            $jsonData = json_encode($request->data);

            $result = DB::selectOne("
                SELECT public.update_currentstatus_updatestatus(?::jsonb) AS updated_count
            ", [$jsonData]);

            return response()->json([
                'status' => 200,
                'error' => false,
                //'updated_rows' => $result->updated_count
                'message' =>'updated updatestatus'
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ]);
        }
    }

}
