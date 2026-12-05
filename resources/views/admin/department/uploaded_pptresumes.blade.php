@extends('admin.admin_master')
@section('admin')
@php
$t=0;
@endphp

<div class="main-content">
	<div class="main-content-inner">
			<div class="page-content" style="padding:10px 15px!important;">
				<div class="ace-settings-container" id="ace-settings-container"></div>
				<div class="row">
					<div class="col-xs-12">
					<!-- PAGE CONTENT BEGINS -->
<div class="tabbable animated fadeInUp delay-02" style="padding:0px 0px!important;">
		<ul class="nav nav-tabs padding-0">
		@if(in_array(1,Session::get('actions')))
			<li class="active">
				<a data-toggle="tab" href="#home" class="form-label font-14">
					<i class="green ace-icon fa fa-download bigger-120 datalist" style="vertical-align:text-top;"></i>Uploaded PPT's / Resume's
					
				</a>
			</li>
		@endif
		</ul>

	
		<div class="tab-content no-border" style="border:1px solid #ddd; min-height:100px; padding:0px 10px;">
@if(in_array(1,Session::get('actions')))
<div id="home" class="tab-pane in active" style="padding:0px 10px!important;">
	<div class="row">
		<div class="row">
			<form name="generateworkorder" id="generateworkorder" action="{{ route('generate.workorder',Crypt::encrypt($data->requestid))}}" method="post" enctype="multipart/form-data">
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
				@if(Session::has('fail'))
				<div class="col-sm-12">
					<div class="alert alert-block alert-danger">
				    	<button type="button" class="close" data-dismiss="alert">
							<i class="ace-icon fa fa-times"></i>
						</button>
						{{ Session::get('fail') }}
					</div>
				</div>
				@endif
				@if(Session::has('duplicate'))
				<div class="col-sm-12">
				    <div class="alert alert-block alert-danger">
				    	<button type="button" class="close" data-dismiss="alert">
							<i class="ace-icon fa fa-times"></i>
						</button>
				    	<i class="fa fa-warning"></i> {{ Session::get('duplicate') }}
				    </div>
				</div>
				@endif			
				@csrf
				<div class="form-group">
					<div class="content-detail">
						<div class="ui-card-detail">
							<div>
								<div class="title-detail">
									<i class="material-icons-outlined">topic</i> {{ $data->projecttitle }}
								</div>
								<div class="details-detail lh-25">
									<b>Department / Project Manager :</b> {{ $data->departmentname }}<br>
									<b>{{ $data->eoinumber }}</b> | Requested on : <b>{{ date('d\-m\-Y, h:i A',strtotime($data->creationdate)) }}</b> | Project Duration : <b>{{ ucwords(strtolower($data->projectduration)) }} Months</b><br>
									
								</div>
							</div>
						</div>
						
						@include('admin.viewpages.factsheet')

						<div class="section-block-detail">
							<div class="table-responsive">
								<table class="mytable pd-8" border="1" style="text-transform:none!important">
									<tr class="myheadbg">
										<td class="center padding-10 form-label" style="width:35px;">S.No.</td>
										<td class="form-label">EoI Number</td>
										<td class="form-label">Requested by</td>
										<td class="form-label">Requested on</td>
										<td class="form-label">Updated on</td>
										<td class="form-label">Updated Value</td>
									</tr>
									@if($interviews->count()!=0)
									@php $isupdated=1; @endphp
									@foreach($interviews as $interview)
									<tr>
										<td class="center">{{$loop->iteration}}</td>
										<td>{{$interview->eoinumber}}</td>
										<td>{{$interview->requestedby}}</td>
										<td nowrap>@if($interview->requested_on){{date('d\-m\-Y, h:i A',strtotime($interview->requested_on))}}@endif</td>
										<td nowrap>@if($interview->updated_on){{date('d\-m\-Y, h:i A',strtotime($interview->updated_on))}}@endif</td>
										<td nowrap>@if($interview->updatedValue){{date('d\-m\-Y, h:i A',strtotime($interview->updatedValue))}}@endif</td>
									</tr>
									@php $isupdated=$interview->isUpdated; @endphp
									@endforeach
									@if($isupdated==0)
									<tr>
										<td colspan="2" class="form-label">
											Upate Interview Date & Time
										</td>
										<td colspan="4">
											<input type="text" class="form-control interview_date" placeholder="dd-mm-YYYY" name="interview_date" id="interview_date" style="width:150px;">	
										</td>
									</tr>
									@if($data->committeeOrderFile==0)
									<tr>
										<td colspan="2" class="form-label">
											Upload Committee Order Letter*
										</td>
										<td colspan="2">
						<input type="file" name="committee_order_letter" id="committee_order_letter" accept=".pdf,application/pdf" data-width="250">
										</td>
										<td colspan="2"></td>
									</tr>
									@else
<tr>
	<td colspan="2">Uploaded Committee Order File</td>
	<td colspan="2">
		<a href="{{route('view.uploadedfile',Crypt::encrypt($data->committee_order_letter))}}" target="_blank">
			<button type="button" class="btn btn-info"><i class="fa fa-file-pdf-o"></i> View File</button>
		</a>
	</td>
	<td colspan="2">
	</td>
</tr>
									@endif
									<tr>
										<td colspan="2"></td>
										<td colspan="4">
<button type="button" class="btn btn-info gridbtn" style="width:220px;" onclick="updateInterviewDate('{{Crypt::encrypt($data->requestid)}}')">
	<i class="fa fa-calendar"></i> Update Interview Date & Time
</button>
										</td>
									</tr>
									@endif
									@else
									<tr><td colspan="6" class="center">--No Record Found--</td></tr>
									@endif
								</table>
							</div>
						</div>

						
						<div class="section-block-detail">
							<div class="section-header-detail">
								<span class="material-icons">playlist_add_check</span> <!-- Hamburger menu icon -->
								&nbsp;<h2 class="section-title-detail">Participated Vendors</h2>
							</div>
							<div class="table-responsive">
								<table class="mytable" border="1" style="text-transform:none!important">
									<tr class="myheadbg">
										<td class="center padding-10 form-label" style="width:35px;">S.No.</td>
										<td class="padding-10 form-label">Firm Name</td>
										<td class="padding-10 form-label center" nowrap>Participation Date</td>
										<td class="padding-10 form-label center" nowrap>Interview Date</td>
										<td class="padding-10 form-label">Interview Link</td>
										<td class="padding-10 form-label"></td>
									</tr>
									@php $r=0; @endphp
									@foreach($vendors as $vendor)
									@php $r=$r+1; @endphp
									<tr>
										<td class="center padding-10 v-top">{{$r}}
										
										</td>
										<td class="mytdleft padding-10 v-top">{{$vendor->companyname}} [{{$vendor->tiername}}]
										</td>
										<td class="center padding-10 v-top" nowrap>{{date('d\-m\-Y, h:i A',strtotime($vendor->participationdate))}}</td>
										<td class="center padding-10 v-top">@if($vendor->interviewdate){{ date('d\-m\-Y h:i A',strtotime($vendor->interviewdate)) }}@endif</td>
										<td class="padding-10 v-top" nowrap>{{ $vendor->interviewlink }}</td>
										<td class="padding-10 center">
											<a href="{{ route('view.deptparticipations',Crypt::encrypt($vendor->participationid))}}">
												<button type="button" class="btn btn-info width-100" style="margin-top:2px;">
													<i class="fa fa-hand-o-right"></i> View Files
												</button>
											</a>											
										</td>
										
									</tr>
									@php
									$intDate='';
									if($vendor->interviewdate!='')
									$intDate	=	date('d\-m\-Y',strtotime($vendor->interviewdate));
									
									@endphp
									@endforeach
								</table>
							</div>
						</div>
					</div>
				
					<div class="col-sm-12">&nbsp;</div>
				</div>		
			</form>
		</div>
	</div>
</div>
@endif


</div>
</div>


						
				</div><!-- /.col -->
			</div><!-- /.row -->
		</div><!-- /.page-content -->
	
		
	</div>
</div>
<script src="{{ asset('panel/assets/js/jquery-2.1.4.min.js') }}"></script>
<script src="{{ asset('panel/assets/js/ace-elements.min.js') }}"></script>
<script src="{{ asset('panel/assets/js/ace.min.js') }}"></script>


<script>
function prepareWorkOrder(rl,requestid)
{
	if($('input[name="vendorid"]:checked').length==0)
	{
		bootbox.alert("Please select vendor name.");
		return false;
	}
	
	bootbox.confirm('<br><i class="fa fa-angle-double-right"></i> Have you reviewed all resumes submitted by all vendors?<br><i class="fa fa-angle-double-right"></i> You are about to prepare a work order for the selected vendor.<br><i class="fa fa-angle-double-right"></i> Is the MoM prepared?<br><i class="fa fa-angle-double-right"></i> Has the Marking Sheet been prepared?<br><br><b>Do you wish to continue?</b>',function(result){
		if(result)
		{
			var vendorid	= 	$('input[name="vendorid"]:checked').val();
			$.ajax({
				url: rl,
				type: 'POST',
				data: {'vendorid':vendorid,'requestid':requestid},
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // CSRF token
				},
				success: function (response) {
					if(response.status==200)
					{
						$("#generateworkorder").submit();
					}
				},
				error: function (xhr) {
					if (xhr.responseJSON && xhr.responseJSON.errors) {
						var errors = xhr.responseJSON.errors;
						var allMessages = '';

						$.each(errors, function(field, messages) {
							$.each(messages, function(index, msg) {
								allMessages += msg + '<br>';
							});
						});
						bootbox.alert(allMessages);
						setTimeout(function() { $(".no-skin").css("padding-right",""); },5000);
					}			
				}
			});
		}
	});	
}


jQuery(function($) {

    if ($('#committee_order_letter').length) {

        $('#committee_order_letter').ace_file_input({
            no_file: 'No File ...',
            btn_choose: 'Committee Order Letter*',
            btn_change: 'Change',
            btn_name: 'fourthimage',
            thumbnail: false
        });
    }

});


function SetInterviewLink(rl,participationid)
{
	bootbox.confirm('Do you want to set interview link?',function(result){
		if(result)
		{
			var interviewlink	=	$("#interviewlink"+participationid).val();
			$.ajax({
				url: rl,
				type: 'POST',
				data: {'participationid':participationid,'interviewlink':interviewlink},
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // CSRF token
				},
				success: function (response) {
					if(response.status==200)
					{
						bootbox.alert({
							message: "Interview link updated successfully",
							callback: function () {
								setTimeout(function() { location.reload(); },2000);
							}
						});
						setTimeout(function() { location.reload(); },2000);
					}
				},
				error: function (xhr) {
					if (xhr.responseJSON && xhr.responseJSON.errors) {
						var errors = xhr.responseJSON.errors;
						var allMessages = '';

						$.each(errors, function(field, messages) {
							$.each(messages, function(index, msg) {
								allMessages += msg + '<br>';
							});
						});
						bootbox.alert(allMessages);
						setTimeout(function() { $(".no-skin").css("padding-right",""); },5000);
					}			
				}
			});
		}
	});	
}

function SetInterviewDate1(rl,requestid)
{
	var interviewdate = $("#interview_date").val();
	if(interviewdate=='')
	{
		bootbox.alert('Please enter interview date.');
		return false;
	}
	bootbox.confirm('Do you want to set interview date?',function(result){
		if(result)
		{
			$.ajax({
				url: rl,
				type: 'POST',
				data: {'requestid':requestid,'interviewdate':interviewdate},
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // CSRF token
				},
				success: function (response) {
					if(response.status==200)
					{
						bootbox.alert({
							message: "Interview date updated successfully",
							callback: function () {
								setTimeout(function() { location.reload(); },2000);
							}
						});
						setTimeout(function() { location.reload(); },2000);
					}
				},
				error: function (xhr) {
					if (xhr.responseJSON && xhr.responseJSON.errors) {
						var errors = xhr.responseJSON.errors;
						var allMessages = '';

						$.each(errors, function(field, messages) {
							$.each(messages, function(index, msg) {
								allMessages += msg + '<br>';
							});
						});
						bootbox.alert(allMessages);
						setTimeout(function() { $(".no-skin").css("padding-right",""); },5000);
					}			
				}
			});
		}
	});	
}

function EnableButton()
{
	$(".prepareorderBtn").prop("disabled","");
	$(".prepareorderBtn").html('Proceed to Work Order <i class="fa fa-arrow-right"></i>');
}

function parseDMY(dateStr) {
	const parts = dateStr.split("-");
	const day = parseInt(parts[0], 10);
	const month = parseInt(parts[1], 10) - 1;
	const year = parseInt(parts[2], 10);
	return new Date(year, month, day);
}


function updateInterviewDate(requestid)
{
    var interviewdate = $("#interview_date").val();

    // Validate interview date
    if ($.trim(interviewdate) === '') {
        bootbox.alert('Please enter interview date.');
        return false;
    }

    var formData = new FormData();

    formData.append('requestid', requestid);
    formData.append('interviewdate', interviewdate);
    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

    // Committee Order Letter (if input is available)
    var fileInput = $('#committee_order_letter')[0];

    if (fileInput) {

        var file = fileInput.files[0];

        if (!file) {
            bootbox.alert('Please upload Committee Order Letter.');
            return false;
        }

        var extension = file.name.split('.').pop().toLowerCase();

        if (extension !== 'pdf') {
            bootbox.alert('Only PDF files are allowed for Committee Order Letter.');
            return false;
        }

        if (file.size > 5 * 1024 * 1024) {
            bootbox.alert('Committee Order Letter must not exceed 5 MB.');
            return false;
        }

        formData.append('committee_order_letter', file);
    }

    bootbox.confirm('Do you confirm this action?', function(result) {

        if (!result) {
            return false;
        }

        var $button = $('.gridbtn');

        $button.prop('disabled', true);

        $.ajax({

            url: '{{ route("updatedept.interviewdate") }}',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,

            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },

            success: function(response) {

                if (response.status == 200) {

                    bootbox.alert({
                        message: response.message,
                        callback: function() {
                            location.reload();
                        }
                    });

                } else {

                    bootbox.alert(response.message || 'Unable to update interview date.');
                }
            },

            error: function(xhr) {

                var message = 'Something went wrong. Please try again.';

                if (xhr.responseJSON && xhr.responseJSON.errors) {

                    var errors = xhr.responseJSON.errors;
                    var allMessages = '';

                    $.each(errors, function(field, messages) {
                        $.each(messages, function(index, msg) {
                            allMessages += '<i class="fa fa-hand-o-right"></i> ' + msg + '<br>';
                        });
                    });

                    message = allMessages;

                } else if (xhr.responseJSON && xhr.responseJSON.message) {

                    message = xhr.responseJSON.message;
                }

                bootbox.alert(message);

                setTimeout(function() {
                    $(".no-skin").css("padding-right", "");
                }, 5000);
            },

            complete: function() {
                $button.prop('disabled', false);
            }

        });
    });
}

</script>


<script src="{{ asset('panel/assets/js/datatablePaginationWithFilter.js') }}"></script>
@endsection