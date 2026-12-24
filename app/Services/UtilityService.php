<?php

namespace App\Services;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Exception;

class UtilityService
{
    public function getDepartments()
    {
		return DB::table('users_tbl as a')
				->select('a.userid','a.name','b.departmentid','b.departmentname','b.shortname')
				->Join('department_tbl as b','b.userid','=','a.userid')
				->where('isdepartment',1)
				->get();
    }
    public function getProjectManagers()
    {
		return DB::table('users_tbl as a')
				->select('a.userid','a.name','b.departmentid','b.departmentname','b.shortname')
				->Join('department_tbl as b','b.userid','=','a.userid')
				->where('ispm',1)
				->get();
    }

    public function getCategories()
    {
		return DB::table('jobcategory_tbl')->select('categoryid','jobcategory')->orderBy('jobcategory')->get();
    }


    public function getInvoicedFirms()
    {
		return	DB::table('vendor_tbl as a')
				->select('a.vendorid','a.companyname','a.shortname')
				->join('vendor_invoices as b','b.vendorid','=','a.vendorid')
				->distinct()
				->whereNull('a.parentVendorId')
				->orderBy('a.companyname')
				->get();
		
    }

    public function getInvoicedDepartments()
    {
		return DB::table('vendor_invoices as inv')
				->select('dept.departmentid','dept.departmentname','dept.shortname')
				->Join('eoi_work_order as wo','wo.orderid','=','inv.orderid')
				->Join('department_tbl as dept','dept.departmentid','=','wo.department_id')
				->where('dept.isprojectmanager','=',0)
				->distinct()
				->orderBy('dept.departmentname')
				->get();
    }

    public function getInvoicedProjectManagers()
    {
		return DB::table('vendor_invoices as inv')
				->select('dept.departmentid','dept.departmentname','dept.shortname')
				->Join('eoi_work_order as wo','wo.orderid','=','inv.orderid')
				->Join('department_tbl as dept','dept.departmentid','=','wo.department_id')
				->where('dept.isprojectmanager','=',1)
				->distinct()
				->orderBy('dept.departmentname')
				->get();

    }
	
}
?>