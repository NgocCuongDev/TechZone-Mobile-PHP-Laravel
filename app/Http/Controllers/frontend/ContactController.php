<?php
namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact; // nếu bạn có model Contact

class ContactController extends Controller
{
    public function index()
    {
        return view('frontend.contact');
    }

    public function submit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string',
            'message' => 'required|string',
        ]);

        // Lưu vào CSDL
        Contact::create($request->only(['name', 'email', 'subject', 'message']));

        return redirect()->back()->with('success', 'Cảm ơn bạn đã liên hệ!');
    }
}
