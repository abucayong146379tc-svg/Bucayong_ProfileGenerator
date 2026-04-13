<!DOCTYPE html>
<html>
<head>
<title>Profile Generator</title>
<style>
body { font-family: 'Segoe UI', sans-serif; padding: 40px; background: #fafafa; }
.container { max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
input, textarea, select { width: 100%; padding: 10px; margin: 5px 0 15px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
button { width: 100%; padding: 10px; cursor: pointer; border: none; border-radius: 5px; font-weight: bold; }
.btn-save { background: #6a0dad; color: white; }
.btn-clear { background: #e53935; color: white; margin-top: 10px; }
</style>
</head>
<body>
<div class="container">
<h2>Generate Personal Profile</h2>
<form action="{{ route('store.profile') }}" method="POST">
@csrf
<input type="text" name="name" placeholder="Name" required>
<input type="number" name="age" placeholder="Age" required>
<input type="text" name="program" placeholder="Program (e.g. BSIT)" required>
<input type="email" name="email" placeholder="Email Address" required>
<select name="gender">
<option value="Male">Male</option>
<option value="Female">Female</option>
</select>
<input type="text" name="hobbies" placeholder="List 5 hobbies (comma separated)" required>
<textarea name="bio" placeholder="Short Biography" required></textarea>
<button type="submit" class="btn-save">Add Profile</button>
</form>

<form action="{{ route('clear.profiles') }}" method="POST">
@csrf
<button type="submit" class="btn-clear">Clear All Profiles</button>
</form>

<hr style="margin: 30px 0;">

<h2>Saved Profiles</h2>
@foreach($profiles as $profile)
<x-profile-card :profile="$profile" />
@endforeach
</div>
</body>
</html>
