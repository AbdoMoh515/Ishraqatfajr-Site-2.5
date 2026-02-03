@extends('layouts.Home')

@section('content')
<div class="container py-5 text-center">
    <h2 class="mb-4">تأكيد البريد الإلكتروني</h2>
    <p class="mb-4">لقد قمنا بإرسال رابط التحقق إلى بريدك الإلكتروني.</p>

    @if (session('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="btn btn-warning">إعادة إرسال رابط التحقق</button>
    </form>
</div>
@endsection
