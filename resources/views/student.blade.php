@extends('layouts.Dash')

@section('content')

<!-- Statistics Box -->
<div class="card card-dynamic-bg shadow-lg rounded-xl p-6 md:p-8 mb-6">
    <h4 class="text-dynamic text-2xl font-bold mb-4">إحصائيات الطلاب</h4>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-center">
        <div class="p-4 rounded-lg col-span-1 md:col-span-1 card-dynamic-bg shadow-sm">
            <p class="text-dynamic text-lg font-semibold">إجمالي الطلاب (غير الأطباء)</p>
            <p class="text-primary-color text-3xl font-bold">{{ $totalStudents ?? 0 }}</p>
        </div>
        <div class="p-4 rounded-lg col-span-1 md:col-span-1 card-dynamic-bg shadow-sm">
            <p class="text-dynamic text-lg font-semibold">إجمالي الأطباء/المحاضرين</p>
            <p class="text-primary-color text-3xl font-bold">{{ $totalDoctors ?? 0 }}</p>
        </div>
        <div class="p-4 rounded-lg col-span-1 md:col-span-1 card-dynamic-bg shadow-sm">
            <p class="text-dynamic text-lg font-semibold">الطلاب حسب السنة الدراسية</p>
            <ul class="list-unstyled text-sm mt-2">
                @forelse ($studentsPerStudyYear ?? [] as $year)
                    <li class="text-dynamic">{{ $year['name'] }}: <span class="font-bold">{{ $year['count'] }}</span></li>
                @empty
                    <li class="text-dynamic">لا يوجد طلاب لعرضهم.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

<!-- Search and Filter Form -->
<div class="card card-dynamic-bg shadow-lg rounded-xl p-6 md:p-8 mb-6">
    <h4 class="text-dynamic text-2xl font-bold mb-4">البحث والتصفية</h4>
    <form action="{{ route('students.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
        <div>
            <label for="search" class="form-label text-dynamic">بحث عام</label>
            <input type="text" id="search" name="search" class="form-control" placeholder="الاسم, الايميل, الهاتف..." value="{{ request('search') }}">
        </div>
        <div>
            <label for="faculty_id" class="form-label text-dynamic">الكلية</label>
            <select name="faculty_id" id="faculty_id" class="form-select">
                <option value="">كل الكليات</option>
                @foreach($faculties ?? [] as $faculty)
                    <option value="{{ $faculty->id }}" @selected(request('faculty_id') == $faculty->id)>{{ $faculty->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="study_year_id" class="form-label text-dynamic">السنة الدراسية</label>
            <select name="study_year_id" id="study_year_id" class="form-select">
                <option value="">كل السنوات</option>
                @foreach($studyYears ?? [] as $year)
                    <option value="{{ $year->id }}" @selected(request('study_year_id') == $year->id)>{{ $year->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="governorate" class="form-label text-dynamic">المحافظة</label>
            <select name="governorate" id="governorate" class="form-select">
                <option value="">كل المحافظات</option>
                @foreach($governorates ?? [] as $governorate)
                    <option value="{{ $governorate }}" @selected(request('governorate') == $governorate)>{{ $governorate }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-span-full flex justify-end gap-2 mt-4">
            <button type="submit" class="btn btn-primary">تطبيق</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">مسح الفلاتر</a>
        </div>
    </form>
</div>

<!-- Students List Table -->
<div class="card card-dynamic-bg shadow-lg rounded-xl p-6 md:p-8">
    <h4 class="text-dynamic text-2xl font-bold mb-4">قائمة الطلاب ({{ $allUsers->total() }} مستخدم)</h4>
    <div class="overflow-x-auto">
        <table class="min-w-full card-dynamic-bg rounded-lg overflow-hidden">
            <thead class="bg-gray-200 dark:bg-gray-700">
                <tr>
                    @php
                        function sortable_link($column, $label) {
                            $direction = (request('sort') == $column && request('direction') == 'asc') ? 'desc' : 'asc';
                            $icon = request('sort') == $column ? (request('direction') == 'asc' ? '▲' : '▼') : '';
                            return '<a href="'.route('students.index', array_merge(request()->query(), ['sort' => $column, 'direction' => $direction])).'">'.$label.' '.$icon.'</a>';
                        }
                    @endphp
                    <th class="py-3 px-4 text-right text-dynamic text-sm font-semibold uppercase tracking-wider">{!! sortable_link('name', 'الاسم') !!}</th>
                    <th class="py-3 px-4 text-right text-dynamic text-sm font-semibold uppercase tracking-wider">{!! sortable_link('email', 'البريد الإلكتروني') !!}</th>
                    <th class="py-3 px-4 text-center text-dynamic text-sm font-semibold uppercase tracking-wider">حالة الإيميل</th>
                    <th class="py-3 px-4 text-right text-dynamic text-sm font-semibold uppercase tracking-wider">السنة الدراسية</th>
                    <th class="py-3 px-4 text-right text-dynamic text-sm font-semibold uppercase tracking-wider">المحافظة</th>
                    <th class="py-3 px-4 text-center text-dynamic text-sm font-semibold uppercase tracking-wider">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($allUsers as $user)
                    <tr id="user-row-{{ $user->id }}" class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="py-3 px-4 text-dynamic">{{ $user->name }}</td>
                        <td class="py-3 px-4 text-dynamic">{{ $user->email ?? 'N/A' }}</td>
                        <td class="py-3 px-4 text-center text-dynamic">
                            @if ($user->email_verified_at)
                                <span class="badge bg-success">مفعل</span>
                            @else
                                <span class="badge bg-secondary">غير مفعل</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-dynamic">
                             @if($user->study_year_id == 15)
                                <span class="badge bg-info text-dark">عضو هيئة تدريس</span>
                            @else
                                {{ $user->studyYear->name ?? 'N/A' }}
                            @endif
                        </td>
                        <td class="py-3 px-4 text-dynamic">{{ $user->governorate ?? 'N/A' }}</td>
                        <td class="py-3 px-4 text-center">
                            <a href="{{ route('students.edit', $user->id) }}" class="btn btn-sm btn-warning me-2" title="تعديل">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-danger delete-user-btn" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#deleteUserModal" 
                                    data-user-id="{{ $user->id }}" 
                                    data-user-name="{{ $user->name }}"
                                    title="حذف">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-4 px-4 text-center text-dynamic">لا يوجد طلاب يطابقون معايير البحث.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <!-- Pagination Links -->
    <div class="mt-6">
        {{ $allUsers->links() }}
    </div>
</div>

<!-- Delete User Confirmation Modal -->
<div class="modal fade" id="deleteUserModal" tabindex="-1" aria-labelledby="deleteUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteUserModalLabel">تأكيد الحذف</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                هل أنت متأكد من رغبتك في حذف المستخدم <strong id="userNameToDelete"></strong>؟
                <br>
                <small class="text-danger">لا يمكن التراجع عن هذا الإجراء.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteUserBtn">نعم، حذف</button>
            </div>
        </div>
    </div>
</div>

@endsection

