@extends('layout')
@section('content')
 
 
<div class="card">
  <div class="card-header">Hour Page</div>
  <div class="card-body">
   
 
    <div class="card-body" style="width: 100%; padding: 20px; box-sizing: border-box;">

        <div class="info-row" style="display: grid; grid-template-columns: 1fr 1fr; align-items: center; margin-bottom: 10px;">
            <h3 class="card-text">Employee ID : {{ $hour->emp_id }}</h3>
            <h3 class="card-text">Division : {{ $hour->Division }}</h3>
        </div></br>

        <div class="info-row" style="display: grid; grid-template-columns: 1fr 1fr; align-items: center; margin-bottom: 10px;">
            <h3 class="card-text">Task ID : {{ $hour->TaskID }}</h3>
            <h3 class="card-text">Job ID : {{ $hour->JobID }}</h3>
        </div></br>

        <div class="info-row" style="display: grid; grid-template-columns: 1fr 1fr; align-items: center; margin-bottom: 10px;">
            <h3 class="card-text">Period Start : {{ $hour->PeriodStart }}</h3>
            <h3 class="card-text">Period End : {{ $hour->PeriodEnd }}</h3>
        </div></br>

        <div class="info-row" style="display: grid; grid-template-columns: 1fr 1fr; align-items: center; margin-bottom: 10px;">
            <h3 class="card-text">Hours : {{ $hour->hours }}</h3>
            <h3 class="card-text">Pay Type : {{ $hour->PayType }}</h3>
        </div></br>

        <div class="info-row" style="display: grid; grid-template-columns: 1fr 1fr; align-items: center; margin-bottom: 10px;">
            <h3 class="card-text">Hourly Rate : {{ $hour->HourlyRate }}</h3>
            <h3 class="card-text">Hourly Cost : {{ $hour->HourlyCost }}</h3>
        </div></br>

        <div class="info-row" style="display: grid; grid-template-columns: 1fr 1fr; align-items: center; margin-bottom: 10px;">
            <h3 class="card-text">Total Hours : {{ $hour->TotalHours }}</h3>
            <h3 class="card-text">Total Hours Billed : {{ $hour->TotalHoursBilled }}</h3>
        </div></br>

        <div class="info-row" style="display: grid; grid-template-columns: 1fr 1fr; align-items: center; margin-bottom: 10px;">
            <h3 class="card-text">Timesheet ID : {{ $hour->TimesheetID }}</h3>
            <h3 class="card-text">Timesheet Batch ID : {{ $hour->TimesheetBatchID }}</h3>
        </div>

        
    </div>





       
    </hr>
  
  </div>
</div>

@endsection