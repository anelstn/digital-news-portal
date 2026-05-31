<?php

namespace App\Http\Controllers;

use App\Mail\NewsPortalEmail;
use Throwable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class MailDemoController extends Controller
{
    public function index()
    {
        abort_unless(Auth::user()?->can('send_newsroom_email'), 403);

        return view('mail.demo');
    }

    public function send(Request $request)
    {
        abort_unless(Auth::user()?->can('send_newsroom_email'), 403);

        $validated = $request->validate([
            'receiver_email' => 'required|email:rfc,dns|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        $sender = Auth::user();

        try {
            $senderEmail = filter_var($sender->email, FILTER_VALIDATE_EMAIL)
                ? $sender->email
                : (string) Config::get('mail.from.address');

            Mail::to($validated['receiver_email'])->send(
                new NewsPortalEmail(
                    senderName: $sender->name,
                    senderEmail: $senderEmail,
                    receiverEmail: $validated['receiver_email'],
                    subjectText: $validated['subject'],
                    bodyText: $validated['message']
                )
            );

            return back()->with('success', __('lang.email_sent_successfully'));
        } catch (TransportExceptionInterface $e) {
            report($e);

            return back()->with('error', __('lang.smtp_failed'));
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', __('lang.email_unavailable'));
        }
    }
}
