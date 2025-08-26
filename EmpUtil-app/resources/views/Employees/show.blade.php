@extends('layout')
@section('content')
 
 
<div class="card">
  <div class="card-header">Employee Page</div>
    <div class="card-body">
      <h1 class="card-title">Name : {{ $employee->name }}</h1></br></br>
      <h3 class="card-text">Employee ID : {{ $employee->emp_id }}</h3></br>
      <h3 class="card-text">Title : {{ $employee->title }}</h3></br>
      <h3 class="card-text">Employee Type : {{ $employee->employee_type }}</h3></br>
      <h3 class="card-text">Location  : {{ $employee->location }}</h3></br>
      <h3 class="card-text">Hire Date : {{ $employee->hire_date }}</h3></br>
      <h3 class="card-text">Term Date : {{ $employee->term_date }}</h3>
    
          
    </div>
       
    
  
  </div>
</div>

@endsection