<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;

class ForgotPassword extends Mailable
{
    use Queueable;
    use SerializesModels;

    protected User $user;
    protected string $resetLink;
    protected string $timeout;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(User $user, string $token)
    {
        $this->user = $user;
        $this->resetLink = route('password.request.token', ['token' => $token, 'email' => $user->email]);
        $this->timeout = (string)config('auth.passwords.users.expire');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('Your password reset for :app_name', ['app_name' => config('app.name')])
        );
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this
            ->view('emails.password-reset')
            ->with([
                'user' => $this->user,
                'resetLink' => $this->resetLink,
                'timeout' => $this->timeout,
            ])
        ;
    }
}
