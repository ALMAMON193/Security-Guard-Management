<?php

namespace App\Mail;

use App\Models\Quote;
use App\Models\QuoteBuilder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QuoteBuiltMail extends Mailable
{
    use Queueable, SerializesModels;
    public Quote $quote;
    public QuoteBuilder $quoteBuilder;

    /**
     * Create a new message instance.
     */
    public function __construct(Quote $quote, QuoteBuilder $quoteBuilder)
    {
        $this->quote = $quote;
        $this->quoteBuilder = $quoteBuilder;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Your Quote Has Been Built')
            ->view('emails.quotes.built')
            ->with([
                'quote' => $this->quote,
                'quoteBuilder' => $this->quoteBuilder,
            ]);
    }

}
