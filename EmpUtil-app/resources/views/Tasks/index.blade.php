@extends('layout')

@section('content')
    
    <div class="card">
        <div class="card-header">
            <h2>Task List</h2>
        </div>
        <div class="card-body">
            
            @auth
                @if(auth()->user()->hasRole('admin'))
                    <a href="{{ url('/tasks/create') }}" class="btn btn-success btn-sm" title="Add New Task">
                        <i class="fa fa-plus" aria-hidden="true"></i> Add New
                    </a>
                @endif

                <br/><br/>
                
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Task ID</th>
                                <th>Category</th>
                                @if(auth()->user()->hasRole('admin'))
                                    <th>Action</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tasks as $item)
                                <tr>
                                    <td>{{ $item->task_id }}</td>
                                    <td>{{ $item->category }}</td>
                                    
                                    @if(auth()->user()->hasRole('admin'))
                                        <td>
                                            <a href="{{ url('/tasks/' . $item->id . '/edit') }}" title="Edit Task" class="btn btn-primary btn-sm"><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Edit</a>
                                            <form method="POST" action="{{ url('/tasks' . '/' . $item->id) }}" accept-charset="UTF-8" style="display:inline">
                                                {{ method_field('DELETE') }}
                                                {{ csrf_field() }}
                                                <button type="submit" class="btn btn-danger btn-sm" title="Delete Task" onclick="return confirm(&quot;Confirm delete?&quot;)"><i class="fa fa-trash-o" aria-hidden="true"></i> Delete</button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @else
                <p>You must be logged in to view this content.</p>
            @endauth
            
        </div>
    </div>

@endsection
