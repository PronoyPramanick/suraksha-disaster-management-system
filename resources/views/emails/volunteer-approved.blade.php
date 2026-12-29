<h1>Hello {{ $application->name }},</h1>

<p>Your SURAKSHA volunteer application has been approved.</p>

<p>Your Volunteer ID is:</p>
<p style="font-size: 22px; font-weight: bold;">{{ $application->volunteer_id }}</p>

<p>Create your Volunteer account at <a href="{{ route('register', ['type' => 'volunteer']) }}">Volunteer registration</a> using the email address where you received this message and this ID.</p>

<p>Keep this ID private. You will need it to sign in.</p>

<p>SURAKSHA Disaster Management System</p>
