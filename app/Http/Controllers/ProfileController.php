<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
class ProfileController extends Controller {
public function index() {
// Get profiles from session (empty array if none exist)
$profiles = session()->get('profiles', []);
return view('welcome', compact('profiles'));
}

public function store(Request $request) {
// Get the hobbies string and turn it into an array
$hobbiesArray = explode(',', $request->hobbies);

$newProfile = [
'name' => $request->name,
'age' => $request->age,
'program' => $request->program,
'email' => $request->email,
'gender' => $request->gender,
'hobbies' => $hobbiesArray,
'bio' => $request->bio,
];

// Save into session
session()->push('profiles', $newProfile);
return back();
}

public function clear() {
session()->forget('profiles');
return back();
}
}