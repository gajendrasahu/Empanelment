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
	Welcome to the Empanelment Portal!<br><br>
	Your account has been successfully created on the Chhattisgarh Infotech Promotion Society (CHiPS) Empanelment Portal.<br><br>
	
	You can log in to the portal using the credentials provided below:<br><br>
	
	Login Details<br>
	Login URL: <a href="{{$weblink}}" target="_blank">https://empl.cgstate.gov.in</a><br>
	Username/Email: {{$email}}<br>
	Temporary Password: {{$password}}<br><br>
	
	For security reasons, we strongly recommend that you log in to the portal at your earliest convenience and change your temporary password immediately.<br><br>
	
	Please keep your login credentials confidential and do not share them with anyone.<br><br>
	
	If you require any assistance regarding portal access, please contact the Empanelment Team.<br><br>
	
	@include('emails.partials.footer')	
	</td>
</tr>

</table>


</body>
</html>