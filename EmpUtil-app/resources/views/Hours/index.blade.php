@extends('layout')

@section('content')

<div class="card">
    <div class="card-header">
        <h2>Hours List</h2>
    </div>
    <div class="card-body">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <form action="{{ route($routePrefix . 'hours.index') }}" method="GET">
            <div class="input-group mb-3">
                <input type="text" name="search" class="form-control" placeholder="Search Keyword" value="{{ request()->get('search') }}">
                <div class="input-group-append">
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>
            </div>
        </form>
        <a href="{{ route($routePrefix . 'hours.create') }}" class="btn btn-success btn-sm" title="Add New Hour">
            <i class="fa fa-plus" aria-hidden="true"></i> Add New
        </a>
        <br/>
        <br/>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Employee ID</th>
                        <th>Task ID</th>
                        <th>Job ID</th>
                        <th>Period Start</th>
                        <th>Period End</th>
                        <th>
                            <a href="{{ route($routePrefix . 'hours.index') }}" class="text-dark">Total Hours Billed</a>
                            @if($sortField == 'total_hours_asc')
                                <i class="fa fa-sort-alpha-up ml-1"></i>
                            @elseif($sortField == 'total_hours_desc')
                                <i class="fa fa-sort-alpha-down ml-1"></i>
                            @else
                                <i class="fa fa-sort ml-1"></i>
                            @endif
                        </th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($hours as $item)
                    <tr>
                        <td>{{ $item->emp_id }}</td>
                        <td>{{ $item->TaskID }}</td>
                        <td>{{ $item->JobID }}</td>
                        <td>{{ $item->PeriodStart }}</td>
                        <td>{{ $item->PeriodEnd }}</td>
                        <td>{{ $item->TotalHoursBilled }}</td>
                        <td>
                            <a href="{{ route($routePrefix . 'hours.show', $item->id) }}" title="View Hour"><button class="btn btn-info btn-sm"><i class="fa fa-eye" aria-hidden="true"></i> View</button></a>
                            <a href="{{ route($routePrefix . 'hours.edit', $item->id) }}" title="Edit Hour"><button class="btn btn-primary btn-sm"><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Edit</button></a>
                            @if($routePrefix != 'manager.')
                                <form method="POST" action="{{ route($routePrefix . 'hours.destroy', $item->id) }}" accept-charset="UTF-8" style="display:inline">
                                    {{ method_field('DELETE') }}
                                    {{ csrf_field() }}
                                    <button type="submit" class="btn btn-danger btn-sm" title="Delete Hour" onclick="return confirm(&quot;Confirm delete?&quot;)"><i class="fa fa-trash-o" aria-hidden="true"></i> Delete</button>
                                </form>
                            @endif
                            
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        {{ $hours->appends(['search' => request()->get('search')])->links('pagination::bootstrap-4') }}
    </div>
</div>

@endsection
