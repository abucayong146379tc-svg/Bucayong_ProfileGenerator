@props(['profile'])
<div style="border: 2px solid #6a0dad; padding: 15px; margin-bottom: 15px; border-radius: 10px; background: #f3e5f5;">
<h3 style="color: #6a0dad;">{{ $profile['name'] }}</h3>
<p><strong>Age:</strong> {{ $profile['age'] }} | <strong>Gender:</strong> {{ $profile['gender'] }}</p>
<p><strong>Program:</strong> {{ $profile['program'] }}</p>
<p><strong>Email:</strong> {{ $profile['email'] }}</p>
<p><strong>Hobbies:</strong> {{ implode(', ', $profile['hobbies']) }}</p>
<p><strong>Bio:</strong> {{ $profile['bio'] }}</p>
</div>