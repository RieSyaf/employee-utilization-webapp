@extends('layout')
@section('content')
 
<div class="card">
  <div class="card-header">Task Page</div>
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
      
      <form action="{{ url('tasks') }}" method="post">
        


        {{ csrf_field() }}
        <label for="task_id">Task ID :</label>
        <input type="text" name="task_id" id="task_id" class="form-control" placeholder="ENTER TASK'S ID" /></br>

        <label for="category">Category :</label>
        <select name="category" id="category" class="form-control">
            <option value="" selected>PLEASE CHOOSE ONE</option>
            <option value="PTO">PTO</option>
            <option value="INT ADMIN">INT ADMIN</option>
            <option value="BILLABLE">BILLABLE</option>
            <option value="SALES SUPPORT">SALES SUPPORT</option>\
            <option value="TRAINING">TRAINING</option>
            <option value="PNB">PNB</option>
            <option value="BENCH">BENCH</option>
            <option value="SALES PURSUIT">SALES PURSUIT</option>
            <option value="OTHER">OTHER</option>
        </select></br>
        <input type="submit" class="btn btn-primary" value="Add New Task" />

    </form>
   
  </div>
</div>
 
@stop