<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    private function formatResponse($success, $message, $data = [], $code = 200)
    {
        return response()->json([
            'success' => $success,
            'message' => $message,
            'data'    => $data,
        ], $code);
    }

    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'paginate' => 'integer|min:1|max:10'
        ]);

        if ($validator->fails()) {
            // return response()->json([
            //     'success' => false,
            //     'message' => 'Validation error',
            //     'data'    => [
            //         'errors' => $validator->errors()
            //     ]
            // ], 422);

            return $this->formatResponse(false, 'Validation error', ['errors' => $validator->errors()], 422);
        }

        $perPage = $request->query('paginate', 10);
        $books = Book::paginate($perPage);

        return $this->formatResponse(true, 'Data retrieved successfully', $books);
    }

    public function filterByRange(Request $request)
    {
        $start = $request->query('start');
        $end   = $request->query('end');

        if (!$start || !$end) {
            return $this->formatResponse(false, 'Parameter start and end are required', [], 400);
        }

        $books = Book::whereBetween('year', [$start, $end])->get();

        return $this->formatResponse(true, 'Books from ' . $start . ' to ' . $end, $books);
    }

    public function sortByYear(Request $request)
    {
        $order = $request->query('order', 'asc');

        if (!in_array(strtolower($order), ['asc', 'desc'])) {
            return $this->formatResponse(false, 'Order must be asc or desc', [], 400);
        }

        $books = Book::orderBy('year', $order)->get();

        return $this->formatResponse(true, 'Books sorted by year ' . $order, $books);
    }


    public function search(Request $request)
    {
        $title = $request->query('title');
        $books = Book::where('title', 'like', '%' . $title . '%')->get();
        return $this->formatResponse(true, 'Search results for: ' . $title, $books);
    }

    public function filterByYear(Request $request)
    {
        $year = $request->query('year');
        $books = Book::where('year', $year)->get();
        return $this->formatResponse(true, 'Books in year: ' . $year, $books);
    }

    public function filterByPublisherAndAuthor(Request $request)
    {
        $publisher = $request->query('publisher');
        $author = $request->query('author');

        $books = Book::where('publisher', $publisher)
                     ->where('author', $author)
                     ->get();

        return $this->formatResponse(true, "Publisher: $publisher & Author: $author", $books);
    }
}
