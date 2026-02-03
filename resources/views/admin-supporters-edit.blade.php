@extends('layouts.Dash')

@section('content')

{{-- Success/Error Messages --}}
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- Edit Supporter Form --}}
<div class="card card-dynamic-bg shadow-lg rounded-xl p-6 md:p-8">
    <h4 class="text-dynamic text-2xl font-bold mb-4">تعديل بيانات الداعم: {{ $supporter->name }}</h4>
    
    {{-- The form action now correctly points to the 'supporters.update' route --}}
    <form action="{{ route('supporters.update', $supporter->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') {{-- This method is crucial for updates --}}
        
        <div class="row g-3">
            <div class="col-md-6">
                <label for="name" class="form-label text-dynamic">اسم الداعم</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $supporter->name) }}" required>
            </div>
            <div class="col-md-6">
                <label for="order" class="form-label text-dynamic">الترتيب (الأصغر يظهر أولاً)</label>
                <input type="number" id="order" name="order" class="form-control" value="{{ old('order', $supporter->order) }}" required>
            </div>
            <div class="col-12">
                <label for="bio" class="form-label text-dynamic">النبذة التعريفية</label>
                <textarea id="bio" name="bio" class="form-control" rows="3" required>{{ old('bio', $supporter->bio) }}</textarea>
            </div>
            <div class="col-12">
                <label for="image" class="form-label text-dynamic">استبدال الصورة (اختياري)</label>
                <input type="file" id="image" name="image" class="form-control">
                @if($supporter->image)
                    <div class="mt-2">
                        <small class="text-muted">الصورة الحالية:</small>
                        <img src="{{ asset('images/supporters/' . $supporter->image) }}" alt="{{ $supporter->name }}" class="img-thumbnail mt-1" width="100">
                    </div>
                @endif
            </div>
        </div>
        
        <div class="mt-4">
            <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
            <a href="{{ route('dashboard.supporters') }}" class="btn btn-secondary">إلغاء</a>
        </div>
    </form>
</div>
@endsection

