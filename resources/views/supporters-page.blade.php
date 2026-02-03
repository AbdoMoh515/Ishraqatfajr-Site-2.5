@extends('layouts.Home')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-4 text-dynamic">من يدعمنا</h1>
    <p class="text-center mb-5 text-muted">هؤلاء هم الداعمون الكرام الذين يساهمون في نجاح إشراقة فجر.</p>

    <div class="row row-cols-1 row-cols-md-3 g-4">
        @foreach ($supporters as $supporter)
        <div class="col">
            <div class="card h-100 shadow-sm text-center border-0 card-dynamic-bg text-dynamic">
                @if($supporter->image)
                    <img src="{{ asset('images/supporters/' . $supporter->image) }}" class="card-img-top mx-auto mt-3 rounded-circle" alt="{{ $supporter->name }}" style="width: 120px; height: 120px; object-fit: cover;">
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $supporter->name }}</h5>
                    <p class="card-text" style="white-space: pre-line;">{{ $supporter->bio }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- عرض روابط التنقل بين الصفحات --}}
    <div class="mt-4 d-flex justify-content-center">
        {{ $supporters->links() }}
    </div>

</div>
@endsection
