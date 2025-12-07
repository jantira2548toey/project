@extends('layouts.app')

@section('content')
    <!-- Navbar with Logout -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4 animated" style="border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">
                <i class="bi bi-wallet2"></i> Transaction Management System
            </span>
            <div class="d-flex align-items-center">
                <span class="me-3 text-primary">
                    <i class="bi bi-person-circle"></i> Welcome, <strong>{{ Auth::user()->name }}</strong>
                </span>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <h1 class="page-title animated">Transaction List</h1>
    
    <div class="row mb-4 animated delay-1">
        <div class="col-md-4 mb-3">
            <div class="summary-card income-card">
                <h5>Total Income</h5>
                <h3 class="mb-0 income-amount">{{ number_format($totalIncome, 2) }}</h3>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="summary-card expense-card">
                <h5>Total Expense</h5>
                <h3 class="mb-0 expense-amount">{{ number_format($totalExpense, 2) }}</h3>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="summary-card net-card">
                <h5>Net Total</h5>
                <h3 class="mb-0 {{ $netTotal < 0 ? 'expense-amount' : 'income-amount' }}">{{ number_format($netTotal, 2) }}</h3>
            </div>
        </div>
    </div>
    
    <div class="row mb-4 animated delay-2">
        <div class="col-12 text-end">
            <!-- [NEW] ปุ่มไปหน้าจัดการหมวดหมู่ -->
            <a href="{{ route('categories.index') }}" class="btn btn-secondary me-2">
                <i class="bi bi-tags"></i> Manage Categories
            </a>
            <a href="{{ route('add_income') }}" class="btn btn-cute">
                <i class="bi bi-plus-circle"></i> Add Income
            </a>
            <a href="{{ route('add_expense') }}" class="btn btn-in">
                <i class="bi bi-dash-circle"></i> Add Expense
            </a>
        </div>
    </div>

    <div class="candy-card animated delay-3">
        <form action="{{ route('index') }}" method="GET">
            @php
                $category = request()->category ?? '';
                $type = request()->type ?? '';
                $date_from = request()->date_from ?? '';
                $date_to = request()->date_to ?? '';
            @endphp
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="date_from">Start Date</label>
                    <input type="date" id="date_from" name="date_from" class="form-control" value="{{ $date_from }}">
                </div>
                <div class="col-md-3">
                    <label for="date_to">End Date</label>
                    <input type="date" id="date_to" name="date_to" class="form-control" value="{{ $date_to }}">
                </div>
                
                <!-- [UPDATED] ส่วนเลือกหมวดหมู่แบบ Dynamic -->
                <div class="col-md-2">
                    <label for="category">Category</label>
                    <select name="category" id="category" class="form-control">
                        <option value="">All Categories</option>
                        
                        <!-- ดึงหมวดหมู่ Income -->
                        <optgroup label="Income Categories">
                            @foreach($categories->where('type', 'income') as $cat)
                                <option value="{{ $cat->name }}" {{ $category == $cat->name ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </optgroup>

                        <!-- ดึงหมวดหมู่ Expense -->
                        <optgroup label="Expense Categories">
                            @foreach($categories->where('type', 'expense') as $cat)
                                <option value="{{ $cat->name }}" {{ $category == $cat->name ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </optgroup>
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="type">Type</label>
                    <select name="type" id="type" class="form-control">
                        <option value="">All Types</option>
                        <option value="income" {{ $type == 'income' ? 'selected' : '' }}>Income</option>
                        <option value="expense" {{ $type == 'expense' ? 'selected' : '' }}>Expense</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-info w-100">Filter</button>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12 text-end">
                    <a href="{{ route('index') }}" class="btn btn-warning">Clear Filters</a>
                </div>
            </div>
        </form>
    </div>

    <div class="candy-card animated delay-3 mt-4">
        <div class="table-responsive">
            @if($transactions->isEmpty()) 
                <div class="alert alert-info text-center candy-card animated delay-3 mt-4" style="background-color: #f8f9fa; color: #5bc0de; border-color: #5bc0de;">
                    <h4 class="text-primary">
                        <i class="bi bi-search"></i> 
                        No transactions found based on the selected filters.
                    </h4>
                </div>
            @else
                <table class="table">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Category</th>
                            <th>Type</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $transaction)
                            <tr class="card-title{{ $transaction->type == 'income' ? 'income' : 'expense' }}">
                                <td class="card-title">{{ $transaction->description }}</td>
                                <td class="{{ $transaction->type == 'income' ? 'income-amount' : 'expense-amount' }}">{{ number_format($transaction->amount, 2) }}</td>
                                <td>{{ $transaction->date }}</td>
                                <td><span class="card-title {{ strtolower($transaction->category) }}">{{ $transaction->category }}</span></td>
                                <td>
                                    <span class="badge {{ $transaction->type == 'income' ? 'bg-success' : 'bg-danger' }}">
                                        {{ ucfirst($transaction->type) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('edit_transaction', $transaction->id) }}" class="btn action-btn btn-warning">Edit</a>
                                    <form action="{{ route('delete_transaction', $transaction->id) }}" method="POST" style="display:inline;" onsubmit="return confirmDeletion();">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn action-btn btn-cancel">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <script>
        function confirmDeletion() {
            return confirm('Are you sure ?');
        }
    </script>
@endsection