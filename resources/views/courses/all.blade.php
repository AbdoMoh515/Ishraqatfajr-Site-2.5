@extends('layouts.Dash')

@section('content')
<div class="card mt-24">
    <div class="card-header">إضافة كورس جديد</div>
    <div class="card-body">
        <form action="{{ route('admin.courses.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">اسم الكورس</label>
                <input type="text" class="form-control" name="name" required>
            </div>

            <div class="mb-3">
                <label for="desc" class="form-label">وصف الكورس</label>
                <input type="text" class="form-control" name="desc" required>
            </div>

            <div class="mb-3">
                <label for="photo" class="form-label">صورة الكورس</label>
                <input type="file" class="form-control" name="photo" required>
            </div>

            <div class="mb-3">
                <label for="faculty_id" class="form-label">الكلية</label>
                <select name="faculty_id" class="form-control" required>
                    @foreach($faculties as $faculty)
                        <option value="{{ $faculty->id }}">{{ $faculty->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="study_year_id" class="form-label">السنة الدراسية</label>
                <select name="study_year_id" class="form-control" required>
                    @foreach($studyYears as $year)
                        <option value="{{ $year->id }}">{{ $year->name }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary mt-4">إضافة الكورس</button>
        </form>
    </div>
</div>


<div id="delete-course-container" class="mt-5 p-4 rounded" style="background-color: var(--section-bg); color: var(--text-color);">
    <h4 class="mb-3 text-dynamic">🗑 حذف الكورس</h4>

    <div class="row g-3">
        <!-- Faculty Dropdown -->
        <div class="col-md-4">
            <label for="delete-faculty" class="form-label">اختر الكلية</label>
            <select id="delete-faculty" class="form-select">
                <option value="">اختر الكلية</option>
                @foreach ($faculties as $faculty)
                    <option value="{{ $faculty->id }}">{{ $faculty->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Study Year Dropdown -->
        <div class="col-md-4">
            <label for="delete-study-year" class="form-label">اختر السنة الدراسية</label>
            <select id="delete-study-year" class="form-select" disabled></select>
        </div>

        <!-- Course Dropdown -->
        <div class="col-md-4">
            <label for="delete-course" class="form-label">اختر الكورس</label>
            <select id="delete-course" class="form-select" disabled></select>
        </div>
    </div>

    <!-- Delete Button -->
    <div class="mt-4 text-end">
        <button id="delete-course-btn" class="btn btn-danger" disabled>حذف الكورس</button>
    </div>
<!-- Modal for Delete Confirmation -->
<div class="modal fade" id="deleteConfirmationModal" tabindex="-1" aria-labelledby="deleteConfirmationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="deleteConfirmationModalLabel">تأكيد الحذف</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        هل أنت متأكد من أنك تريد حذف هذا الكورس وجميع محتوياته؟
        <br>
        **هذه العملية لا يمكن التراجع عنها.**
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
        <button type="button" class="btn btn-danger" id="confirmDeleteBtn">تأكيد الحذف</button>
      </div>
    </div>
  </div>
</div>

</div>



@endsection
