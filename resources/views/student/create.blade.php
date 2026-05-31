@extends('include.common_template')
@section('title',"Create Student")
@section('content')
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Student Form</h4>
        </div>
        <div class="card-body">
            <form action="{{ url('/student/save') }}" method="POST">
                @csrf
                @if(isset($student))
    <input type="hidden" name="id" value="{{ $student->id }}">
@endif
                <div class="row mb-3 align-items-center">
                    <label class="col-md-3 col-form-label">
                        Student Name
                    </label>
                    <div class="col-md-9">
                        <input type="text" name="name" class="form-control" value="{{ $student->name ?? '' }}">
                    </div>
                </div>
                <div class="row mb-3 align-items-center">
                    <label class="col-md-3 col-form-label">
                        Gender
                    </label>
                    <div class="col-md-9">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" value="Male" @if(($student->gender ?? '') == 'Male') checked @endif>
                            <label class="form-check-label">
                                Male
                            </label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" value="Female" @if(($student->gender ?? '') == 'Female') checked @endif>
                            <label class="form-check-label">
                                Female
                            </label>
                        </div>
                    </div>
                </div>
                <div class="row mb-3 align-items-center">
                    <label class="col-md-3 col-form-label">
                        Date of Birth
                    </label>
                    <div class="col-md-9">
                        <input type="date" name="dob" class="form-control" value="{{ $student->dob ?? '' }}">
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label class="col-md-3 col-form-label">
                        Register Number
                    </label>
                    <div class="col-md-9">
                        <input type="text" name="reg_no" class="form-control" value="{{ $student->reg_no ?? '' }}">
                    </div>
                </div>
                <div class="row mb-3 align-items-center">
    <label class="col-md-3 col-form-label">
        Department
    </label>
    <div class="col-md-9">
        <select name="department" class="form-select">
            <option value="">-- Select Department --</option>
            <option @if(($student->department ?? '') == 'CSE') selected @endif>CSE</option>
            <option @if(($student->department ?? '') == 'IT') selected @endif>IT</option>
            <option @if(($student->department ?? '') == 'ECE') selected @endif>ECE</option>
            <option @if(($student->department ?? '') == 'EEE') selected @endif>EEE</option>
       </select>
    </div>
</div>
                <div class="row mb-3 align-items-center">
                    <label class="col-md-3 col-form-label">
                        Notes
                    </label>
                    <div class="col-md-9">
                        <textarea name="notes" class="form-control" rows="4" >{{ $student->notes ?? '' }}</textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-9 offset-md-3">
                        <button type="submit" class="btn btn-success">
                            Save Student
                        </button>
                        <a href="/students/view" class="btn btn-secondary">
                            Back
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection