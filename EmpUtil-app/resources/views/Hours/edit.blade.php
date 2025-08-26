@extends('layout')
@section('content')
 
<div class="card">
    <div class="card-header">Edit Hour</div>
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

        <form action="{{ route($routePrefix . 'hours.update', ['hour' => $hour->id]) }}" method="post">

            {!! csrf_field() !!}
            @method("PATCH")

            <input type="hidden" name="id" id="id" value="{{ $hour->id }}" />

            <label>Employee ID</label><br>
            <input type="text" name="emp_id" id="emp_id" value="{{ old('emp_id', $hour->emp_id) }}" class="form-control"><br>

            <label>Task ID</label><br>
            <input type="text" name="TaskID" id="TaskID" value="{{ old('TaskID', $hour->TaskID) }}" class="form-control"><br>

            <label>Job ID</label><br>
            <input type="text" name="JobID" id="JobID" value="{{ old('JobID', $hour->JobID) }}" class="form-control"><br>

            <label>Division</label><br>
            <select name="Division" id="Division" class="form-control">
                <option value="1001 Technology" {{ old('Division', $hour->Division) == '1001 Technology' ? 'selected' : '' }}>1001 TECHNOLOGY</option>
                <option value="2001 Accounting" {{ old('Division', $hour->Division) == '2001 Accounting' ? 'selected' : '' }}>2001 ACCOUNTING</option>
                <option value="3001 Management" {{ old('Division', $hour->Division) == '3001 Management' ? 'selected' : '' }}>3001 MANAGEMENT</option>
            </select><br>

            <label>Period Start</label><br>
            <input type="date" name="PeriodStart" id="PeriodStart" value="{{ old('PeriodStart', $hour->PeriodStart) }}" class="form-control"><br>

            <label>Period End</label><br>
            <input type="date" name="PeriodEnd" id="PeriodEnd" value="{{ old('PeriodEnd', $hour->PeriodEnd) }}" class="form-control"><br>

            <label>Hours</label><br>
            <input type="text" name="hours" id="hours" value="{{ old('hours', $hour->hours) }}" class="form-control"><br>

            <label>Hourly Cost</label><br>
            <input type="text" name="HourlyCost" id="HourlyCost" value="{{ old('HourlyCost', $hour->HourlyCost) }}" class="form-control"><br>

            <label>Hourly Rate</label><br>
            <input type="text" name="HourlyRate" id="HourlyRate" value="{{ old('HourlyRate', $hour->HourlyRate) }}" class="form-control"><br>

            <label>Total Hours Billed</label><br>
            <input type="text" name="TotalHoursBilled" id="TotalHoursBilled" value="{{ old('TotalHoursBilled', $hour->TotalHoursBilled) }}" class="form-control"><br>

            <label>Timesheet Batch ID</label><br>
            <input type="text" name="TimesheetBatchID" id="TimesheetBatchID" value="{{ old('TimesheetBatchID', $hour->TimesheetBatchID) }}" class="form-control"><br>

            <label>Timesheet ID</label><br>
            <input type="text" name="TimesheetID" id="TimesheetID" value="{{ old('TimesheetID', $hour->TimesheetID) }}" class="form-control"><br>

            <label>Total Hours</label><br>
            <input type="text" name="TotalHours" id="TotalHours" value="{{ old('TotalHours', $hour->TotalHours) }}" class="form-control"><br>

            <label>Pay Type</label><br>
            <select name="PayType" id="PayType" class="form-control">
                <option value="SALARY" {{ old('PayType', $hour->PayType) == 'SALARY' ? 'selected' : '' }}>SALARY</option>
                <option value="HOURLY" {{ old('PayType', $hour->PayType) == 'HOURLY' ? 'selected' : '' }}>HOURLY</option>
                <option value="SUB-CONTRACTOR" {{ old('PayType', $hour->PayType) == 'SUB-CONTRACTOR' ? 'selected' : '' }}>SUB-CONTRACTOR</option>
                <option value="CONSULTANT" {{ old('PayType', $hour->PayType) == 'CONSULTANT' ? 'selected' : '' }}>CONSULTANT</option>
            </select><br>

            <input type="submit" value="Update" class="btn btn-success"><br>
        </form>

    </div>
</div>
 
@stop
