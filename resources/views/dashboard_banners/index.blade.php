@extends('layouts.Dash')
@section('content')

<div class="card card-dynamic-bg shadow-lg rounded-xl p-6 md:p-8 mb-6">
    <h4 class="text-dynamic text-2xl font-bold mb-4">إدارة بانرات لوحة التحكم</h4>
    <a href="{{ route('owner.dashboard_banners.create') }}" class="btn btn-auth-primary mb-4 text-dynamic">إضافة بانر جديد</a>

    @if (session('success'))
        <div class="alert alert-success text-dynamic mb-4">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger text-dynamic mb-4">{{ session('error') }}</div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full card-dynamic-bg rounded-lg overflow-hidden">
            <thead class="bg-gray-200 dark:bg-gray-700">
                <tr>
                    <th class="py-3 px-4 text-right text-dynamic text-sm font-semibold uppercase tracking-wider">الصورة</th>
                    <th class="py-3 px-4 text-right text-dynamic text-sm font-semibold uppercase tracking-wider">العنوان</th>
                    <th class="py-3 px-4 text-right text-dynamic text-sm font-semibold uppercase tracking-wider">الوصف</th>
                    <th class="py-3 px-4 text-right text-dynamic text-sm font-semibold uppercase tracking-wider">الكلية</th>
                    <th class="py-3 px-4 text-right text-dynamic text-sm font-semibold uppercase tracking-wider">السنة الدراسية</th>
                    <th class="py-3 px-4 text-right text-dynamic text-sm font-semibold uppercase tracking-wider">افتراضي؟</th>
                    <th class="py-3 px-4 text-right text-dynamic text-sm font-semibold uppercase tracking-wider">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($banners as $banner)
                    <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                        <td class="py-3 px-4">
                            <img src="{{ asset('courses/' . $banner->image_path) }}" alt="{{ $banner->title }}" class="w-24 h-16 object-cover rounded-md">
                        </td>
                        <td class="py-3 px-4 text-dynamic">{{ $banner->title ?? 'لا يوجد' }}</td>
                        <td class="py-3 px-4 text-dynamic">{{ Str::limit($banner->description, 50) ?? 'لا يوجد' }}</td>
                        <td class="py-3 px-4 text-dynamic">{{ $banner->faculty->name ?? 'عام' }}</td>
                        <td class="py-3 px-4 text-dynamic">{{ $banner->studyYear->name ?? 'عام' }}</td>
                        <td class="py-3 px-4 text-dynamic">{{ $banner->is_default ? 'نعم' : 'لا' }}</td>
                        <td class="py-3 px-4">
                            <a href="{{ route('owner.dashboard_banners.edit', $banner->id) }}" class="btn btn-sm btn-outline-main rounded-pill py-2 px-3">تعديل</a>
                            {{-- أضفنا data-bs-toggle و data-bs-target لفتح المودال --}}
                            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill py-2 px-3 delete-banner-btn" data-id="{{ $banner->id }}" data-bs-toggle="modal" data-bs-target="#deleteConfirmationModal">حذف</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-4 px-4 text-center text-dynamic">لا يوجد بانرات لعرضها حالياً.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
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
        هل أنت متأكد من أنك تريد حذف هذا البانر؟
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
        <button type="button" class="btn btn-danger" id="confirmDeleteBtn">تأكيد الحذف</button>
      </div>
    </div>
  </div>
</div>

@endsection

