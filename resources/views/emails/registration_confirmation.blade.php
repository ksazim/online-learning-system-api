<p><strong>Hello {{ $user->name }},</strong></p>

<p>
Welcome to our community of Tech and AI ! Before you join our community, Please verify your email address by clicking this link bellow: 
    <a style="padding: 2px 20px;
    background-color: goldenrod;
    text-decoration: none;
    color: black;
    border-radius: 5px;" href="{{ url('http://localhost:5173/verified/'.$token) }}">Verify</a>
</p>

<p>
We are excited to Welcome you !
</p>

<p>
<strong>Best Regards</strong>
<br>
School of AI
</p>
