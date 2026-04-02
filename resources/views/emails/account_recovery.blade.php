<p><strong>Hello {{ $user->name }} ,</strong></p>

<p>
Click the link bellow to reset your password: 
    <a style="padding: 2px 20px;
    background-color: goldenrod;
    text-decoration: none;
    color: black;
    border-radius: 5px;" href="{{ url('https://api.ehaspatal.com/api/reset-password-email-verification?token='.$token) }}">Recover</a>
</p>

<p>
If you still get issue, then contact us directly: support@schoolofai.info
</p>

<p>
<strong>Best Regards</strong>
<br>
School of AI
</p>
