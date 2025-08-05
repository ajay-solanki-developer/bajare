<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class CategoryApiController extends Controller
{


    public function store_categories(Request $request)
    {
        // Validate input
        $request->validate([
            'name' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // max 2MB
        ]);

        // Check if the category already exists
        $existingCategory = Category::where('name', $request->name)->first();

        if ($existingCategory) {
            return response()->json([
                'status' => false,
                'message' => 'Category already exists',
                'data' => [
                    'category' => $request->name
                ]
            ], 200);
        }

        // Upload image
        $imagePath = $request->file('image')->store('categories', 'public');

        // Insert category
        $category = Category::create([
            'name' => $request->name,
            'image' => $imagePath,
        ]);

        // Generate full URL of the image
        $imageFullUrl = asset('storage/' . $imagePath);

        return response()->json([
            'status' => true,
            'message' => 'Category inserted successfully',
            'data' => [
                'name' => $request->name,
                'image_url' => $imageFullUrl
            ]
        ], 201);
    }


    public function store_subcategory(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'c_id' => 'required|exists:categories,id',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Check duplicate subcategory name under same category
        $exists = Subcategory::where('name', $request->name)
            ->where('c_id', $request->c_id)
            ->first();

        if ($exists) {
            return response()->json([
                'status' => false,
                'message' => 'Subcategory already exists for this category',
                'data' => ['subcategory' => $request->name]
            ], 200);
        }

        // Store image in public storage
        $imagePath = $request->file('image')->store('subcategories', 'public');

        $subcategory = Subcategory::create([
            'name' => $request->name,
            'c_id' => $request->c_id,
            'image' => $imagePath
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Subcategory inserted successfully',
            'data' => [
                'name' => $subcategory->name,
                'image_url' => asset('storage/' . $subcategory->image),
                'c_id' => $subcategory->c_id
            ]
        ], 201);
    }


    public function index()
    {
        $categories = \App\Models\Category::with('subcategories')->get();

        $data = [];

        foreach ($categories as $category) {
            $subcategories = [];

            foreach ($category->subcategories as $sub) {
                $subcategories[] = [
                    's_id' => $sub->id,
                    'name' => $sub->name,
                    'image' => url('storage/' . $sub->image),
                ];
            }

            $data[] = [
                'c_id' => $category->id,
                'category' => $category->name,
                'image' => url('storage/' . $category->image),
                'subcategories' => $subcategories,
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
}
