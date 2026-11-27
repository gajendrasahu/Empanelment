@php
$t=1;
$selectedTier = $selectedTier ?? null;
@endphp

<div class="table-responsive" style="margin-top:20px;">
<table class="table table-bordered resource-table">
<tr class="myheadbg">
	<td colspan="6" class="padding-10 form-label resource-table-title">
		Resource Detail
	</td>
</tr>

<tr class="myheadbg">
    <td class="padding-10 form-label center" nowrap style="width:30px;">S.No.</td>
	<td class="padding-10 form-label" style="width:130px;" nowrap>Position & Level</td>
	<td class="padding-10 form-label" style="width:100px;" nowrap>Experience <i class="fa fa-info-circle" title="As per empanelment"></i></td>
	<td class="padding-10 form-label" style="width:130px;" nowrap>Deployment Type</td>
	<td class="padding-10 form-label text-right" style="width:80px;" nowrap>Duration</td>
	<td class="padding-10 form-label" style="width:30px;" nowrap></td>
</tr>
<tbody>
@if($data)
	@php $r=0; @endphp
	@foreach($data as $rec)
	@php 
		$r=$r+1;
		$withoperating	=	number_format(($rec->baseprice+(($rec->baseprice*$pricing->operatingmargin)/100)),'2','.','');
		$withtax		=	number_format(($withoperating+(($withoperating*$pricing->tax)/100)),'2','.','');
		
	@endphp
	<tr class="mytr" id="item-{{ $r }}">
		<td class="mytd v-top center padding-10" nowrap rowspan="3">{{$r}}</td>
		<td class="mytd v-top padding-10" nowrap>{{ucwords(strtolower($rec->role))}}<br>Level-{{$rec->experiencelevel}}</td>
		<td class="mytd v-top padding-10">{{$rec->experience}}</td>
		<td class="mytd v-top padding-10" nowrap>{{ucwords(strtolower($rec->employmenttype))}}</td>
		<td class="mytd v-top padding-10 text-right" nowrap>{{$rec->duration}} Months</td>
		<td class="mytd v-top padding-10 center" nowrap>
			@if($isTemp=='Yes')
			<i class="fa fa-trash" onclick="deletePmEois('deletepmeois','{{ Crypt::encrypt($rec->recordid) }}',{{$r}},'{{ __('messages.confirmation') }}','{{ __('messages.deleted') }}')" title=""></i>			
			@else
			<i class="fa fa-trash" onclick="deletePmEois('delete_pmeois','{{ Crypt::encrypt($rec->recordid) }}',{{$r}},'{{ __('messages.confirmation') }}','{{ __('messages.deleted') }}')" title=""></i>
			@endif
			
			@if($isTemp=='Yes')
			<i class="fa fa-edit" onclick="editEois('edit_eoi','{{ Crypt::encrypt($rec->recordid) }}')" style="margin-left:10px;"></i>
			@else
			<i class="fa fa-edit" onclick="editEois('edit_eoi','{{ Crypt::encrypt($rec->recordid) }}')" style="margin-left:10px;"></i>
			@endif
		</td>
	</tr>
	<tr>
		<td class="mytd v-top padding-10" colspan="6">
		Qualification : @if($rec->qualification!='') {!!$rec->qualification!!} @endif
		</td>
	</tr>
	<tr>
		<td class="mytd v-top padding-10" colspan="6">
		Remark : @if($rec->remark!='') {!!$rec->remark!!} @endif
		</td>
	</tr>
	
	@php
	@endphp
	@endforeach
@endif
@if($data->count()!=0)
<tr>
	<td class="padding-10 form-label tier-choice-cell" colspan="6">
		<!--
		<button type="button" class="btn btn-info" style="width:150px; float:left;" onclick="showPrice('{{ route('showprice.comparison',[Crypt::encrypt($isTemp), Crypt::encrypt($req_id)]) }}')">
			<i class="fa fa-table"></i> View Price
		</button>
		-->
	
		<div class="tier-choice-wrap">
		<input type="hidden" name="grandtotal" id="grandtotal" value="{{$grandtotal}}">
		<input type="hidden" name="recs" id="recs" value="{{$r}}">
		<input type="hidden" name="tier_choice" id="tier_choice" value="0">
		</div>
	</td>
</tr>
@endif
</tbody>
</table>
</div>


<script>

$(this).tooltip({
  html: true,
  boundary: 'window',
  placement: 'auto'
});


$(function () {
  $('.info-icon').each(function () {
    let base    = $(this).data('baseprice');
    let operating = $(this).data('operating');
    let tax     = $(this).data('tax');
    let dur     = $(this).data('duration');
    let total   = $(this).data('total');
    let operMargin = $(this).data('operatingmargin');
    let taxPercent = $(this).data('taxpercent');

    // Build tooltip table HTML
    let html =
      '<table>' +
        '<tr><td class="padding-5 text-left">Base Price (A)</td>' +
            '<td class="padding-5 text-left format-indian" data-value="' + base + '"></td></tr>' +

        '<tr><td class="padding-5 text-left">Operating Margin (B=A+(A*' + operMargin + ')%)</td>' +
            '<td class="padding-5 text-left format-indian" data-value="' + operating + '"></td></tr>' +

        '<tr><td class="padding-5 text-left">Tax (C=B+(B*' + taxPercent + '%))</td>' +
            '<td class="padding-5 text-left format-indian" data-value="' + tax + '"></td></tr>' +

        '<tr><td class="padding-5 text-left">Duration (D)</td>' +
            '<td class="text-left">' + dur + '</td></tr>' +

        '<tr><td class="padding-5 text-left">Total (E=C*D)</td>' +
            '<td class="padding-5 text-left format-indian" data-value="' + total + '"></td></tr>' +
      '</table>';

    $(this)
      .attr('data-original-title', html)
      .tooltip({
        html: true,
        boundary: 'window',
        placement: 'auto'
      });
  });
});


document.querySelectorAll('.format-indian').forEach(function(el) {
    el.innerText = formatIndianNumber(el.dataset.value);
});

$(document).on('shown.bs.tooltip', '.info-icon', function () {
    let tooltipId = $(this).attr('aria-describedby');
    let tooltipEl = document.getElementById(tooltipId);
    if (!tooltipEl) return;

    tooltipEl.querySelectorAll('.format-indian').forEach(function(el) {
        el.innerText = formatIndianNumber(el.dataset.value);
    });
});
</script>