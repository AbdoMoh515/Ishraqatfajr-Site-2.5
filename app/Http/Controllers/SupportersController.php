<?php

namespace App\Http\Controllers;

use App\Models\Supporter; // تأكد من استيراد الموديل الخاص بالداعمين
use Illuminate\Http\Request;

class SupportersController extends Controller
{
    // In your public controller (e.g., HomeController.php)
public function index()
{
   $supporters = Supporter::orderBy('order', 'asc')->paginate(9);
return view('supporters-page', compact('supporters'));
}
    // ... أي دوال أخرى في الكنترولر ...
}
