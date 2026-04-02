<p>Hello {{ $user->name }},</p>

<p>
You recently enrolled in a course.  
Click the link below to confirm your registration and login (valid for 8 hours):
</p>

<p>
<a href="{{ url('http://127.0.0.1:8000/api/one-time-login?token='.$token) }}">
Login to your account
</a>
</p>

<p>
⚠️ After login, you will be required to set a new password.
</p>

<p>Thank you.</p>
