@extends('layouts.Home')

@section('content')
<div class="container py-5">
    {{-- Added text-dynamic for dynamic color --}}
    <h1 class="text-center mb-4 text-dynamic">تواصل معنا</h1>
    {{-- text-muted is already handled --}}
    <p class="text-center mb-5 text-muted">نسعد بتواصلك معنا لأي استفسارات، مقترحات أو دعم.</p>

    <div class="row justify-content-center">
        <div class="col-md-8">
            {{-- Removed dark:bg-dark. auth-box styling is now in home-style.css --}}
            <form action="{{ route('contact.submit') }}" method="POST" class="p-4 border rounded shadow-sm bg-light auth-box text-start">
                @csrf

                <div class="mb-3">
                    {{-- Added form-label-dynamic for dynamic label color --}}
                    <label for="name" class="form-label form-label-dynamic">الاسم الكامل</label>
                    {{-- Input fields are handled by .auth-section input.form-control --}}
                    <input type="text" class="form-control" id="name" name="name" placeholder="اكتب اسمك هنا" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label form-label-dynamic">البريد الإلكتروني</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="example@email.com" required>
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label form-label-dynamic">رسالتك</label>
                    {{-- Textarea also handled by .auth-section textarea.form-control --}}
                    <textarea class="form-control" id="message" name="message" rows="5" placeholder="اكتب رسالتك هنا..." required></textarea>
                </div>

                {{-- Changed button class to btn-auth-primary for consistent styling --}}
                <button type="submit" class="btn btn-auth-primary w-100">إرسال</button>
            </form>
        </div>
    </div>

    {{-- وسائل التواصل --}}
    <div class="text-center mt-5">
        {{-- Added text-muted for dynamic color --}}
        <p class="mb-2 text-muted">أو تواصل معنا عبر:</p>
        {{-- Changed btn-outline-primary to a new class for dynamic styling --}}
        <a href="https://t.me/IshraqatFajr_GM_2nd_batch_admin" class="btn btn-social-contact mx-2"><i class="fab fa-telegram"></i> تيليجرام</a>
        <a href="https://wa.me/201559586896" class="btn btn-social-contact mx-2"><i class="fab fa-whatsapp"></i> واتساب</a>
    </div>
</div>
@endsection
