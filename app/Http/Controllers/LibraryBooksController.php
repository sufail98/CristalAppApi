<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LibraryBooks;
use App\Models\LibraryBooksDetails;

use Illuminate\Support\Facades\DB;

class LibraryBooksController extends Controller
{
    public function index(Request $request)
    {
        try {

            // Get values from request
            $branchId = $request->branchid ?? null;
            $userId   = $request->userid ?? null;

            // Get all books
            $books = DB::select(
                'SELECT * FROM public.get_all_library_books(?, ?)',
                [
                    $branchId,
                    $userId
                ]
            );

            // Get all book details
            $bookDetails = DB::select(
                'SELECT * FROM public.get_all_library_book_details(?, ?)',
                [
                    $branchId,
                    $userId
                ]
            );

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => [
                    'books' => $books,
                    'book_details' => $bookDetails
                ]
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

            /*
            |--------------------------------------------------
            | 1️⃣ Get Library Book Master
            |--------------------------------------------------
            */
            $book = DB::select(
                'SELECT * FROM public.get_library_books_by_id(?)',
                [$id]
            );

            if (empty($book)) {

                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'Library Book Not Found'
                ], 404);
            }

            /*
            |--------------------------------------------------
            | 2️⃣ Get Library Book Details
            |--------------------------------------------------
            */
            $bookDetails = DB::select(
                'SELECT * FROM public.get_library_books_details_by_bookid(?)',
                [$id]
            );

            /*
            |--------------------------------------------------
            | 3️⃣ Final Response
            |--------------------------------------------------
            */
            return response()->json([
                'status'      => 200,
                'error'       => false,
                'data'        => $book[0],
                'BookDetails' => $bookDetails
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

            // 🔹 Generate Book ID
            $BookId = (LibraryBooks::max('BookId') ?? 0) + 1;

            // 🔹 Generate Details Max ID
            $maxDetailsId = (LibraryBooksDetails::max('BookDetailsId') ?? 0);

            $now  = now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $user = $request->CreatedUser;

            /*
            |--------------------------------------------------
            | 1️⃣ Insert LibraryBooks (MASTER)
            |--------------------------------------------------
            */
            DB::select(
                'SELECT public.insert_library_books(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $BookId,
                    $request->BookCode,
                    $request->BookTitle,
                    $request->AuthorId,
                    $request->JointAuthors,
                    $request->LanguageId,
                    $request->CategoryId,
                    $request->PurchaseRate,
                    $request->ISBN,
                    $request->Volume,
                    $request->Edition,
                    $request->ClassNo,
                    $request->PublisherId,
                    $request->CD,
                    $request->PublishingYear,
                    $request->Reference,
                    $request->NoofCopies,
                    $request->RackPositiion,
                    $request->Remarks,
                    $request->ActiveStatus,
                    $request->branchId,
                    $now,
                    $user
                ]
            );

            /*
            |--------------------------------------------------
            | 2️⃣ Insert LibraryBooksDetails (CHILD)
            |--------------------------------------------------
            */
            if (!empty($request->BookDetails)) {

                DB::select(
                    'SELECT public.insert_library_books_details(?::jsonb)',
                    [
                        json_encode(

                            collect($request->BookDetails)->map(function ($detail, $index) use (
                                $maxDetailsId,
                                $BookId,
                                $request,
                                $now,
                                $user
                            ) {

                                return [

                                    "BookDetailsId" => $maxDetailsId + $index + 1,
                                    "BookNo"        => $detail['BookNo'],
                                    "BookId"        => $BookId,
                                    "IssuedStatus"  => $detail['IssuedStatus'],
                                    "ActiveStatus"  => $detail['ActiveStatus'],
                                    "branchId"      => $request->branchId,
                                    "CreatedDate"   => $now,
                                    "CreatedUser"   => $user,
                                    "ModifiedDate"  => null,
                                    "ModifiedUser"  => null

                                ];
                            })

                        )
                    ]
                );
            }

            DB::commit();

            return response()->json([
                'status'  => 201,
                'error'   => false,
                'message' => 'Library Book Created Successfully'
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

            $now  = now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $user = $request->ModifiedUser;

            /*
            |--------------------------------------------------
            | 1️⃣ Update Master
            |--------------------------------------------------
            */
            DB::select(
                'SELECT public.update_library_books(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $id,
                    $request->BookCode,
                    $request->BookTitle,
                    $request->AuthorId,
                    $request->JointAuthors,
                    $request->LanguageId,
                    $request->CategoryId,
                    $request->PurchaseRate,
                    $request->ISBN,
                    $request->Volume,
                    $request->Edition,
                    $request->ClassNo,
                    $request->PublisherId,
                    $request->CD,
                    $request->PublishingYear,
                    $request->Reference,
                    $request->NoofCopies,
                    $request->RackPositiion,
                    $request->Remarks,
                    $request->ActiveStatus,
                    $request->branchId,
                    $now,
                    $user
                ]
            );

            /*
            |--------------------------------------------------
            | 2️⃣ Update Details
            |--------------------------------------------------
            */
            if (!empty($request->BookDetails)) {

                foreach ($request->BookDetails as $detail) {

                    DB::select(
                        'SELECT public.update_library_books_details_by_bookid(?, ?, ?, ?, ?, ?, ?)',
                        [
                            $id,
                            $detail['BookNo'],
                            $detail['IssuedStatus'],
                            $detail['ActiveStatus'],
                            $request->branchId,
                            $now,
                            $user
                        ]
                    );
                }
            }

            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Library Book Updated Successfully'
            ], 200);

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

            /*
            |--------------------------------------------------
            | 1️⃣ Check Library Book Exists
            |--------------------------------------------------
            */
            $book = LibraryBooks::find($id);

            if (empty($book)) {

                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'Library Book Not Found'
                ], 404);
            }

            /*
            |--------------------------------------------------
            | 2️⃣ Delete Library Book Details
            |--------------------------------------------------
            */
            DB::select(
                'SELECT public.delete_library_books_details_by_bookid(?)',
                [$id]
            );

            /*
            |--------------------------------------------------
            | 3️⃣ Delete Library Book Master
            |--------------------------------------------------
            */
            DB::select(
                'SELECT public.delete_library_books(?)',
                [$id]
            );

            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Library Book Deleted Successfully'
            ], 200);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function checkBookAvailability(Request $request)
    {
        try {

            $result = DB::select(
                'SELECT * FROM public.check_library_book_available(?)',
                [
                    $request->BookNo,
                    
                ]
            );

            if (count($result) > 0) {

                return response()->json([
                    'status'  => 200,
                    'error'   => false,
                    'available' => true,
                    'message' => 'Book Available',
                    'data'    => $result
                ], 200);

            } else {

                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'available' => false,
                    'message' => 'Book Not Available'
                ], 404);
            }

        } catch (\Throwable $e) {

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
