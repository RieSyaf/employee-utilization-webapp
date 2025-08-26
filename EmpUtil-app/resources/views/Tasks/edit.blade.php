@extends('layout')
@section('content')
 
<div class="card">
  <div class="card-header">Edit Page</div>
  <div class="card-body">
      
  <form action="{{ url('tasks/' . $task->id) }}" method="post">
        {!! csrf_field() !!}
        @method("PATCH")


        <label>Task ID</label></br>
        <input type="text" name="task_id" id="task_id" value="{{ $task->task_id }}" class="form-control"></br>

        <label>Category</label><br>
        <select name="category" id="category" class="form-control">
            <option value="" selected>PLEASE CHOOSE ONE</option>
            <option value="PTO" {{ $task->category == 'PTO' ? 'selected' : '' }}>PTO</option>
            <option value="Int Admin" {{ $task->category == 'INT ADMIN' ? 'selected' : '' }}>INT ADMIN</option>
            <option value="Billable" {{ $task->category == 'BILLABLE' ? 'selected' : '' }}>BILLABLE</option>
            <option value="Sales Support" {{ $task->category == 'SALES SUPPORT' ? 'selected' : '' }}>SALES SUPPORT</option>
            <option value="Training" {{ $task->category == 'TRAINING' ? 'selected' : '' }}>TRAINING</option>
            <option value="PNB" {{ $task->category == 'PNB' ? 'selected' : '' }}>PNB</option>
            <option value="Bench" {{ $task->category == 'BENCH' ? 'selected' : '' }}>BENCH</option>
            <option value="Sales Pursuit" {{ $task->category == 'SALES PURSUIT' ? 'selected' : '' }}>SALES PURSUIT</option>
            <option value="Other" {{ $task->category == 'OTHER' ? 'selected' : '' }}>OTHER</option>
        </select><br>

        

        <input type="submit" value="Update" class="btn btn-success"></br>
    </form>

   
  </div>
</div>
 
@stop