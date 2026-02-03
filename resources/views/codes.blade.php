@extends('layouts.Dash')

@section('content')
    @php
        $audios = App\Models\Code::paginate(10);
        $modules = App\Models\Course::all();
    @endphp
    <div class="container py-5">
        <div class="card">
            <div class="text-white card-header bg-primary">
                <h4 class="mb-0">قائمة  الاكواد</h4>
            </div>
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="thead-dark">
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">الكود</th>
                                <th scope="col">الكورس</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($audios as $student)
                                <tr>
                                    <td>{{ $student->id }}</td>
                                    <td>{{ $student->code }}</td>
                                    <td>{{ $student->course->name ?? 'N/A' }}</td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center">
                        {{ $audios->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container py-5">
        <div class="card">
            <div class="text-white card-header bg-primary">
                <h4 class="mb-0">اضافة  اكواد</h4>
            </div>

            <div class="card-body">

                <form action="{{route('code.store')}}" method="POST">
                    @csrf
                    <div class="form-group my-9">
                        <label for="exam_title"> عدد الاكواد :</label>
                        <input type="number" class="form-control" id="exam_title" name="count" required>
                    </div>

                    <div class="form-group my-9">
                        <select type="text" class="form-control " id="exam_title" name="course_id" required>
                            @foreach ($modules as $item )
                                <option value="{{$item->id}}">{{$item->name}}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-dark my-9" >اضافة  الاكواد</button>

                </form>
                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            </div>
        </div>
    </div>

@endsection
