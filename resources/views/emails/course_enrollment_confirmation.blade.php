<p>Hello {{ $user->name }},</p>

<p>
We’re happy to let you know that your enrollment was <strong>successful</strong>!
</p>

<p>
You are now enrolled in the course: <strong>{{ $course->name }}</strong>.
</p>

<p>
To access your course and start learning, please click the link below:
</p>

<p>
<a href="{{ url('http://localhost:5173/course/'.$course->slug) }}">
{{ $course->name }}
</a>
</p>

<p>
If you have any questions or need assistance, feel free to reach out to us at any time.
</p>

<p>
Thank you for choosing to learn with us,<br>
<strong>The Team</strong>
</p>
