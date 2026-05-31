@extends('include.common_template')
@section('title',"View Student")
@section('content')

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Search Student</h4>
            <a href="/student/create" class="btn btn-success btn-sm">
                Add Student
            </a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>DOB</th>
                        <th>Register No</th>
                        <th>Department</th>
                        <th>Notes</th>
                        <th>Status</th>
                        <th width="180">Options</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($datas as $data)
                    <tr>
                        <td>{{ $data->id }}</td>
                        <td>{{ $data->name }}</td>
                        <td>{{ $data->gender }}</td>
                        <td>{{ $data->dob }}</td>
                        <td>{{ $data->reg_no }}</td>
                        <td>{{ $data->department }}</td>
                        <td>{{ $data->notes }}</td>
                        <td>

                            @if($data->is_active == 1)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </td>
                        <td>

                            <!-- Edit -->
                            <a href="/student/{{$data->id}}/edit" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <!-- Delete -->
                            <a href="javascript:void(0)" onclick="if(confirm('Are you sure to delete?')) window.location='/student/{{$data->id}}/delete';" class="btn btn-sm btn-danger">
                                 <i class="bi bi-trash"></i>
                            </a>
                            <a href="/student/{{$data->id}}/lock" class="btn btn-sm btn-secondary">
                                @if($data->is_active == 1)
                                    <i class="bi bi-unlock-fill"></i>
                                @else
                                    <i class="bi bi-lock-fill"></i>
                                @endif
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection