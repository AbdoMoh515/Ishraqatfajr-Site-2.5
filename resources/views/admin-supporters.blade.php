@extends('layouts.Dash')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 text-dynamic">إدارة الداعمين</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Add supporter form -->
    <form id="add-supporter-form" method="POST" action="{{ route('supporters.store') }}" enctype="multipart/form-data" class="mb-5">
        @csrf
        <div class="row g-3">
            <div class="col-md-3">
                <label>الاسم</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label>السيرة الذاتية</label>
                <textarea name="bio" class="form-control" rows="2" required></textarea>
            </div>
            <div class="col-md-3">
                <label>الصورة</label>
                <input type="file" name="image" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label>الترتيب</label>
                <input type="number" name="order" class="form-control" value="0">
            </div>
        </div>
        <button type="submit" class="btn btn-success mt-3">إضافة داعم</button>
    </form>

   <table class="table table-bordered text-center align-middle">
        <thead>
            <tr>
                <th>الاسم</th>
                <th>السيرة</th>
                <th>الصورة</th>
                <th>الترتيب</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($supporters as $supporter)
                <tr>
                    {{-- Displaying data as simple text instead of input fields --}}
                    <td>{{ $supporter->name }}</td>
                    <td>{{ $supporter->bio }}</td>
                    <td>
                        @if($supporter->image)
                            <img src="{{ asset('images/supporters/'.$supporter->image) }}" width="60" class="rounded-circle">
                        @endif
                    </td>
                    <td>{{ $supporter->order }}</td>
                    <td>
                        {{-- New "Edit" button that links to the dedicated edit page --}}
                        <a href="{{ route('supporters.edit', $supporter->id) }}" class="btn btn-sm btn-primary me-2">تعديل</a>
                        
                        {{-- The delete form remains the same --}}
                        <form action="{{ route('supporters.destroy', $supporter->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('هل أنت متأكد؟')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
