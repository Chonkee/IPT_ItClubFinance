<?php

namespace App\Jobs;

use App\Mail\DuesReceiptMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendDuesReceipt implements ShouldQueue
{
    use Dispatchable, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public $fundCollection
    ) {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $member = $this->fundCollection->member->user;
        $receiptId = $this->fundCollection->id . '-' . strtoupper(substr($this->fundCollection->collected_at->format('Ymd'), 0, 6));

        Mail::to($member->email)->queue(new DuesReceiptMail(
            $member->name,
            $this->fundCollection->amount,
            $receiptId,
            $this->fundCollection->collected_at->format('F d, Y')
        ));
    }
}
