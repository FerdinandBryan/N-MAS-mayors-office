<?php

namespace App\Mail;

use App\Models\ServiceApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApplicationStatusChanged extends Mailable
{
    use Queueable, SerializesModels;

    public $application;
    public $type;
    public $message;
    public $reason;

    /**
     * Create a new message instance.
     */
    public function __construct(ServiceApplication $application, $type, $message, $reason = null)
    {
        $this->application = $application;
        $this->type = $type;
        $this->message = $message;
        $this->reason = $reason;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $subject = $this->type === 'application_approved' 
            ? 'Application Approved - ' . $this->application->service_name
            : 'Application Update - ' . $this->application->service_name;

        return $this->subject($subject)
                    ->view('emails.application-status')
                    ->with([
                        'applicationId' => $this->application->id,
                        'serviceName' => $this->application->service_name,
                        'fullName' => $this->application->full_name,
                        'status' => $this->type,
                        'message' => $this->message,
                        'reason' => $this->reason,
                        'isApproved' => $this->type === 'application_approved'
                    ]);
    }
}