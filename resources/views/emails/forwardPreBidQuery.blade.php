<!DOCTYPE html>
<html>
<head>
    <title>Response to Pre-Bid Queries</title>
</head>
<body style="margin:0; padding:0; font-family:Arial, sans-serif; color:#000000;">

<table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
<tr>
	<td style="text-align:left; height:300px; padding:10px;">
	<b>Dear Sir/Madam,</b><br><br>

	With reference to <b>EoI Ref. No. {{$data->eoinumber}}</b> for <b>{{$data->engagementname}}</b>, pre-bid queries have been raised by the following firms:<br><br>
	
	<table style="border:1px solid #eee; border-collapse:collapse;" border="1">
		<tr>
			<td style="padding:3px; text-align:center;">S. No.</td>
			<td style="padding:3px;">Company Name</td>
		</tr>
	@foreach($vendors as $vendor)
		<tr>
			<td style="padding:3px; text-align:center;">{{$loop->iteration}}</td>
			<td style="padding:3px;">{{$vendor->companyname}}</td>
		</tr>
	@endforeach
	</table>
	<br><br>
	You are requested to kindly review the queries raised by the respective firms and provide your responses at the earliest through the CHiPS Empanelment Portal (<a href="https://empl.cgstate.gov.in">https://empl.cgstate.gov.in</a>) to facilitate the timely completion of the pre-bid process.<br><br>
	
	@include('emails.partials.footer')
	</td>
</tr>

</table>


</body>
</html>