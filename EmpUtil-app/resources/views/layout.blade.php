<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <title>Employee Utilization System</title>
    <style>
        /* The side navigation menu */
        .sidebar {
            margin-top: 50px;
            margin-right: 0px;
            padding: 0;
            width: 200px;
            background-color: #f1f1f1;
            position: fixed;
            height: 100%;
            overflow-y: auto; /* Allow scrolling within the sidebar */
            z-index: 2;
        }

        /* Sidebar links */
        .sidebar a {
            display: block;
            color: black;
            padding: 16px;
            text-decoration: none;
        }

        /* Active/current link */
        .sidebar a.active {
            background-color: #04AA6D;
            color: white;
        }

        /* Links on mouse-over */
        .sidebar a:hover:not(.active) {
            background-color: #555;
            color: white;
        }

        /* Page content. The value of the margin-left property should match the value of the sidebar's width property */
        div.content {
            margin-left: 40px; /* Width of the sidebar */
            margin-top: 50px;
            padding: 0px;
            height: 1000px;
            overflow-y: auto; /* Allow vertical scrolling */
        }

        /* On screens that are less than 700px wide, make the sidebar into a topbar */
        @media screen and (max-width: 1000px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                
            }
            .sidebar a {
                float: left;
            }
            div.content {
                margin-left: 0;
                
            }
        }

        /* On screens that are less than 400px, display the bar vertically, instead of horizontally */
        @media screen and (max-width: 400px) {
            .sidebar a {
                text-align: center;
                float: none;
                
            }
        }

        body .navbar-brand {
            position : fixed;
            margin-top :50px;
            z-index: 2;
            background-color : white;
            width : 100%;
        }


        
    
    </style>

</head>
<body>
    
        <div class="row">
            <div class="col-md-12">

                <nav class="navbar navbar-expand-lg navbar-light bg-light">
                    <a class="navbar-brand" href="/"><h1>Employee Utilization</h1></a>
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <!-- <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav mr-auto">
                        <li class="nav-item active">
                            <a class="nav-link" href="#">Home <span class="sr-only">(current)</span></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Link</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Dropdown
                            </a>
                            <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <a class="dropdown-item" href="#">Action</a>
                            <a class="dropdown-item" href="#">Another action</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#">Something else here</a>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link disabled" href="#">Disabled</a>
                        </li>
                        </ul>
                        <form class="form-inline my-2 my-lg-0">
                        <input class="form-control mr-sm-2" type="search" placeholder="Search" aria-label="Search">
                        <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
                        </form>
                    </div> -->
                </nav>
            </div>
        </div>
        

        <div class="row">
            <div class="col-md-1">
                <!-- The sidebar -->
                <div class="sidebar">
                    <a class="{{ request()->is('/') ? 'active' : '' }}" href="/">HOME</a>

                    @auth
                        @if(auth()->user()->hasRole('admin'))
                            <a class="{{ request()->routeIs('employees.index') ? 'active' : '' }}" href="{{ route('employees.index') }}">EMPLOYEES</a>
                            <a class="{{ request()->routeIs('tasks.index') ? 'active' : '' }}" href="{{ route('tasks.index') }}">TASKS</a>
                            <a class="{{ request()->routeIs('hours.index') ? 'active' : '' }}" href="{{ route('hours.index') }}">WORK HOURS</a>
                            <a class="{{ request()->routeIs('employees.edit', ['employee' => Auth::user()->emp_id]) && Auth::user()->emp_id == $employee->emp_id ? 'active' : '' }}" href="{{ route('employees.edit', ['employee' => Auth::user()->emp_id]) }}">PROFILE</a>

                        @elseif(auth()->user()->hasRole('manager'))
                            <a class="{{ request()->routeIs('manager.employees.index') ? 'active' : '' }}" href="{{ route('manager.employees.index') }}">EMPLOYEES</a>
                            <a class="{{ request()->routeIs('manager.tasks.index') ? 'active' : '' }}" href="{{ route('manager.tasks.index') }}">TASKS</a>
                            <a class="{{ request()->routeIs('manager.hours.index') ? 'active' : '' }}" href="{{ route('manager.hours.index') }}">WORK HOURS</a>
                            <a class="{{ request()->routeIs('manager.employees.edit', ['employee' => Auth::user()->emp_id]) && Auth::user()->emp_id == $employee->emp_id ? 'active' : '' }}" href="{{ route('manager.employees.edit', ['employee' => Auth::user()->emp_id]) }}">PROFILE</a>

                        @elseif(auth()->user()->hasRole('employee'))
                            <a class="{{ request()->routeIs('employee.tasks.index') ? 'active' : '' }}" href="{{ route('employee.tasks.index') }}">TASKS</a>
                            <a class="{{ request()->routeIs('employee.hours.index') ? 'active' : '' }}" href="{{ route('employee.hours.index') }}">WORK HOURS</a>
                            <a class="{{ request()->routeIs('employee.employees.edit', ['employee' => Auth::user()->emp_id]) && Auth::user()->emp_id == $employee->emp_id ? 'active' : '' }}" href="{{ route('employee.employees.edit', ['employee' => Auth::user()->emp_id]) }}">PROFILE</a>
                        @endif

                        <a class="{{ request()->routeIs('profile.edit') ? 'active' : '' }}" href="{{ route('profile.edit') }}">ACCOUNT</a>
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">LOGOUT</a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    
                        
                    @endauth
                </div>


                
            </div>
            <div class="col-md-10">
                <div class="content">
                    @yield('content')
                 </div>
            </div>
            
        </div>
    </div>
</body>
</html>