<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;
use App\Models\Employee;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth; 





class EmployeeController extends Controller
{

    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $user = Auth::user();
        $routePrefix = '';
        if ($user->hasRole('manager')) {
            $routePrefix = 'manager.';
        } elseif ($user->hasRole('employee')) {
            $routePrefix = 'employee.';
        } elseif ($user->hasRole('admin')) {
            $routePrefix = ''; // default for admin or any other role
        }
        
        $query = Employee::query();
        

        // Determine the role of the authenticated user
        if ($routePrefix == '') 
        {
            // Admins can see all employees
            
        } 
        elseif ($routePrefix == 'manager.')
        {
            // Managers can see employees from their location
            
            $managerEmployee = Employee::where('emp_id', $user->emp_id)->firstOrFail();
            $query->where('location', $managerEmployee->location);
        } 
        elseif ($routePrefix == 'employee.') 
        {
            // Employees can only see their own information
            
            $query->where('emp_id', $user->emp_id);
        } 
        else 
        {
            // Handle any other roles if needed
        }

        // Check if there is a search query
        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                ->orWhere('title', 'LIKE', "%{$search}%")
                ->orWhere('emp_id', 'LIKE', "%{$search}%")
                ->orWhere('employee_type', 'LIKE', "%{$search}%")
                ->orWhere('term_date', 'LIKE', "%{$search}%")
                ->orWhere('hire_date', 'LIKE', "%{$search}%")
                ->orWhere('location', 'LIKE', "%{$search}%");
            });
        }

        // Paginate the results
        $employees = $query->paginate(15);

        

        // Return the view with the employees
        return view('employees.index', compact('employees', 'routePrefix'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $user = Auth::user();
        $routePrefix = '';
        if ($user->hasRole('manager')) {
            $routePrefix = 'manager.';
        } elseif ($user->hasRole('employee')) {
            $routePrefix = 'employee.';
        } else {
            $routePrefix = ''; // default for admin or any other role
        }

        return view('employees.create', compact('routePrefix'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        // $input = $request->all();
        // Employee::create($input);
        // return redirect('employees')->with('flash_message', 'Employee Added!');

        $user = Auth::user();
        $routePrefix = '';
        if ($user->hasRole('manager')) {
            $routePrefix = 'manager.';
        } elseif ($user->hasRole('employee')) {
            $routePrefix = 'employee.';
        } else {
            $routePrefix = ''; // default for admin or any other role
        }


        // Define validation rules
        $validator = Validator::make($request->all(), [
            'emp_id' => 'required|unique:employees,emp_id',
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'employee_type' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'term_date' => 'nullable|date',
            'hire_date' => 'required|date',
        ]);

        // Check if validation fails
        if ($validator->fails()) 
        {
            return redirect()->route($routePrefix . 'employees.create')
                ->withErrors($validator)
                ->withInput();
        }




        // process the data and submit it
        $employee = new Employee();
        $employee->emp_id = $request->emp_id;
        $employee->name = $request->name;
        $employee->title = $request->title;
        $employee->employee_type = $request->employee_type;
        $employee->location = $request->location;
        $employee->term_date = $request->term_date;
        $employee->hire_date = $request->hire_date;

        if ($employee->save()) {

            
            
            return redirect()->route($routePrefix . 'employees.index')->with(['success' => 'Employee Added']);
           
            
        }
        else {

            return redirect()->route('employees.create')->with('flash_message', 'Fail, Try Again');

        }

        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $emp_id): View
    {


        // $user = Auth::user();
        // $query = Employee::query();

        // // Determine the role of the authenticated user
        // if ($user->hasRole('admin')) {
        //     // Admins can see all employees
        // } elseif ($user->hasRole('manager')) {
        //     // Managers can see employees from their location
        //     $managerEmployee = Employee::where('emp_id', $user->emp_id)->firstOrFail();
        //     $query->where('location', $managerEmployee->location);
        // } elseif ($user->hasRole('employee')) {
        //     // Employees can only see their own information
        //     $query->where('emp_id', $user->emp_id);
        // } else {
        //     // Handle any other roles if needed
        // }


        $employee = Employee::where('emp_id', $emp_id)->first();
        return view('employees.show')->with('employee', $employee);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $emp_id): View
    {
        $user = Auth::user();
        $routePrefix = '';
        if ($user->hasRole('manager')) {
            $routePrefix = 'manager.';
        } elseif ($user->hasRole('employee')) {
            $routePrefix = 'employee.';
        } else {
            $routePrefix = ''; // default for admin or any other role
        }

        // Find the employee by their emp_id
        $employee = Employee::where('emp_id', $emp_id)->first();

        // Check if the employee exists
        if (!$employee) {
            abort(404); // or handle the error appropriately
        }

        // Return the view with the employee data
        return view('employees.edit', compact('routePrefix', 'employee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $emp_id)
    {


        $user = Auth::user();
        $routePrefix = '';
        if ($user->hasRole('manager')) {
            $routePrefix = 'manager.';
        } elseif ($user->hasRole('employee')) {
            $routePrefix = 'employee.';
        } else {
            $routePrefix = ''; // default for admin or any other role
        }


        $employee = Employee::where('emp_id', $emp_id)->first();

        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
            // Ensure the emp_id is unique, excluding the current employee record
            'emp_id' => 'required|string|max:255|unique:employees,emp_id,' . $employee->id,
            'title' => 'required|string|max:255',
            'employee_type' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'hire_date' => 'required|date',
            'term_date' => 'nullable|date',
        ]);

        // Update employee
        $employee->name = $request->name;
        $employee->emp_id = $request->emp_id;
        $employee->title = $request->title;
        $employee->employee_type = $request->employee_type;
        $employee->location = $request->location;
        $employee->hire_date = $request->hire_date;
        $employee->term_date = $request->term_date;

        // Save changes
        $employee->save();

        return redirect()->route($routePrefix . 'employees.edit', ['employee' => $employee->emp_id])->with(['success' => 'Employee updated successfully!', 'employee' => $employee]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $emp_id): RedirectResponse
    {
        $user = Auth::user();
        $routePrefix = '';
        if ($user->hasRole('manager')) {
            $routePrefix = 'manager.';
        } elseif ($user->hasRole('employee')) {
            $routePrefix = 'employee.';
        } else {
            $routePrefix = ''; // default for admin or any other role
        }


        Employee::destroy($emp_id);
        
        return redirect()->route($routePrefix . 'employees.index')->with(['success' => 'Employee Deleted']);


        
    }
}
