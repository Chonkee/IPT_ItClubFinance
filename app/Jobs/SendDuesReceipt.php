<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendDuesReceipt implements ShouldQueue
{
    use Queueable;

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
