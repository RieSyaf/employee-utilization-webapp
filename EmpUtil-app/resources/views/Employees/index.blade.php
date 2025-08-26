@extends('layout')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Employee List</h2>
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
        
            <form action="{{ route($routePrefix . 'employees.index') }}" method="GET">
                <div class="input-group mb-3">
                    <input type="text" name="search" class="form-control" placeholder="Search Keyword" value="{{ request()->get('search') }}">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-primary">Search</button>
                    </div>
                </div>
            </form>

            
                <a href="{{ route($routePrefix . 'employees.create') }}" class="btn btn-success btn-sm" title="Add New Employee">
                    <i class="fa fa-plus" aria-hidden="true"></i> Add New
                </a>
                <br/>
                <br/>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Employee ID</th>
                                <th>Name</th>
                                <th>Title</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($employees as $item)
                            <tr>
                                <td>{{ $item->emp_id }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->title }}</td>
                                <td>
                                    <a href="{{ route($routePrefix . 'employees.show', $item->emp_id) }}" title="View Employee"><button class="btn btn-info btn-sm"><i class="fa fa-eye" aria-hidden="true"></i> View</button></a>
                                    <a href="{{ route($routePrefix . 'employees.edit', $item->emp_id) }}" title="Edit Employee"><button class="btn btn-primary btn-sm"><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Edit</button></a>
                                    @if($routePrefix == '')
                                        <form method="POST" action="{{ route($routePrefix . 'employees.destroy', $item->id) }}" accept-charset="UTF-8" style="display:inline">
                                            {{ method_field('DELETE') }}
                                            {{ csrf_field() }}
                                            <button type="submit" class="btn btn-danger btn-sm" title="Delete Employee" onclick="return confirm(&quot;Confirm delete?&quot;)"><i class="fa fa-trash-o" aria-hidden="true"></i> Delete</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">No employees found</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $employees->links('pagination::bootstrap-4') }}
            
        
    </div>
</div>
@endsection
