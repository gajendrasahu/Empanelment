@extends('admin.admin_master')
@section('admin')
@php
$t=1;
@endphp
<div class="main-content">
	<div class="main-content-inner">
			<div class="page-content" style="padding:10px 15px!important;">
				<div class="ace-settings-container" id="ace-settings-container"></div>
				<div class="row">
					<div class="col-xs-12">
					<!-- PAGE CONTENT BEGINS -->
<div class="tabbable animated fadeInUp delay-02" style="padding:0px 0px!important;">
			@permission('save.payment')
			<div class="eoi-section-header" onclick="loadData(1,'{{ route('admininvoicehistory.html') }}')"
				style="cursor:pointer; padding:8px 8px 16px 8px;">

				<div style="font-size:20px; font-weight:600; color:#2c3e50;">
					Invoice History
				</div>
			</div>
			@endpermission

		<div class="tab-content no-border" style="min-height:100px; padding:0px 10px;">

@permission('save.payment')
<div id="recordlist" class="tab-pane in active" style="padding:0px 0px!important;">
	<div class="row" style="padding:0px;">
		@if(Session::has('success'))
		<div class="col-sm-12">
			<div class="alert alert-block alert-success">
				<button type="button" class="close" data-dismiss="alert">
					<i class="ace-icon fa fa-times"></i>
				</button>
				{{ Session::get('success') }}
			</div>
		</div>
		@endif
		@if(Session::has('duplicate'))
		<div class="col-sm-12">
			<div class="alert alert-block alert-warning">
				<button type="button" class="close" data-dismiss="alert">
					<i class="ace-icon fa fa-times"></i>
				</button>
				<i class="fa fa-warning"></i> {{ Session::get('duplicate') }}
			</div>
		</div>
		@endif
		@if ($errors->any())
		<br>
		<div class="col-sm-12">
			<div class="alert alert-block alert-danger">
				<button type="button" class="close" data-dismiss="alert">
					<i class="ace-icon fa fa-times"></i>
				</button>
				<ul>
					@foreach ($errors->all() as $error)
						<i class="fa fa-warning"></i> {{ $error }}<br>
					@endforeach
				</ul>
			</div>
		</div>
		@endif				
		
		<div class="col-xs-12">
		<form name="add_payment" id="add_payment" action="{{route('add.invoicepayment')}}" method="post" onSubmit="return false;">
			@csrf
			<div class="table-responsive">
				<table class="table table-bordered table-striped table-hover pd-5" id="tablerecords" style="width:100%;">
				
				
				<tr>
					<td colspan="5" style="padding:5px!important;">
						<input type="hidden" name="record_ids" id="record_ids" value="">
						<input type="hidden" name="form_token" id="form_token" value="{{$token}}">

						<select name="pagesize" id="pagesize" class="select2" onchange="loadData(1,'{{ route('admininvoicehistory.html') }}')" data-width="95" data-placeholder="RECORDS">
							<option value="300">300</option>
							<option value="500">500</option>
							<option value="1000">1000</option>
						</select>

						<select class="select2" name="mpr_month" id="mpr_month" onKeyPress="return OnKeyPress(this, event)" onchange="loadData(1,'{{ route('admininvoicehistory.html') }}')" data-width="120" data-placeholder="Month">
							<option value=""></option>
							@foreach ($months as $itm)
							<option value="{{ $itm['value'] }}">{{ $itm['label'] }}</option>
							@endforeach
						</select>

						<select class="select2" name="mpr_year" id="mpr_year" onKeyPress="return OnKeyPress(this, event)" onchange="loadData(1,'{{ route('admininvoicehistory.html') }}');" data-width="100" data-placeholder="Year">
							<option value=""></option>
							@foreach ($years as $itm)
							<option value="{{ $itm['value'] }}">{{ $itm['label'] }}</option>
							@endforeach
						</select>

						<select class="select2" name="vendor_id" id="vendor_id" onKeyPress="return OnKeyPress(this, event)" onchange="filterDropdown('vendor_id','{{ route('filter.data') }}')" data-placeholder="Firm Name" data-width="220">
							<option value=""></option>
							@foreach ($firms as $itm)
							<option value="{{ $itm->vendorid }}">{{ $itm->companyname }} [{{ $itm->shortname }}]</option>
							@endforeach
						</select>

						<select class="select2" name="department_id" id="department_id" onchange="filterDropdown('department_id','{{ route('filter.data') }}')" onKeyPress="return OnKeyPress(this, event)" data-placeholder="Department" data-width="220">
							<option value=""></option>
							@foreach ($departments as $itm)
							<option value="{{ $itm->departmentid }}">{{ $itm->shortname }} - {{ $itm->departmentname }}</option>
							@endforeach
						</select>

						<select class="select2" name="manager_id" id="manager_id" onchange="filterDropdown('manager_id','{{ route('filter.data') }}')" onKeyPress="return OnKeyPress(this, event)" data-placeholder="Project Manager" data-width="220">
							<option value=""></option>
							@foreach ($managers as $itm)
							<option value="{{ $itm->departmentid }}">{{ $itm->departmentname }}</option>
							@endforeach
						</select>
					
						<div style="width:100%;" class="mt-10"></div>

						<select class="select2" name="category_id" id="category_id" onKeyPress="return OnKeyPress(this, event)" data-placeholder="Category" data-width="150">
							<option value=""></option>
							@foreach ($category as $itm)
							<option value="{{ $itm->categoryid }}">{{ $itm->jobcategory }}</option>
							@endforeach
						</select>

						<select class="select2" name="payment_status" id="payment_status" onKeyPress="return OnKeyPress(this, event)" onchange="loadData(1,'{{ route('admininvoicehistory.html') }}');" data-placeholder="Status" data-width="150">
							<option value=""></option>
							<option value="Paid">Paid</option>
							<option value="Partially Paid">Partially Paid</option>
							<option value="Unpaid">Unpaid</option>
						</select>

						<span class="input-icon" style="float:right;">
							<input type="text" placeholder="Search ..." class="nav-search-input selectbx" id="pagesearch" name="pagesearch" autocomplete="off" onChange="loadData(1,'{{ route('admininvoicehistory.html') }}')" tabindex="<?php echo $t++;?>" />
							<i class="ace-icon fa fa-search nav-search-icon" style="margin-top:-3px;"></i>
						</span>
						
					</td>
				</tr>
				
				<tr class="myhead">
					<td style="width:25px;" nowrap><b>S.No.</b></td>
					<td style="width:25px;" nowrap><input type="checkbox" name="chkAll" id="chkAll"></td>
					<td nowrap><b>Firm / Project Name / Invoice Documents</b></td>
					<td nowrap class="center"><b>Invoice Detail</b></td>
					<td nowrap class="center"><b>Amount Detail</b></td>
				</tr>
			
				
				<tbody class="tabledata" style="height:100px; max-height:100px; overflow:scroll;">
				<tr><td colspan="5" class="center">--Search Record--</td></tr>
				</tbody>
				</table>
			</div>
		</form>
		</div>
	</div>
</div>
@endpermission


</div>
</div>


						
				</div><!-- /.col -->
			</div><!-- /.row -->
		</div><!-- /.page-content -->
	
		
	</div>
</div>

<script src="{{ asset('panel/assets/js/jquery-2.1.4.min.js') }}"></script>
<script>

$(document).ready(function() {
	$.ajaxSetup({
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		}
	});

	loadData(1,'{{ route('admininvoicehistory.html') }}');


});

/*
var alertOpen = false;

$(document).on('mousedown', '.record_ids', function(e) {
    var firmSelected = $('#vendor_id').val();

    if (!firmSelected) {
        e.preventDefault(); // prevent checkbox toggle
        if (!alertOpen) {
            alertOpen = true;
            bootbox.alert('Please select a firm name before proceeding.', function() {
                alertOpen = false;
            });
        }
        return false;
    }
});
*/
var alertOpen = false;

// Prevent checkbox click if vendor not selected
$(document).on('mousedown', '.record_ids', function(e) {
    var firmSelected = $('#vendor_id').val();

    if (!firmSelected) {
        e.preventDefault();
        if (!alertOpen) {
            alertOpen = true;
            bootbox.alert('Please select a firm name before proceeding.', function() {
                alertOpen = false;
            });
        }
        return false;
    }
});

// Store checked values in comma separated format
$(document).on('change', '.record_ids', function() {
    let ids = [];

    $('.record_ids:checked').each(function () {
        ids.push($(this).data('value'));
    });

    $('#record_ids').val(ids.join(','));
});

function loadData(page,r1)
{
	$('#chkAll').prop('checked','')
	$('#record_ids').val("");
	var pagesize		=	document.getElementById("pagesize").value;
	var pagesearch		=	document.getElementById("pagesearch").value;
	var mpr_month		=	document.getElementById("mpr_month").value;
	var mpr_year		=	document.getElementById("mpr_year").value;
	var vendor_id		=	document.getElementById("vendor_id").value;
	var payment_status	=	document.getElementById("payment_status").value;
	var department_id	=	document.getElementById("department_id").value;
	var manager_id		=	document.getElementById("manager_id").value;
	var category_id		=	document.getElementById("category_id").value;
	
	$.get(""+r1,
	{
		page:page,
		pagesize:pagesize,
		pagesearch:pagesearch,
		mpr_month:mpr_month,
		mpr_year:mpr_year,
		vendor_id:vendor_id,
		payment_status:payment_status,
		department_id:department_id,
		manager_id:manager_id,
		category_id:category_id
	},
	function(data, status){
		$(".tabledata").html(data);
	});
}

function addPayment()
{
	var ids	=	document.getElementById("record_ids").value;
	if(ids=='')
	{
		bootbox.alert("Please select at least one invoice record to add payment.");
		return false;
	}
	var form = document.getElementById("add_payment");
    form.onsubmit = function () {
        return true;
    };

    form.submit();
}





/*
|--------------------------------------------------------------------------
| Original Dropdown Options
|--------------------------------------------------------------------------
*/

var original_vendor_options     = $('#vendor_id').html();
var original_department_options = $('#department_id').html();
var original_manager_options    = $('#manager_id').html();

var invoice_history_url = '{{ route('admininvoicehistory.html') }}';



/*
|--------------------------------------------------------------------------
| Update Dropdown
|--------------------------------------------------------------------------
*/

function updateDropdown(selector, html, selectedValue)
{
    var $select = $(selector);

    $select.html(html);

    var value = selectedValue || '';

    // Preserve selected value only if it exists in the updated options
    if (value !== '' && $select.find('option[value="' + value + '"]').length === 0)
    {
        value = '';
    }

    $select.val(value);

    // Refresh Select2 without triggering the inline onchange handler
    $select.trigger('change.select2');
}


/*
|--------------------------------------------------------------------------
| Reset All Dropdowns
|--------------------------------------------------------------------------
*/

function resetAllDropdowns()
{
    $('#vendor_id').html(original_vendor_options).val('');
    $('#department_id').html(original_department_options).val('');
    $('#manager_id').html(original_manager_options).val('');

    // Refresh Select2
    $('#vendor_id, #department_id, #manager_id').trigger('change.select2');

    loadData(1, invoice_history_url);
}


/*
|--------------------------------------------------------------------------
| Main Filter Function
|--------------------------------------------------------------------------
*/

function filterDropdown(changed_field, r1)
{
    var vendor_id     = $('#vendor_id').val() || '';
    var department_id = $('#department_id').val() || '';
    var manager_id    = $('#manager_id').val() || '';


    /*
    |--------------------------------------------------------------------------
    | 1. All Filters Cleared
    |--------------------------------------------------------------------------
    */

    if (!vendor_id && !department_id && !manager_id)
    {
        resetAllDropdowns();
        return false;
    }


    /*
    |--------------------------------------------------------------------------
    | 2. Another Filter Already Selected
    |--------------------------------------------------------------------------
    */

    var otherFilterSelected = false;

    switch (changed_field)
    {
        case 'vendor_id':
            otherFilterSelected = !!(department_id || manager_id);
            break;

        case 'department_id':
            otherFilterSelected = !!(vendor_id || manager_id);
            break;

        case 'manager_id':
            otherFilterSelected = !!(vendor_id || department_id);
            break;
    }

    if (otherFilterSelected)
    {
        loadData(1, invoice_history_url);
        return false;
    }


    /*
    |--------------------------------------------------------------------------
    | 3. First Selection - AJAX Filtering
    |--------------------------------------------------------------------------
    */

    $.ajax({
        url: r1,
        type: 'GET',
        dataType: 'json',

        data: {
            changed_field:changed_field,
            vendor_id:vendor_id,
            department_id:department_id,
            manager_id:manager_id
        },

        success: function(data)
        {
            /*
            |--------------------------------------------------------------------------
            | Vendor Selected: Update Department and Manager
            |--------------------------------------------------------------------------
            */

            if (data.department_html !== undefined)
            {
                updateDropdown('#department_id',data.department_html,department_id);
            }

            if (data.manager_html !== undefined)
            {
                updateDropdown('#manager_id',data.manager_html,manager_id);
            }


            /*
            |--------------------------------------------------------------------------
            | Department / Manager Selected: Update Vendor
            |--------------------------------------------------------------------------
            */

            if (data.vendor_html !== undefined)
            {
                updateDropdown('#vendor_id',data.vendor_html,vendor_id);
            }

            loadData(1, invoice_history_url);
        },

        error: function(xhr)
        {
            console.error('Filter AJAX Error:', xhr.responseText);
        }
    });

    return false;
}



</script>
<script src="{{ asset('panel/assets/js/master.js') }}"></script>
<script src="{{ asset('panel/assets/js/datatablePaginationWithFilter.js') }}"></script>
@endsection
