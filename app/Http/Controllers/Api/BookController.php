<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller {

    public function index(Request $request) {
        // [Tugas 4: Validasi di Endpoint Index]
        $validator = Validator::make($request->all(), [
            // paginate harus integer, minimal 1 dan maksimal 10
            'paginate' => 'nullable|integer|min:1|max:10' 
        ]);

        if ($validator->fails()) {
            // Mengembalikan respons error global (Tugas 3)
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'data' => [
                    'errors' => $validator->errors()
                ]
            ], 422);
        }

        // AMBIL DATA DENGAN PAGINASI
        $paginate = $request->paginate ?? 1;
        
        try {
            $books = Book::paginate($paginate);
        } catch (\Exception $e) {
            // Respons 500 jika ada masalah koneksi/model
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve data. Check database connection or Book model/table.',
                'error_detail' => $e->getMessage()
            ], 500);
        }


        // Mengembalikan respons sukses global (Tugas 3)
        return response()->json([
            'success' => true,
            'message' => 'Data retrieved successfully',
            'data' => $books
        ]);
    }

    public function search(Request $request) {
        $title = $request->title;

        $books = Book::where('title', 'like', "%{$title}%")->get();

        return response()->json([
            'success' => true,
            'message' => 'Data retrieved successfully',
            'data' => $books
        ]);
    }

    public function filterByYear(Request $request) {
        $year = $request->year;

        $books = Book::where('year', $year)->get();

        return response()->json([
            'success' => true,
            'message' => 'Data retrieved successfully',
            'data' => $books
        ]);
    }

    public function filterByPublisherAndAuthor(Request $request) {
        $publisher = $request->publisher;
        $author = $request->author;

        $books = Book::where('publisher', $publisher)
                     ->where('author', $author)
                     ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data retrieved successfully',
            'data' => $books
        ]);
    }

    // [Tugas 1: Filter Berdasarkan Rentang Tahun]
    public function filterByRange(Request $request) {
        $start = $request->start;
        $end = $request->end;

        $books = Book::whereBetween('year', [$start, $end])->get();

        return response()->json([
            'success' => true,
            'message' => 'Data retrieved successfully',
            'data' => $books
        ]);
    }

    // [Tugas 2: Sorting Berdasarkan Tahun]
    public function sortByYear(Request $request) {
        $order = $request->order ?? 'asc'; 

        if (!in_array(strtolower($order), ['asc', 'desc'])) {
            return response()->json([
                'success' => false,
                'message' => 'Order parameter must be either asc or desc.',
            ], 400);
        }

        $books = Book::orderBy('year', $order)->get();

        return response()->json([
            'success' => true,
            'message' => 'Data sorted successfully', 
            'data' => $books
        ]);
    }
}