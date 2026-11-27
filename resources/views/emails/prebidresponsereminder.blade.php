<!DOCTYPE html>
<html>
<head>
    <title>Pre-Bid Query Response Reminder</title>
</head>
<body style="margin:0; padding:0; font-family:Arial, sans-serif; color:#000000;">

<table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
	<tr>
		<td style="text-align:left; height:300px; padding:10px;">
			<b>Dear Sir/Madam,</b><br><br>

			This is a gentle reminder that the responses to the pre-bid queries for EoI No. <b>{{$eoi->eoinumber}}</b> are still pending from your end.<br><br>
			
			You are requested to kindly review the queries and provide your responses at the earliest, as the bid submission deadline is {{date('d\-m\-Y, h:i A',strtotime($data->deadlinedate))}}.<br><br>
			
			Kindly ensure that all pending queries are addressed before the deadline.<br><br>
			
			@include('emails.partials.footer')
		</td>
	</tr>
</table>


</body>
</html>