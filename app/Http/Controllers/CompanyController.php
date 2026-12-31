<?php
namespace App\Http\Controllers;
use App\Models\Company;
use App\Models\Task;
use App\Http\Requests\{StoreCompanyRequest,UpdateCompanyRequest,OrganizationFilterRequest};

class CompanyController extends Controller
{
    public function index(OrganizationFilterRequest $request)
    {
        $companies = Company::withCount('departments')->when($request->filled('search'), fn ($q) => $q->where('name','like','%'.$request->validated('search').'%'))->orderBy('name')->paginate(10)->withQueryString();
        return view('companies.index', compact('companies'));
    }
    public function create() { return view('companies.form',['company'=>new Company]); }
    public function store(StoreCompanyRequest $request)
    {
        Company::create($request->validated());
        return redirect()->route('companies.index')->with('success','تمت إضافة الشركة.');
    }
    public function show(Company $company) { return redirect()->route('departments.index',['company_id'=>$company->id]); }
    public function edit(Company $company) { return view('companies.form',compact('company')); }
    public function update(UpdateCompanyRequest $request, Company $company)
    {
        $company->update($request->validated());
        return redirect()->route('companies.index')->with('success','تم تعديل الشركة.');
    }
    public function destroy(Company $company)
    {
        if (Task::withTrashed()->whereIn('department_id',$company->departments()->select('id'))->exists())
            return back()->with('error','لا يمكن حذف شركة تضم أقساماً لها مهام، بما فيها المحذوفة مؤقتاً.');
        $company->delete();
        return back()->with('success','تم حذف الشركة وأقسامها.');
    }
}
