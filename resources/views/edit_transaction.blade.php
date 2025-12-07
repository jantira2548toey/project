@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="text-center">Edit Transaction</h2>
    
    <!-- แก้ไขชื่อ Route จาก 'update.transaction' เป็น 'transaction.update' -->
    <form action="{{ route('transaction.update', $transaction->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label for="description" class="form-label">Description :</label>
            <input type="text" name="description" class="form-control" value="{{ old('description', $transaction->description) }}" required>
        </div>
        
        <div class="mb-3">
            <label for="amount" class="form-label">Amount :</label>
            <input type="text" name="amount" class="form-control" value="{{ old('amount', $transaction->amount) }}" required>
        </div>
        
        <div class="mb-3">
            <label for="transaction_date" class="form-label">Date :</label>
            <!-- แก้ไข name จาก 'date' เป็น 'transaction_date' -->
            <input type="date" name="transaction_date" class="form-control" 
                   value="{{ old('transaction_date', $transaction->transaction_date) }}" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Category :</label>
            <select name="category_id" class="form-control" required>
                <option value="">Select Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <select name="type" class="form-control">
                <option value="income" {{ old('type', $transaction->type) == 'income' ? 'selected' : '' }}>Income</option>
                <option value="expense" {{ old('type', $transaction->type) == 'expense' ? 'selected' : '' }}>Expense</option>
            </select>
        </div>

        <button type="submit" class="btn btn-cute">Update Transaction</button>
    </form>
</div>
@endsection