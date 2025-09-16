<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;
use Illuminate\Support\Facades\Validator; //requestment when use validated
class EmployeeController extends Controller
{
    //
    public function index(){
        // $empl = Employee::all();
        // return view('store',['employ'=>$empl]);
        return view('store');
    }
    public function fetchemployee(){
        $employees = Employee::all();
        return response()->json([
            'status' => 200,
            'data' => $employees,
        ]);
    }
    public function store(Request $request)
    {
        // 1. Validate input
        $validator = Validator::make($request->all(), [
            'name'  => 'required|max:192',
            'phone' => 'required|max:192',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // 2. If validation fails
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()
            ]);
        }

        // 3. Save employee
        $employee = new Employee;
        $employee->name  = $request->input('name');
        $employee->phone = $request->input('phone');

        // 4. Handle image upload
        if ($request->hasFile('image')) {
            $file      = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $filename  = time() . '.' . $extension; // fixed file name (no space)
            $file->move('upload/employee', $filename);
            $employee->image = $filename;
        }

        $employee->save();

        // 5. Success response
        return response()->json([
            'status'  => 200,
            'message' => "Employee created successfully with image upload",
            'data'    => $employee,
        ]);
    }
}
