<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * แสดงรายการหมวดหมู่ทั้งหมดพร้อมฟอร์มเพิ่มหมวดหมู่
     */
    public function index()
    {
        $categories = Category::orderBy('type', 'asc')->orderBy('name', 'asc')->get();
        return view('categories.index', compact('categories'));
    }

    /**
     * บันทึกหมวดหมู่ใหม่
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string|max:500',
            'type' => 'required|in:income,expense',
        ]);

        Category::create($validatedData);

        return redirect()->route('categories.index')->with('success', 'Category added successfully!');
    }

    /**
     * ลบหมวดหมู่
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Category deleted successfully!');
    }
}