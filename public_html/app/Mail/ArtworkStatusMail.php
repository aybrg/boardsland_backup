<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ArtworkStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $artwork;
    public $status;
    public $reason;

    public function __construct($artwork, $status, $reason = null)
    {
        $this->artwork = $artwork;
        $this->status = $status;
        $this->reason = $reason;
    }

    public function build()
    {
        $subject = $this->status === 'approved' 
            ? '🎉 Your Artwork has been Approved!' 
            : '⚠️ Update on your Artwork: ' . $this->artwork->title;
            
        return $this->subject($subject)->view('emails.artwork_status');
    }
}