<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterSubscriberController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|max:255',
        ]);

        $subscriber = NewsletterSubscriber::where(
            'email',
            $data['email']
        )->first();

        if ($subscriber) {

            if ($subscriber->is_active) {
                return back()->with(
                    'newsletter_info',
                    'You are already subscribed.'
                );
            }

            $subscriber->update([
                'is_active' => true,
                'subscribed_at' => now(),
            ]);

        } else {

            NewsletterSubscriber::create([
                'email' => $data['email'],
                'is_active' => true,
                'subscribed_at' => now(),
            ]);
        }

        return back()->with(
            'newsletter_success',
            'Thank you! You have subscribed successfully.'
        );
    }
}
