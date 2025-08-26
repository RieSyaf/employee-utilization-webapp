@extends('layout')
@section('content')

<div class="card">
    <div class="card-header">Employee Page</div>
    <div class="card-body">

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

            <form action="{{ route($routePrefix . 'employees.store') }}" method="post">
                {{ csrf_field() }}

                <label for="emp_id">Employee ID :</label>
                <input type="text" name="emp_id" id="emp_id" class="form-control" placeholder="ENTER EMPLOYEE'S ID" value="{{ old('emp_id') }}" /><br>

                <label for="name">Name :</label>
                <input type="text" name="name" id="name" class="form-control" placeholder="ENTER EMPLOYEE'S NAME" value="{{ old('name') }}" /><br>

                <label for="title">Employee Title :</label>
                <select name="title" id="title" class="form-control">
                    <option value="" {{ old('title') == '' ? 'selected' : '' }}>PLEASE CHOOSE ONE</option>
                    <option value="CONSULTANT" {{ old('title') == 'CONSULTANT' ? 'selected' : '' }}>CONSULTANT</option>
                    <option value="SALES" {{ old('title') == 'SALES' ? 'selected' : '' }}>SALES</option>
                    <option value="ADMIN" {{ old('title') == 'ADMIN' ? 'selected' : '' }}>ADMIN</option>
                    <option value="DELIVERY MGR" {{ old('title') == 'DELIVERY MGR' ? 'selected' : '' }}>DELIVERY MGR</option>
                    <option value="RECRUITER" {{ old('title') == 'RECRUITER' ? 'selected' : '' }}>RECRUITER</option>
                    <option value="HR MGR" {{ old('title') == 'HR MGR' ? 'selected' : '' }}>HR MGR</option>
                    <option value="CFO" {{ old('title') == 'CFO' ? 'selected' : '' }}>CFO</option>
                    <option value="VP" {{ old('title') == 'VP' ? 'selected' : '' }}>VP</option>
                    <option value="IT" {{ old('title') == 'IT' ? 'selected' : '' }}>IT</option>
                </select><br>
                
                <label for="employee_type">Employee Type :</label>
                <select name="employee_type" id="employee_type" class="form-control">
                    <option value="" {{ old('employee_type') == '' ? 'selected' : '' }}>PLEASE CHOOSE ONE</option>
                    <option value="CONSULTANT" {{ old('employee_type') == 'CONSULTANT' ? 'selected' : '' }}>CONSULTANT</option>
                    <option value="SALARY" {{ old('employee_type') == 'SALARY' ? 'selected' : '' }}>SALARY</option>
                    <option value="ADMINISTRATOR" {{ old('employee_type') == 'ADMINISTRATOR' ? 'selected' : '' }}>ADMINISTRATOR</option>
                    <option value="SUB-CONTRACTOR" {{ old('employee_type') == 'SUB-CONTRACTOR' ? 'selected' : '' }}>SUB-CONTRACTOR</option>
                    <option value="ASSOCIATE" {{ old('employee_type') == 'ASSOCIATE' ? 'selected' : '' }}>ASSOCIATE</option>
                    <option value="HOURLY" {{ old('employee_type') == 'HOURLY' ? 'selected' : '' }}>HOURLY</option>
                </select><br>

                <label for="location">Employee Location :</label>
                <select name="location" id="location" class="form-control">
                    <option value="" {{ old('location') == '' ? 'selected' : '' }}>PLEASE CHOOSE ONE</option>
                    <option value="Charlotte" {{ old('location') == 'Charlotte' ? 'selected' : '' }}>CHARLOTTE</option>
                    <option value="Nashville" {{ old('location') == 'Nashville' ? 'selected' : '' }}>NASHVILLE</option>
                    <option value="Cleveland" {{ old('location') == 'Cleveland' ? 'selected' : '' }}>CLEVELAND</option>
                </select><br>

                <label for="term_date">Employee Term Date :</label>
                <input type="date" name="term_date" id="term_date" class="form-control" value="{{ old('term_date') }}" /><br>

                <label for="hire_date">Employee Hire Date :</label>
                <input type="date" name="hire_date" id="hire_date" class="form-control" value="{{ old('hire_date') }}" /><br>

                <input type="submit" class="btn btn-primary" value="Register Employee" />

            </form>
   
    </div>
</div>

@endsection
