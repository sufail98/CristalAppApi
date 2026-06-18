<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VisitorsRegister;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;



class VisitorsRegisterController extends Controller
{

    public function index(Request $request)
    {
        try {

            $branchId = $request->branchId;
            $userId   = $request->userId;

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : $userId;

            $visitors = DB::select(
                'SELECT * FROM public.get_all_visitors(?, ?)',
                [$branchId, $userId]
            );

            // Convert idProof to full URL
            $visitors = array_map(function ($v) {
                $v = (array) $v;

                if (!empty($v['idProof'])) {
                    $v['idProof'] = url($v['idProof']);
                }

                return $v;
            }, $visitors);

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $visitors,
            ], 200);

        } catch (\Throwable $e) {

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function show($VisitorsId)
    {
        try {
            $visitor = DB::select(
                'SELECT * FROM public.get_visitor_by_id(?)',
                [$VisitorsId]
            );

            if (!$visitor) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'Visitor not found',
                ], 404);
            }

            // Get the first (and only) record
            $visitor = (array) $visitor[0];

            // Convert idProof to full URL if exists
            if (!empty($visitor['idProof'])) {
                $visitor['idProof'] = url($visitor['idProof']); 
                
            }

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $visitor,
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
            // Get next VisitorsId
            $visitorId = (VisitorsRegister::max('VisitorsId') ?? 0) + 1;

            $idproof = null;

            if ($request->hasFile('idProof')) {
                $file = $request->file('idProof');

                // Get file extension
                $extension = $file->getClientOriginalExtension();

                // Sanitize visitor name to create valid filename
                $visitorNameClean = preg_replace('/[^A-Za-z0-9]/', '_', $request->visitorName);

                // File name = visitorName.extension
                $fileName = $visitorNameClean . '.' . $extension;

                // Destination folder = public/storage/visitorsid
                $destinationPath = public_path('storage/visitorsid');

                // Create folder if it doesn't exist
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }

                // Move file
                $file->move($destinationPath, $fileName);

                // Relative path to store in DB
                $idproof = 'storage/visitorsid/' . $fileName;
            }

            // Prepare timestamps
            $inTime = $request->in_time ? date('Y-m-d H:i:s', strtotime($request->in_time)) : null;
            $outTime = $request->out_time ? date('Y-m-d H:i:s', strtotime($request->out_time)) : null;

            // Insert into database
            $result = DB::select(
                'SELECT public.insert_visitor_register(?, ?, ?, ?, ?,?,?,?,?,?,?,?,?)',
                [
                    $visitorId,
                    $request->visitorName,
                    $request->Address,
                    $request->Phone,
                    $idproof,
                    $request->purpose,
                    $request->person_to_meet,
                    $inTime,
                    $outTime,
                    $request->remarks,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $request->CreatedUser,
                    $request->branchId
                ]
            );

            DB::commit();

            return response()->json([
                'status' => 201,
                'error' => false,
                'message' => 'Inserted Successfully',
                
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

    public function update(Request $request, $VisitorsId)
    {
        DB::beginTransaction();

        try {
            // Fetch existing visitor
            $visitor = DB::table('tbl_FO_VisitorsRegister')
                ->where('VisitorsId', $VisitorsId)
                ->first();

            if (!$visitor) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'Visitor not found',
                ], 404);
            }

            // Default idproof to existing value
            $idproof = $visitor->idProof;

            // Handle new file upload if provided
            if ($request->hasFile('idProof')) {
                // Delete existing file if exists
                if ($idproof && file_exists(public_path($idproof))) {
                    unlink(public_path($idproof));
                }

                $file = $request->file('idProof');

                // Get file extension
                $extension = $file->getClientOriginalExtension();

                // Sanitize visitor name for filename
                $visitorNameClean = preg_replace('/[^A-Za-z0-9]/', '_', $request->visitorName ?? $visitor->visitorName);

                // File name = visitorName.extension
                $fileName = $visitorNameClean . '.' . $extension;

                // Folder = public/storage/visitorsid
                $destinationPath = public_path('storage/visitorsid');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }

                // Move file
                $file->move($destinationPath, $fileName);

                // Update path
                $idproof = 'storage/visitorsid/' . $fileName;
            }

            // Prepare timestamps
            $in_time = $request->in_time ? date('Y-m-d H:i:s', strtotime($request->in_time)) : $visitor->in_time;
            $out_time = $request->out_time ? date('Y-m-d H:i:s', strtotime($request->out_time)) : $visitor->out_time;

            $ModifiedDate = now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $ModifiedUser = $request->ModifiedUser ?? $visitor->ModifiedUser;

            // Call PostgreSQL function
            DB::select(
                'SELECT public.update_visitor_register(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $VisitorsId,
                    $request->visitorName ?? $visitor->visitorName,
                    $request->Address ?? $visitor->Address,
                    $request->Phone ?? $visitor->Phone,
                    $idproof,
                    $request->purpose ?? $visitor->purpose,
                    $request->person_to_meet ?? $visitor->person_to_meet,
                    $in_time,
                    $out_time,
                    $request->remarks ?? $visitor->remarks,
                    $ModifiedDate,
                    $ModifiedUser,
                    $request->branchId
                ]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Updated Successfully',
                
            ], 200);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    public function destroy($VisitorsId)
    {
        DB::beginTransaction();
        try {
            // Get existing visitor
            $visitor = DB::table('tbl_FO_VisitorsRegister')
                ->where('VisitorsId', $VisitorsId)
                ->first();

            if (!$visitor) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'Visitor not found',
                ], 404);
            }

            // Delete the idProof file if exists
            if (!empty($visitor->idProof) && file_exists(public_path($visitor->idProof))) {
                unlink(public_path($visitor->idProof));
            }

            // Call PostgreSQL function to delete record
            DB::select('SELECT public.delete_visitor(?)', [$VisitorsId]);

            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Visitor deleted successfully',
            ], 200);

        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function visitorsReport(Request $request)
    {
        try {

            $fromDate = $request->from_date; // format: YYYY-MM-DD
            $toDate   = $request->to_date;

            // ✅ Call PostgreSQL function
            $data = DB::select(
                'SELECT * FROM public.get_visitors_report(?, ?)',
                [
                    $fromDate,
                    $toDate
                ]
            );

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $data
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

   public function FrontOfficeDashboard(Request $request)
    {
        try {

            $date = $request->date ?? date('Y-m-d');
            $userId = $request->userId ?? null;

            // ✅ Visitors
            $visitorstoday = DB::selectOne(
                'SELECT public.today_visitors_count(?, ?) AS count',
                [$date, $userId]
            );

            // ✅ Calls
            $todaycalls = DB::selectOne(
                'SELECT public.today_calls_count(?, ?) AS count',
                [$date, $userId]
            );

            // ✅ Couriers
            $courierspending = DB::selectOne(
                'SELECT public.today_pending_couriers(?, ?) AS count',
                [$date, $userId]
            );

            // ✅ Appointments
            $appointmentstoday = DB::selectOne(
                'SELECT public.today_appointments_count(?, ?) AS count',
                [$date, $userId]
            );

            // ✅ Complaints
            $complaintstoday = DB::selectOne(
                'SELECT public.today_opened_complaints_count(?, ?) AS count',
                [$date, $userId]
            );

            // ✅ Enquiries
            $enquiries = DB::selectOne(
                'SELECT public.today_enquiries_count(?, ?) AS count',
                [$date, $userId]
            );

            // ✅ Converted enquiries
            $converted = DB::selectOne(
                'SELECT public.today_converted_enquiries_count(?, ?) AS count',
                [$date, $userId]
            );

            // ✅ Monthly visitors
            $monthlyVisitors = DB::selectOne(
                'SELECT public.monthly_visitors_count(?, ?) AS count',
                [$date, $userId]
            );

            // ✅ Enquiry breakdown
            $admissionenquiry = DB::selectOne(
                'SELECT * FROM public.today_enquiry_breakdown(?, ?)',
                [$date, $userId]
            );

            // ✅ Recent visitors
            $recentVisitors = DB::select(
                'SELECT * FROM public.recent_visitors(?, ?)',
                [$date, $userId]
            );

            // ✅ Recent admission enquiries
            $recentadmissionEnquiries = DB::select(
                'SELECT * FROM public.recent_admission_enquiries(?, ?)',
                [$date, $userId]
            );

            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => [
                    'visitorstoday'       => (int) ($visitorstoday->count ?? 0),
                    'callstoday'          => (int) ($todaycalls->count ?? 0),
                    'courierspending'     => (int) ($courierspending->count ?? 0),
                    'appointmentstoday'   => (int) ($appointmentstoday->count ?? 0),
                    'complaintstoday'     => (int) ($complaintstoday->count ?? 0),
                    'enquiriestoday'      => (int) ($enquiries->count ?? 0),
                    'converted_enquiries' => (int) ($converted->count ?? 0),
                    'monthly_visitors'    => (int) ($monthlyVisitors->count ?? 0),

                    'enquiry' => [
                        'total'     => (int) ($admissionenquiry->total_enquiries ?? 0),
                        'converted' => (int) ($admissionenquiry->converted ?? 0),
                        'pending'   => (int) ($admissionenquiry->pending ?? 0),
                        'followup'  => (int) ($admissionenquiry->followup ?? 0),
                    ],

                    'recent_visitors' => $recentVisitors,
                    'recentadmissionEnquiries' => $recentadmissionEnquiries
                ]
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
