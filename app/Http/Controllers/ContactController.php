<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\User;
use Throwable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class ContactController extends Controller
{
    public function create()
    {
        abort_unless(Auth::user()?->can('submit_news_ideas'), 403);

        return view('contact');
    }

    public function store(Request $request)
    {
        abort_unless(Auth::user()?->can('submit_news_ideas'), 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $data['role_context'] = Auth::user()->role ?? 'guest';

        $contactMessage = ContactMessage::create($data);
        $recipients = User::query()
            ->whereIn('role', ['editor', 'admin'])
            ->pluck('email')
            ->filter(fn ($email) => ! str_ends_with($email, '@example.com'))
            ->values()
            ->all();

        if (empty($recipients)) {
            $recipients = [config('mail.from.address')];
        }

        try {
            Mail::raw($contactMessage->message, function ($message) use ($contactMessage, $recipients) {
                $message
                    ->to($recipients)
                    ->replyTo($contactMessage->email)
                    ->subject('News idea: '.$contactMessage->subject);
            });
        } catch (TransportExceptionInterface $e) {
            report($e);

            return back()->with('success', __('lang.idea_saved'));
        } catch (Throwable $e) {
            report($e);

            return back()->with('success', __('lang.idea_saved'));
        }

        return back()->with('success', __('lang.idea_saved_email_sent'));
    }
}
