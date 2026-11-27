<!DOCTYPE html>
<html>
	<head>
		<title>No Pre-Bid Queries Received</title>
	</head>
	<body style="margin:0; padding:0; font-family:Arial, sans-serif; color:#000000;">
		<table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
			<tr>
				<td style="text-align:left; padding:10px;">
					<b>Dear Sir/Madam,</b><br><br>

					This is to inform you that no pre-bid queries were received against <b>EoI Ref. No. {{$data->eoinumber}}</b> for <b>{{$data->engagementname}}</b> by the stipulated deadline of {{date('d\-m\-Y, h:i A')}}.<br><br>

					This is submitted for your kind perusal and information.<br><br>


					@include('emails.partials.footer')
				</td>
			</tr>
		</table>
	</body>
</html>
