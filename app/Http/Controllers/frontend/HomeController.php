<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    function index()
    {
        return view('frontend.home');
    }

    function viewContact()
    {
        return view('frontend.contact');
    }

    function viewIntroduce()
    {
        return view('frontend.introduce');
    }

    function viewProduct()
    {
        return view('frontend.product');
    }

    function viewHome()
    {
        return view('frontend.home');
    }

    function submitContact(Request $request)
    {
        $request->validate([
            'name'    => 'required|max:255',
            'email'   => 'required|email',
            'subject' => 'required|max:255',
            'message' => 'required',
        ]);

        Contact::create($request->only(['name', 'email', 'subject', 'message']));

        return back()->with('success', '✅ Đã gửi! Cảm ơn bạn đã liên hệ.');
    }
}
