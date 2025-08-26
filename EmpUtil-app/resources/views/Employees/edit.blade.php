@extends('layout')
@section('content')
 
<div class="card">
    <div class="card-header">Edit Page</div>
    <div class="card-body">


        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
      
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
      
        <form action="{{ route($routePrefix . 'employees.update', ['employee' => $employee->emp_id]) }}" method="post">
            {!! csrf_field() !!}
            @method("PATCH")

            <input type="hidden" name="id" id="id" value="{{ $employee->id }}" />

            <label>Name</label><br>
            <input type="text" name="name" id="name" value="{{ old('name', $employee->name) }}" class="form-control"><br>

            <label>Employee ID</label><br>
            <input type="text" name="emp_id" id="emp_id" value="{{ old('emp_id', $employee->emp_id) }}" class="form-control"><br>

            <label>Employee Title</label><br>
            <select name="title" id="title" class="form-control">
                <option value="" {{ old('title', $employee->title) == '' ? 'selected' : '' }}>PLEASE CHOOSE ONE</option>
                <option value="CONSULTANT" {{ old('title', $employee->title) == 'CONSULTANT' ? 'selected' : '' }}>CONSULTANT</option>
                <option value="SALES" {{ old('title', $employee->title) == 'SALES' ? 'selected' : '' }}>SALES</option>
                <option value="ADMIN" {{ old('title', $employee->title) == 'ADMIN' ? 'selected' : '' }}>ADMIN</option>
                <option value="DELIVERY MGR" {{ old('title', $employee->title) == 'DELIVERY MGR' ? 'selected' : '' }}>DELIVERY MGR</option>
                <option value="RECRUITER" {{ old('title', $employee->title) == 'RECRUITER' ? 'selected' : '' }}>RECRUITER</option>
                <option value="HR MGR" {{ old('title', $employee->title) == 'HR MGR' ? 'selected' : '' }}>HR MGR</option>
                <option value="CFO" {{ old('title', $employee->title) == 'CFO' ? 'selected' : '' }}>CFO</option>
                <option value="VP" {{ old('title', $employee->title) == 'VP' ? 'selected' : '' }}>VP</option>
                <option value="IT" {{ old('title', $employee->title) == 'IT' ? 'selected' : '' }}>IT</option>
            </select><br>
            
            <label>Employee Type</label><br>
            <select name="employee_type" id="employee_type" class="form-control">
                <option value="" {{ old('employee_type', $employee->employee_type) == '' ? 'selected' : '' }}>PLEASE CHOOSE ONE</option>
                <option value="CONSULTANT" {{ old('employee_type', $employee->employee_type) == 'CONSULTANT' ? 'selected' : '' }}>CONSULTANT</option>
                <option value="SALARY" {{ old('employee_type', $employee->employee_type) == 'SALARY' ? 'selected' : '' }}>SALARY</option>
                <option value="ADMINISTRATOR" {{ old('employee_type', $employee->employee_type) == 'ADMINISTRATOR' ? 'selected' : '' }}>ADMINISTRATOR</option>
                <option value="SUB-CONTRACTOR" {{ old('employee_type', $employee->employee_type) == 'SUB-CONTRACTOR' ? 'selected' : '' }}>SUB-CONTRACTOR</option>
                <option value="ASSOCIATE" {{ old('employee_type', $employee->employee_type) == 'ASSOCIATE' ? 'selected' : '' }}>ASSOCIATE</option>
                <option value="HOURLY" {{ old('employee_type', $employee->employee_type) == 'HOURLY' ? 'selected' : '' }}>HOURLY</option>
            </select><br>

            <label>Location</label><br>
            <select name="location" id="location" class="form-control">
                <option value="" {{ old('location', $employee->location) == '' ? 'selected' : '' }}>PLEASE CHOOSE ONE</option>
                <option value="Charlotte" {{ old('location', $employee->location) == 'Charlotte' ? 'selected' : '' }}>CHARLOTTE</option>
                <option value="Nashville" {{ old('location', $employee->location) == 'Nashville' ? 'selected' : '' }}>NASHVILLE</option>
                <option value="Cleveland" {{ old('location', $employee->location) == 'Cleveland' ? 'selected' : '' }}>CLEVELAND</option>
            </select><br>

            <label>Hire Date</label><br>
            <input type="date" name="hire_date" id="hire_date" value="{{ old('hire_date', $employee->hire_date) }}" class="form-control"><br>

            <label>Term Date</label><br>
            <input type="date" name="term_date" id="term_date" value="{{ old('term_date', $employee->term_date) }}" class="form-control"><br>

            <input type="submit" value="Update" class="btn btn-success"><br>
        </form>

    </div>
</div>
 
@stop
