<!DOCTYPE html>
<html>
<head>
    <title>Login Credential</title>
</head>
<body style="margin:0; padding:0; font-family:Arial, sans-serif; color:#000000;">

<table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
<tr>
	<td style="text-align:left; height:300px; padding:10px;">
	<b>Dear User,</b><br><br>
	Please find below your login credentials for accessing the CHiPS Empanelment Portal.<br><br>
	
	<b>Login Details</b><br>
	Login URL: <a href="{{$weblink}}" target="_blank">https://empl.cgstate.gov.in</a><br>
	Username/Email: {{$email}}<br>
	Temporary Password: {{$password}}<br><br>
	
	Please use these credentials to log in to the portal. For security reasons, kindly keep your login credentials confidential and do not share them with anyone.<br><br>
	
	If you require any assistance regarding portal access, please contact the Empanelment Team.<br><br>
	
	@include('emails.partials.footer')	
	</td>
</tr>

</table>
</body>
</html>