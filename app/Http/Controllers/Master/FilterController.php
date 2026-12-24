<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

class FilterController extends Controller
{

	public function getFilteredData(Request $request)
	{
		$changed_field = $request->changed_field;

		$vendor_id     = $request->vendor_id;
		$department_id = $request->department_id;
		$manager_id    = $request->manager_id;

		$response = [];

		/*
		|--------------------------------------------------------------------------
		| Vendor Dropdown
		|--------------------------------------------------------------------------
		*/

		if (in_array($changed_field, ['department_id', 'manager_id']))
		{
			$firms = DB::table('vendor_tbl as a')
						->select('a.vendorid', 'a.companyname', 'a.shortname')
						->join('vendor_invoices as inv', 'inv.vendorid', '=', 'a.vendorid')
						->join('eoi_work_order as wo', 'wo.orderid', '=', 'inv.orderid')
						->join('department_tbl as dept', 'dept.departmentid', '=', 'wo.department_id')
						->whereNull('a.parentVendorId')

						->when($changed_field == 'department_id', function ($query) use ($department_id) {
							$query->where('dept.isprojectmanager', 0)
								  ->where('dept.departmentid', $department_id);
						})

						->when($changed_field == 'manager_id', function ($query) use ($manager_id) {
							$query->where('dept.isprojectmanager', 1)
								  ->where('dept.departmentid', $manager_id);
						})

						->distinct()
						->orderBy('a.companyname')
						->get();

			$html = '<option value=""></option>';

			foreach ($firms as $itm)
			{
				$html .= '<option value="'.e($itm->vendorid).'">'
						.e($itm->companyname).' ['.e($itm->shortname).']'
						.'</option>';
			}

			$response['vendor_html'] = $html;
		}

		/*
		|--------------------------------------------------------------------------
		| Department Dropdown
		|--------------------------------------------------------------------------
		*/

		if ($changed_field == 'vendor_id')
		{
			$departments = DB::table('vendor_invoices as inv')
							->select('dept.departmentid', 'dept.departmentname', 'dept.shortname')
							->join('eoi_work_order as wo', 'wo.orderid', '=', 'inv.orderid')
							->join('department_tbl as dept', 'dept.departmentid', '=', 'wo.department_id')
							->where('dept.isprojectmanager', 0)
							->where('inv.vendorid', $vendor_id)
							->distinct()
							->orderBy('dept.departmentname')
							->get();

			$html = '<option value=""></option>';

			foreach ($departments as $itm)
			{
				$html .= '<option value="'.e($itm->departmentid).'">'
						.e($itm->shortname).' - '.e($itm->departmentname)
						.'</option>';
			}

			$response['department_html'] = $html;
		}

		/*
		|--------------------------------------------------------------------------
		| Project Manager Dropdown
		|--------------------------------------------------------------------------
		*/

		if ($changed_field == 'vendor_id')
		{
			$managers = DB::table('vendor_invoices as inv')
							->select('dept.departmentid', 'dept.departmentname', 'dept.shortname')
							->join('eoi_work_order as wo', 'wo.orderid', '=', 'inv.orderid')
							->join('department_tbl as dept', 'dept.departmentid', '=', 'wo.department_id')
							->where('dept.isprojectmanager', 1)
							->where('inv.vendorid', $vendor_id)
							->distinct()
							->orderBy('dept.departmentname')
							->get();

			$html = '<option value=""></option>';

			foreach ($managers as $itm)
			{
				$html .= '<option value="'.e($itm->departmentid).'">'
						.e($itm->departmentname)
						.'</option>';
			}

			$response['manager_html'] = $html;
		}

		/*
		|--------------------------------------------------------------------------
		| Clear Opposite Dropdown
		|--------------------------------------------------------------------------
		*/

		if ($changed_field == 'department_id')
		{
			$response['manager_html'] = '<option value=""></option>';
		}

		if ($changed_field == 'manager_id')
		{
			$response['department_html'] = '<option value=""></option>';
		}

		return response()->json($response);
	}
}
