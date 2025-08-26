@extends('layout')
@section('content')
 
<div class="card">
    <div class="card-header">Hour Page</div>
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

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

      
        <form action="{{ route($routePrefix . 'hours.store') }}" method="post">
            {{ csrf_field() }}

            <label for="emp_id">Employee ID :</label>
            <input type="text" name="emp_id" id="emp_id" class="form-control" placeholder="ENTER EMPLOYEE'S ID" value="{{ old('emp_id') }}" /><br>

            <label for="TaskID">Task ID :</label>
            <input type="text" name="TaskID" id="TaskID" class="form-control" placeholder="ENTER TASK'S ID" value="{{ old('TaskID') }}" /><br>

            <label for="JobID">JOB ID :</label>
            <input type="text" name="JobID" id="JobID" class="form-control" placeholder="ENTER JOB'S ID" value="{{ old('JobID') }}" /><br>

            <label for="Division">Division :</label>
            <select name="Division" id="Division" class="form-control">
                <option value="" {{ old('Division') == '' ? 'selected' : '' }}>PLEASE CHOOSE ONE</option>
                <option value="1001 Technology" {{ old('Division') == '1001 Technology' ? 'selected' : '' }}>1001 TECHNOLOGY</option>
                <option value="2001 Accounting" {{ old('Division') == '2001 Accounting' ? 'selected' : '' }}>2001 ACCOUNTING</option>
                <option value="3001 Management" {{ old('Division') == '3001 Management' ? 'selected' : '' }}>3001 MANAGEMENT</option>
            </select><br>

            <label for="PeriodStart">Period Start :</label>
            <input type="date" name="PeriodStart" id="PeriodStart" class="form-control" value="{{ old('PeriodStart') }}" /><br>

            <label for="PeriodEnd">Period End :</label>
            <input type="date" name="PeriodEnd" id="PeriodEnd" class="form-control" value="{{ old('PeriodEnd') }}" /><br>

            <label for="hours">Hours :</label>
            <input type="text" name="hours" id="hours" class="form-control" placeholder="ENTER HOURS" value="{{ old('hours') }}" /><br>

            <label for="PayType">PayType :</label>
            <select name="PayType" id="PayType" class="form-control">
                <option value="" {{ old('PayType') == '' ? 'selected' : '' }}>PLEASE CHOOSE ONE</option>
                <option value="SALARY" {{ old('PayType') == 'SALARY' ? 'selected' : '' }}>SALARY</option>
                <option value="HOURLY" {{ old('PayType') == 'HOURLY' ? 'selected' : '' }}>HOURLY</option>
                <option value="SUB-CONTRACTOR" {{ old('PayType') == 'SUB-CONTRACTOR' ? 'selected' : '' }}>SUB-CONTRACTOR</option>
                <option value="CONSULTANT" {{ old('PayType') == 'CONSULTANT' ? 'selected' : '' }}>CONSULTANT</option>
            </select><br>

            <label for="HourlyRate">Hourly Rate :</label>
            <input type="text" name="HourlyRate" id="HourlyRate" class="form-control" placeholder="ENTER HOURLY RATE" value="{{ old('HourlyRate') }}" /><br>

            <label for="HourlyCost">Hourly Cost :</label>
            <input type="text" name="HourlyCost" id="HourlyCost" class="form-control" placeholder="ENTER HOURLY COST" value="{{ old('HourlyCost') }}" /><br>

            <label for="TotalHours">Total Hours :</label>
            <input type="text" name="TotalHours" id="TotalHours" class="form-control" placeholder="ENTER TOTAL HOURS" value="{{ old('TotalHours') }}" /><br>

            <label for="TotalHoursBilled">Total Hours Billed :</label>
            <input type="text" name="TotalHoursBilled" id="TotalHoursBilled" class="form-control" placeholder="ENTER TOTAL HOURS BILLED" value="{{ old('TotalHoursBilled') }}" /><br>

            <label for="TimesheetID">Timesheet ID :</label>
            <input type="text" name="TimesheetID" id="TimesheetID" class="form-control" placeholder="ENTER TIMESHEET'S ID" value="{{ old('TimesheetID') }}" /><br>

            <label for="TimesheetBatchID">Timesheet Batch ID :</label>
            <input type="text" name="TimesheetBatchID" id="TimesheetBatchID" class="form-control" placeholder="ENTER TIMESHEET BATCH'S ID" value="{{ old('TimesheetBatchID') }}" /><br>

            <input type="submit" class="btn btn-primary" value="Add New Hour" />

        </form>
   
    </div>
</div>
 
@stop
