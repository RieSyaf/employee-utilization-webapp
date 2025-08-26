<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;
use App\Models\Hour;
use App\Models\Employee;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth; 




class HourController extends Controller
{
    /**
     * Display a listing of the resource.
     */


    

    public function index(Request $request): View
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
        
        $query = Hour::query();
        

        // Determine the role of the authenticated user
        if ($routePrefix == '') 
        {
            // Admins can see all employees
        } 
        elseif ($routePrefix == 'manager.')
        {
            // Managers can see employees from their location
            
            $managerEmployee = Employee::where('emp_id', $user->emp_id)->firstOrFail();
            $employeeIds = Employee::where('location', $managerEmployee->location)->pluck('emp_id');
            $query->whereIn('emp_id', $employeeIds);
        } 
        elseif ($routePrefix == 'employee.') 
        {
            // Employees can only see their own information
            $routePrefix = 'employee.';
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
                $q->where('TaskID', 'LIKE', "%{$search}%")
                  ->orWhere('JobID', 'LIKE', "%{$search}%")
                  ->orWhere('emp_id', 'LIKE', "%{$search}%")
                  ->orWhere('Division', 'LIKE', "%{$search}%")
                  ->orWhere('TimesheetBatchID', 'LIKE', "%{$search}%")
                  ->orWhere('TimesheetID', 'LIKE', "%{$search}%")
                  ->orWhere('PayType', 'LIKE', "%{$search}%");
            })->orWhereHas('employee', function($q) use ($search) {
                $q->where('location', 'LIKE', "%{$search}%")
                  ->orWhere('name', 'LIKE', "%{$search}%")
                  ->orWhere('title', 'LIKE', "%{$search}%")
                  ->orWhere('employee_type', 'LIKE', "%{$search}%");
            })->orWhereHas('task', function($q) use ($search) {
                $q->where('category', 'LIKE', "%{$search}%");
            });
        }

        // Handle sorting
        $sortField = $request->get('sort');
        $sortDirection = 'asc'; // Default sort direction

        if ($sortField === 'total_hours_asc') {
            $query->orderBy('TotalHoursBilled', 'asc');
            $sortDirection = 'asc';
        } elseif ($sortField === 'total_hours_desc') {
            $query->orderBy('TotalHoursBilled', 'desc');
            $sortDirection = 'desc';
        } else {
            $query->orderBy('id', 'desc'); // Default order if no sort is applied
            $sortDirection = 'desc';
        }

        // Paginate the results
        $hours = $query->paginate(15);

        // Return the view with the hours and sorting information
        return view('hours.index', compact('hours', 'sortDirection', 'sortField', 'routePrefix'));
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


        return view('hours.create', compact('routePrefix'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        // $input = $request->all();
        // hour::create($input);
        // return redirect('hours')->with('flash_message', 'hour Added!');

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
            'emp_id' => 'required|string|max:255',
            'hours' => 'required|numeric|regex:/^\d{1,2}(\.\d{1,5})?$/',
            'HourlyCost' => 'required|numeric|regex:/^\d{1,2}(\.\d{1,5})?$/',
            'HourlyRate' => 'required|numeric|regex:/^\d{1,2}(\.\d{1,5})?$/',
            'TaskID' => 'required|string|max:255',
            'JobID' => 'required|string|max:255',
            'Division' => 'required|string|max:255',
            'PeriodStart' => 'required|date',
            'PeriodEnd' => 'required|date',
            'TotalHoursBilled' => 'required|numeric|regex:/^\d{1,2}(\.\d{1,5})?$/',
            'TimesheetBatchID' => 'required|string|max:255',
            'TimesheetID' => 'required|string|max:255',
            'TotalHours' => 'required|numeric|regex:/^\d{1,2}(\.\d{1,5})?$/',
            'PayType' => 'required|string|max:255',
        ]);
        

        // Check if validation fails
        if ($validator->fails()) 
        {
            return redirect()->route($routePrefix . 'hours.create')
                ->withErrors($validator)
                ->withInput();
        }



        // process the data and submit it
        $hour = new Hour();
        $hour->emp_id = $request->emp_id;
        $hour->TaskID = $request->TaskID;
        $hour->JobID = $request->JobID;
        $hour->Division = $request->Division;
        $hour->PeriodStart = $request->PeriodStart;
        $hour->PeriodEnd = $request->PeriodEnd;
        $hour->hours = $request->hours;
        $hour->HourlyCost = $request->HourlyCost;
        $hour->HourlyRate = $request->HourlyRate;
        $hour->TotalHoursBilled = $request->TotalHoursBilled;
        $hour->TimesheetBatchID = $request->TimesheetBatchID;
        $hour->TimesheetID = $request->TimesheetID;
        $hour->TotalHours = $request->TotalHours;
        $hour->PayType = $request->PayType;
        $hour->save();


        if ($hour->save()) {
            
            
            return redirect()->route($routePrefix . 'hours.index')->with(['success' => 'Record Added']);

        }
        else {

            return redirect()->route('hours.create')->with('flash_message', 'Fail, Try Again');

        }

        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {

        

        $hour = Hour::find($id);
        return view('hours.show')->with('hour', $hour);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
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

        $hour = Hour::find($id);
        return view('hours.edit', compact('routePrefix', 'hour'));
    
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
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

        // Find the hour record by ID
        $hour = Hour::find($id);

        // Validate input
        $request->validate([
            'emp_id' => 'required|string|max:255',
            'TaskID' => 'required|string|max:255',
            'JobID' => 'required|string|max:255',
            'Division' => 'required|string|in:1001 Technology,2001 Accounting,3001 Management',
            'PeriodStart' => 'required|date',
            'PeriodEnd' => 'required|date',
            'hours' => 'required|numeric',
            'HourlyCost' => 'required|numeric',
            'HourlyRate' => 'required|numeric',
            'TotalHoursBilled' => 'required|numeric',
            'TimesheetBatchID' => 'required|string|max:255',
            'TimesheetID' => 'required|string|max:255',
            'TotalHours' => 'required|numeric',
            'PayType' => 'required|string|in:SALARY,HOURLY,SUB-CONTRACTOR,CONSULTANT',
        ]);

        // Update hour record
        $hour->emp_id = $request->emp_id;
        $hour->TaskID = $request->TaskID;
        $hour->JobID = $request->JobID;
        $hour->Division = $request->Division;
        $hour->PeriodStart = $request->PeriodStart;
        $hour->PeriodEnd = $request->PeriodEnd;
        $hour->hours = $request->hours;
        $hour->HourlyCost = $request->HourlyCost;
        $hour->HourlyRate = $request->HourlyRate;
        $hour->TotalHoursBilled = $request->TotalHoursBilled;
        $hour->TimesheetBatchID = $request->TimesheetBatchID;
        $hour->TimesheetID = $request->TimesheetID;
        $hour->TotalHours = $request->TotalHours;
        $hour->PayType = $request->PayType;

        // Save changes
        $hour->save();

        // Redirect to a route after successful update
        return redirect()->route($routePrefix . 'hours.index')->with(['success' => 'Hour updated successfully!', 'hour' => $hour]);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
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
        
        Hour::destroy($id);
        return redirect()->route($routePrefix . 'hours.index')->with(['success' => 'Record Deleted']);
    }
}
