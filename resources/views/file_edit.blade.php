@extends('layouts.Dash')

@section('content')
<div class="container py-5">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Edit File: {{ $file->name }}</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('file.update', $file->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="editFileName" class="form-label">File Name</label>
                    <input type="text" class="form-control" id="editFileName" name="name" value="{{ $file->name }}" required>
                </div>
                <div class="mb-3">
                    <label for="editFileUpload" class="form-label">Replace File (optional)</label>
                    <input type="file" class="form-control" id="editFileUpload" name="file_path">
                    <small class="form-text text-muted">Current file: {{ basename($file->file_path) }}</small>
                </div>

                {{-- New: Module Selection --}}
                <div class="mb-3">
                    <label for="editFileModule" class="form-label">Change Module (optional)</label>
                    <select id="editFileModule" name="module_id" class="form-select">
                        <option value="">Do not change module</option>
                        @foreach ($modulesInSameLesson as $module)
                            <option value="{{ $module->id }}" {{ $file->module_id == $module->id ? 'selected' : '' }}>
                                {{ $module->name }}
                            </option>
                        @endforeach
                    </select>
                    <small class="form-text text-muted">Current module: {{ $file->module->name ?? 'N/A' }}</small>
                </div>

                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="{{ route('file.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection

{{-- No specific JavaScript push needed for this page as it's directly populated by the controller --}}
{{-- However, if you wanted to dynamically load modules based on a lesson selection on this page,
     you would add a similar script block here as in file.blade.php.
     For now, the controller passes all relevant modules. --}}
