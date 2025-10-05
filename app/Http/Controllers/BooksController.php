<?php

namespace App\Http\Controllers;

use App\Http\Resources\BooksResource;
use App\Models\Books;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;

class BooksController extends Controller
{
    public function index() {
        $books = Books::with('users', 'categories')->get();

        if ($books->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No Books Found!'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => '',
            'data' => BooksResource::collection($books)
        ], 200);
    }

    public function show10()
    {
        $books = Books::with('users', 'categories')->limit(10)->get();

        return response()->json([
            'success' => true,
            'data' => BooksResource::collection($books)
        ], 200);
    }

    public function show($id) {
        $book = Books::with('users', 'categories')->find($id);

        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Item not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new BooksResource($book)
        ], 200);
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'category_id' => 'required|exists:categories,id',
            'publisher' => 'required|string|max:255',
            'title' => 'required|string|min:8',
            'description' => 'sometimes|string',
            'author' => 'required|string|max:255',
            'published_date' => 'required|date',
            'cover' => 'required|url'
        ]);

        if($validator->fails()) {
            return response()->json([
                'status' => 'Error',
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->only(['user_id', 'category_id', 'publisher', 'title', 'author', 'published_date', 'description']);

        // Handle cover from URL
        if ($request->has('cover')) {
            $coverUrl = $request->input('cover');
            $coverPath = $this->saveBookCoverFromUrl($coverUrl);
            if (!$coverPath) {
                return response()->json([
                    'status' => 'Error',
                    'message' => 'Failed to download or save cover image from URL.'
                ], 422);
            }
            $data['cover'] = $coverPath;
        }

        $book = Books::create($data);

        return response()->json([
            'success' => true,
            'data' => new BooksResource($book)
        ], 201);
    }

    public function update(Request $request, $id) {
        $user = \Illuminate\Support\Facades\Auth::user();
        if (!$user || !in_array($user->role, ['admin', 'staff'])) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only admin or staff can update books.'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'category_id' => 'required|exists:categories,id',
            'publisher' => 'sometimes|string|max:255',
            'title' => 'sometimes|string|min:8',
            'author' => 'sometimes|string|max:255',
            'published_date' => 'sometimes|date',
            'cover' => 'required|url'
        ]);

        if($validator->fails()) {
            return response()->json([
                'status' => 'Error',
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $book = Books::find($id);
        if(!$book) {
            return response()->json([
                'status' => 'errors',
                'message' => 'Books Not Found!'
            ], 404);
        }

        // Cegah admin/staff salah memilih user_id milik user biasa
        $targetUser = \App\Models\User::find($request->user_id);
        if (!$targetUser) {
            return response()->json([
                'status' => 'errors',
                'message' => 'User Not Found!'
            ], 404);
        }
        if ($targetUser->role === 'users') {
            return response()->json([
                'success' => false,
                'message' => 'Cannot assign book to a user with role "users". Only admin or staff can be assigned.'
            ], 403);
        }

        $data = $request->only(['user_id', 'category_id', 'publisher', 'title', 'author', 'published_date', 'description']);

        // Handle cover from URL
        if ($request->has('cover')) {
            $coverUrl = $request->input('cover');
            $coverPath = $this->saveBookCoverFromUrl($coverUrl);
            if (!$coverPath) {
                return response()->json([
                    'status' => 'Error',
                    'message' => 'Failed to download or save cover image from URL.'
                ], 422);
            }
            $data['cover'] = $coverPath;
        }

        $book->update($data);

        return response()->json([
            'success' => true,
            'data' => new BooksResource($book)
        ], 200);
    }

    /**
     * Download cover image from URL and save to resources/img directory.
     * Returns relative path or false on failure.
     */
    protected function saveBookCoverFromUrl($url)
    {
        try {
            $imageContents = @file_get_contents($url);
            if ($imageContents === false) {
                return false;
            }

            $destinationPath = resource_path('assets/img');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            $extension = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION);
            if (!$extension) {
                $extension = 'jpg';
            }
            $filename = uniqid('cover_') . '.' . $extension;
            $fullPath = $destinationPath . DIRECTORY_SEPARATOR . $filename;

            file_put_contents($fullPath, $imageContents);

            return 'assets/img/' . $filename;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function destroy($id)
    {
        $book = Books::find($id);
        if (!$book) {
            return response()->json([
                'status' => 'errors',
                'message' => 'Books Not Found!'
            ], 404);
        }

        $book->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Book deleted successfully.'
        ], 200);
    }

    /**
     * Simpan cover buku ke direktori resources/img dan kembalikan path relatifnya.
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @return string
     */
    public function saveBookCover($file)
    {
        // Pastikan direktori resources/img ada
        $destinationPath = resource_path('img');
        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true);
        }

        // Generate nama unik untuk file
        $filename = uniqid('cover_') . '.' . $file->getClientOriginalExtension();

        // Simpan file ke resources/img
        $file->move($destinationPath, $filename);

        // Kembalikan path relatif (misal: 'img/cover_xxx.jpg')
        return 'img/' . $filename;
    }
}
