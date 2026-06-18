<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SchoolCalendar;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SchoolCalendarController extends Controller
{
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {

            
            $imagePath = null;

            if ($request->hasFile('image')) {

                $file = $request->file('image');

                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

                $file->storeAs(
                    'schoolcalendar',
                    $fileName,
                    'public'
                );

                $imagePath = 'schoolcalendar/' . $fileName;
            }

            DB::select(
                'SELECT public.insert_school_calendar(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    (SchoolCalendar::max('eventId') ?? 0) + 1,
                    $request->AccYear,
                    $request->CategoryId,
                    $request->eventDate,
                    $request->eventTitle,
                    $request->eventDescription,
                    $imagePath,
                    $request->StandardIds,
                    $request->isHoliday,
                    $request->isNotificationSent,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $request->CreatedUser
                ]
            );

            DB::commit();

            return response()->json([
                'status'  => 201,
                'error'   => false,
                'message' => 'Inserted Successfully',
                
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

            
            $calendar = SchoolCalendar::where('eventId', $id)->first();

            if (!$calendar) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'Event not found'
                ], 404);
            }

            $imagePath = $calendar->image;

            if ($request->hasFile('image')) {

                if (!empty($calendar->image) &&
                    Storage::disk('public')->exists($calendar->image)) {

                    Storage::disk('public')->delete($calendar->image);
                }

                $file = $request->file('image');

                $fileName = time() . '_' . uniqid() . '.' .
                            $file->getClientOriginalExtension();

                $file->storeAs(
                    'schoolcalendar',
                    $fileName,
                    'public'
                );

                $imagePath = 'schoolcalendar/' . $fileName;
            }

            DB::select(
                'SELECT public.update_school_calendar(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $id,
                    $request->AccYear,
                    $request->CategoryId,
                    $request->eventDate,
                    $request->eventTitle,
                    $request->eventDescription,
                    $imagePath,
                    $request->StandardIds, // example: ["1","2"]
                    $request->isHoliday,
                    $request->isNotificationSent,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $request->ModifiedUser
                ]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Updated Successfully',
            ]);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {

            $data = DB::select(
                'SELECT * FROM public.get_school_calendar_by_id(?)',
                [$id]
            );

            if (empty($data)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'Event not found'
                ], 404);
            }

            $event = (array) $data[0];

            if (!empty($event['image'])) {
                $event['image'] = asset('storage/' . $event['image']);
            }

            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => $event
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function index($branchId = null)
    {
        try {

            $branchId = ($branchId === 'null' || $branchId === '')
                ? null
                : (int) $branchId;

            $data = DB::select(
                'SELECT * FROM public.get_all_school_calendar(?)',
                [$branchId]
            );

            foreach ($data as $row) {

                if (!empty($row->image)) {
                    $row->image = asset('storage/' . $row->image);
                }
            }

            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => $data
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();

        try {

            $calendar = SchoolCalendar::where('eventId', $id)->first();

            if (!$calendar) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'Event not found'
                ], 404);
            }

            // Delete image from storage
            if (!empty($calendar->image) &&
                Storage::disk('public')->exists($calendar->image)) {

                Storage::disk('public')->delete($calendar->image);
            }

            DB::select(
                'SELECT public.delete_school_calendar(?)',
                [$id]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Deleted Successfully'
            ]);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
