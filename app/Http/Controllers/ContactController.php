<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    /**
     * Show the contact page.
     */
    public function index()
    {
        return view('contact');
    }

    /**
     * Handle the form submission.
     */
    public function submit(Request $request)
    {
        // Validate the form data
        $validator = Validator::make($request->all(), [
            'name'    => 'required|string|max:100',
            'email'   => 'required|email',
            'message' => 'required|string|max:5000',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            // Send a raw email
            $emailBody = "📩 رسالة جديدة من صفحة تواصل معنا\n\n";
            $emailBody .= "👤 الاسم: " . $request->input('name') . "\n";
            $emailBody .= "📧 البريد الإلكتروني: " . $request->input('email') . "\n\n";
            $emailBody .= "📝 الرسالة:\n" . $request->input('message');

            Mail::raw($emailBody, function ($message) use ($request) {
                $message->to(env('MAIL_TO_ADDRESS'))
                        ->subject('رسالة جديدة من صفحة التواصل');
            });

            return back()->with('success', 'تم إرسال رسالتك بنجاح. شكراً لتواصلك معنا!');
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء إرسال الرسالة. الرجاء المحاولة لاحقاً.');
        }
    }
}
