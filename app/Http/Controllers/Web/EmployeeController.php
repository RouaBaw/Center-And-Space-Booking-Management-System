<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function index(){
        $employees=Employee::query()->with('user')->get();
        return view('employee.index',compact('employees'));

    }

    public function create(){
        return view('employee.create');

    }

    public function store(StoreEmployeeRequest $request){
        try{
            DB::beginTransaction();
            $user=User::query()->create([
                'name'=>$request->name,
                'email'=>$request->email,
                'password'=>Hash::make($request->password),
                'phone_number'=>$request->phone_number,
                'address'=>$request->address,
                'type'=>'employee',
            ]);
            $user->employee()->create([
            'job_title'=>$request->job_title,
            'hire_date'=>$request->hire_date
        ]);
            DB::commit();
        }catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Failed to create employee: ' . $e->getMessage()]);
        }
        return $this->success(
        'employee.index',
        'Employee created successfully.'
                      );
    }

    public function edit($id){
        $employee=Employee::query()->with('user')->findOrFail($id);
            return view('employee.edit',compact('employee'));

        }

    public function update(UpdateEmployeeRequest $request,$id){
        $employee=Employee::query()->findOrFail($id);
        $employee->user->update([
            'name'=>$request->name,
            'email'=>$request->email,
            'phone_number'=>$request->phone_number,
            'address'=>$request->address,
        ]);
        $employee->update([
            'job_title'=>$request->job_title,
            'hire_date'=>$request->hire_date
        ]);
        return $this->success(
            'employee.index',
            'Employee updated successfully.'
        );
    }
     public function delete($id){
        $employee=Employee::query()->with('user')->findOrFail($id);
        $employee->user->delete();
        return $this->success(
            'employee.index',
            'Employee deleted successfully.'
        );

    }

}
