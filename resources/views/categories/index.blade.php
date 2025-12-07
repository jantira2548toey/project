@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="text-center mb-4">Categories Management</h2>

    <!-- แสดง Success Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- ฟอร์มเพิ่มหมวดหมู่ (ซ้าย) -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Add New Category</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('categories.store') }}">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="name" class="form-label">Category Name <span class="text-danger">*</span></label>
                            <input type="text" 
                                   name="name" 
                                   id="name"
                                   class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name') }}"
                                   placeholder="e.g., Salary, Food"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                            <select name="type" 
                                    id="type"
                                    class="form-control @error('type') is-invalid @enderror" 
                                    required>
                                <option value="">Select Type</option>
                                <option value="income" {{ old('type') == 'income' ? 'selected' : '' }}>
                                    <i class="bi bi-arrow-down-circle"></i> Income (รายรับ)
                                </option>
                                <option value="expense" {{ old('type') == 'expense' ? 'selected' : '' }}>
                                    <i class="bi bi-arrow-up-circle"></i> Expense (รายจ่าย)
                                </option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" 
                                      id="description"
                                      class="form-control @error('description') is-invalid @enderror" 
                                      rows="3"
                                      placeholder="Optional description...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-save"></i> Save Category
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- แสดงรายการหมวดหมู่ (ขวา) -->
        <div class="col-md-8">
            @if($categories->isEmpty())
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> ไม่มีหมวดหมู่ในระบบ กรุณาเพิ่มหมวดหมู่ใหม่
                </div>
            @else
                <!-- หมวดหมู่รายรับ -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-arrow-down-circle"></i> Income Categories (รายรับ)
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        @if($categories->where('type', 'income')->isEmpty())
                            <div class="p-3 text-center text-muted">
                                ยังไม่มีหมวดหมู่รายรับ
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="5%">#</th>
                                            <th width="25%">Name</th>
                                            <th width="50%">Description</th>
                                            <th width="20%" class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($categories->where('type', 'income') as $index => $category)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td><strong>{{ $category->name }}</strong></td>
                                                <td>{{ $category->description ?? '-' }}</td>
                                                <td class="text-center">
                                                    <form method="POST" 
                                                          action="{{ route('categories.destroy', $category->id) }}" 
                                                          onsubmit="return confirm('ต้องการลบหมวดหมู่ {{ $category->name }} หรือไม่?');"
                                                          class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">
                                                            <i class="bi bi-trash"></i> Delete
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- หมวดหมู่รายจ่าย -->
                <div class="card shadow-sm">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-arrow-up-circle"></i> Expense Categories (รายจ่าย)
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        @if($categories->where('type', 'expense')->isEmpty())
                            <div class="p-3 text-center text-muted">
                                ยังไม่มีหมวดหมู่รายจ่าย
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="5%">#</th>
                                            <th width="25%">Name</th>
                                            <th width="50%">Description</th>
                                            <th width="20%" class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($categories->where('type', 'expense') as $index => $category)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td><strong>{{ $category->name }}</strong></td>
                                                <td>{{ $category->description ?? '-' }}</td>
                                                <td class="text-center">
                                                    <form method="POST" 
                                                          action="{{ route('categories.destroy', $category->id) }}" 
                                                          onsubmit="return confirm('ต้องการลบหมวดหมู่ {{ $category->name }} หรือไม่?');"
                                                          class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">
                                                            <i class="bi bi-trash"></i> Delete
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 10px;
    }
    .table th {
        font-weight: 600;
    }
    .btn-sm {
        padding: 0.25rem 0.75rem;
        font-size: 0.875rem;
    }
</style>
@endsection