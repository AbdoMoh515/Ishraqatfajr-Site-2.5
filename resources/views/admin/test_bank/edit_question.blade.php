@extends('layouts.Dash')

@section('content')
<div class="card mb-4">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0">تعديل السؤال رقم: {{ $question->question_number }}</h5>
        <p class="mb-0">المادة: {{ $question->testBankSubject->name }}</p>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.test_bank.questions.update', $question->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <!-- Question Text -->
            <div class="mb-3">
                <label class="form-label">نص السؤال</label>
                <textarea name="question_text" class="form-control text-start" rows="5" lang="en" dir="ltr" required>{{ old('question_text', $question->question) }}</textarea>
            </div>

            <!-- Choices -->
            <div class="mb-3">
                <label class="form-label">الخيارات</label>
                @foreach($question->testBankChoices as $choice)
                <div class="input-group mb-2">
                    <div class="input-group-text">
                        <input class="form-check-input mt-0" type="radio" name="correct_choice" value="{{ $choice->id }}" 
                            {{ $choice->is_correct ? 'checked' : '' }} required>
                    </div>
                    <input type="text" name="choices[{{ $choice->id }}][text]" class="form-control text-start" lang="en" dir="ltr" 
                           value="{{ old('choices.'.$choice->id.'.text', $choice->choice_text) }}" required>
                </div>
                @endforeach
            </div>

            <button type="submit" class="btn btn-warning">حفظ التعديلات</button>
            <a href="{{ route('admin.test_bank.index') }}" class="btn btn-secondary">إلغاء</a>
        </form>
    </div>
</div>
@endsection