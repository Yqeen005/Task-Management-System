<?php
namespace App\Http\Controllers;
use App\Models\{Department,Company};
use App\Http\Requests\{StoreDepartmentRequest,UpdateDepartmentRequest,OrganizationFilterRequest};

class DepartmentController extends Controller
{
    public function index(OrganizationFilterRequest $request)
    {
        $departments = Department::with('company')->withCount(['users as employees_count'=>fn($q)=>$q->where('role','employee'),'tasks'])->when($request->filled('company_id'),fn($q)=>$q->where('company_id',$request->validated('company_id')))->orderBy('name')->paginate(10)->withQueryString();
        return view('departments.index',['departments'=>$departments,'companies'=>Company::orderBy('name')->get()]);
    }
    private function form(Department $department) { return view('departments.form',['department'=>$department,'companies'=>Company::orderBy('name')->get()]); }
    public function create() { return $this->form(new Department); }
    public function store(StoreDepartmentRequest $request)
    {
        Department::create($request->validated());
        return redirect()->route('departments.index')->with('success','تمت إضافة القسم.');
    }
    public function show(Department $department) { return $this->edit($department); }
    public function edit(Department $department) { return $this->form($department); }
    public function update(UpdateDepartmentRequest $request, Department $department)
    {
        $department->update($request->validated());
        return redirect()->route('departments.index')->with('success','تم تعديل القسم.');
    }
    public function destroy(Department $department)
    {
        if ($department->tasks()->withTrashed()->exists()) return back()->with('error','لا يمكن حذف قسم يحتوي على مهام، بما فيها المحذوفة مؤقتاً.');
        $department->delete();
        return back()->with('success','تم حذف القسم.');
    }
}
