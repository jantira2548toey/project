@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="text-center">Add Expense</h2>
    
    <form method="post" action="{{ route('transaction.store') }}">
        @csrf
        <input type="hidden" name="type" value="expense">
        
        <div class="mb-3">
            <label for="title" class="form-label">Description :</label>
            <input type="text" name="description" class="form-control" required>
        </div>
        
        <div class="mb-3">
            <label for="amount" class="form-label">Amount :</label>
            <input type="number" step="0.01" name="amount" class="form-control" required>
        </div>
        
        <div class="mb-3">
            <label for="transaction_date" class="form-label">Date :</label>
            <input type="date" name="transaction_date" class="form-control" required>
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

        <button type="submit" class="btn btn-in">Add Expense</button>
    </form>
</div>
@endsection