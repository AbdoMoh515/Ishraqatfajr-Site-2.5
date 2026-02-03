@extends('layouts.Dash')

@section('content')
<div class="card mb-4">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0">تعديل اسم المادة</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.test_bank.subjects.update', $subject->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label class="form-label">اسم المادة</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $subject->name) }}" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">يتبع للكورس</label>
                <input type="text" class="form-control" value="{{ $subject->testBankCourse->name }}" disabled>
                <small>لتغيير الكورس، يجب حذف المادة وإنشاؤها من جديد.</small>
            </div>

            <button type="submit" class="btn btn-warning">حفظ التعديلات</button>
            <a href="{{ route('admin.test_bank.index') }}" class="btn btn-secondary">إلغاء</a>
        </form>
    </div>
</div>
@endsection