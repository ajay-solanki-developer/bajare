<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Models\PostDetails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostDetailsController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_name' => 'required|string|max:255',
            'category_id' => 'required|integer',
            'subcategory_name' => 'required|string|max:255',
            'subcategory_id' => 'required|integer',
            'dist' => 'required|string|max:255',
            'dist_id' => 'required|integer',
            'taluko' => 'required|string|max:255',
            'taluka_id' => 'required|integer',
            'village' => 'required|string|max:255',
            'post_title' => 'required|string|max:255',
            'post_description' => 'required|string',
            'amount' => 'required|numeric',
            'app_users_id' => 'required|integer',
            'is_favorite' => 'required|boolean',
            'user_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'image.*' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $postData = $request->only([
            'category_name',
            'category_id',
            'subcategory_name',
            'subcategory_id',
            'dist',
            'dist_id',
            'taluko',
            'taluka_id',
            'village',
            'post_title',
            'post_description',
            'amount',
            'app_users_id',
            'is_favorite'
        ]);

        if ($request->hasFile('user_image')) {
            $path = $request->file('user_image')->store('user_images', 'public');
            $postData['user_image'] = asset('storage/' . $path);
        }

        if ($request->hasFile('image')) {
            $images = [];
            $files = $request->file('image');
            $fileCount = count($files);

            if ($fileCount < 1 || $fileCount > 5) {
                return response()->json([
                    'message' => 'You must upload between 1 and 5 images'
                ], 422);
            }

            foreach ($files as $file) {
                $path = $file->store('user_images', 'public');
                $images[] = asset('storage/' . $path);
            }
            $postData['image'] = json_encode($images);
        } else {
            $postData['image'] = null;
        }

        $post = PostDetails::create($postData);

        return response()->json([
            'message' => 'Post created successfully',
            'data' => $post
        ], 201);
    }

    public function index()
    {
        $posts = PostDetails::all()->map(function ($post) {
            $post->image = $post->image ? json_decode($post->image, true) : null;
            $post->user_image = $post->user_image ? asset('storage/' . $post->user_image) : null;
            return $post;
        });

        return response()->json([
            'message' => 'Posts retrieved successfully',
            'data' => $posts
        ], 200);
    }
}
