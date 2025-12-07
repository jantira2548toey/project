<?php

namespace App\Http\Controllers;

use App\Models\Transactions;
use App\Models\Category;
use Illuminate\Http\Request;

class TransactionsController extends Controller
{
    /**
     * แสดงหน้า Index พร้อมข้อมูลและรองรับการกรอง
     */
    public function index(Request $request)
    {
        $transactionsQuery = Transactions::query();

        // Filter Logic
        if ($request->filled('date_from') && $request->filled('date_to')) {
            $transactionsQuery->whereBetween('transaction_date', [$request->date_from, $request->date_to]);
        }
        if ($request->filled('category')) {
            $transactionsQuery->where('category', $request->category);
        }
        if ($request->filled('type')) {
            $transactionsQuery->where('type', $request->type);
        }

        $transactions = $transactionsQuery->orderBy('transaction_date', 'desc')->get();

        $totalIncome = $transactions->where('type', 'income')->sum('amount');
        $totalExpense = $transactions->where('type', 'expense')->sum('amount');
        $netTotal = $totalIncome - $totalExpense;

        // ดึงหมวดหมู่ทั้งหมด
        $categories = Category::orderBy('name', 'asc')->get();

        return view('index', compact('transactions', 'totalIncome', 'totalExpense', 'netTotal', 'categories'));
    }

    /**
     * แสดงฟอร์มเพิ่มรายรับ
     */
    public function showAddIncomeForm()
{
    $categories = Category::where('type', 'income')->orderBy('name', 'asc')->get();
    return view('add_income', compact('categories'));
}

public function showAddExpenseForm()
{
    $categories = Category::where('type', 'expense')->orderBy('name', 'asc')->get();
    return view('add_expense', compact('categories'));
}

    /**
     * บันทึกรายการ (Store)
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'description' => 'required|string|max:255',  // เปลี่ยนจาก description เป็น title
            'amount' => 'required|numeric|min:0.01',
            'transaction_date' => 'required|date',
            'category_id' => 'required|exists:categories,id',  // เปลี่ยนเป็น category_id
            'type' => 'required|in:income,expense',
        ]);

        Transactions::create($validatedData);

        return redirect()->route('index')->with('success', 'Transaction added successfully!');
    }

    /**
     * แสดงฟอร์มแก้ไข
     */
    public function showEditForm($id)
    {
        $transaction = Transactions::findOrFail($id);
        
        // ดึงหมวดหมู่ทั้งหมด
        $categories = Category::orderBy('name', 'asc')->get();

        return view('edit_transaction', compact('transaction', 'categories'));
    }

    /**
     * อัปเดตข้อมูล
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'transaction_date' => 'required|date',
            'category_id' => 'required|exists:categories,id',
            'type' => 'required|in:income,expense',
        ]);

        $transaction = Transactions::findOrFail($id);
        $transaction->update($validatedData);

        return redirect()->route('index')->with('success', 'Transaction updated successfully!');
    }

    public function destroy($id)
    {
        $transaction = Transactions::findOrFail($id);
        $transaction->delete();

        return redirect()->route('index')->with('success', 'Transaction deleted successfully!');
    }
}