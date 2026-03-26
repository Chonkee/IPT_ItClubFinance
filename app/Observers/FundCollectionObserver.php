<?php

namespace App\Observers;

use App\Models\FundCollection;

class FundCollectionObserver
{
    /**
     * Handle the FundCollection "created" event.
     */
    public function created(FundCollection $fundCollection): void
    {
        $userId = auth()->id();
        FundLog::create([
            'action' => 'created',
            'model_type' => FundCollection::class,
            'model_id' => $fundCollection->id,
            'old_values' => null,
            'new_values' => $fundCollection->getAttributes(),
            'performed_by' => $userId,
        ]);

        $currentBalance = FundSummary::getBalance();
        FundSummary::updateBalance($currentBalance + $fundCollection->amount);
    }

    public function updated(FundCollection $fundCollection): void
    {
        $userId = auth()->id();
        $oldAmount = $fundCollection->getOriginal('amount');
        $newAmount = $fundCollection->amount;

        FundLog::create([
            'action' => 'updated',
            'model_type' => FundCollection::class,
            'model_id' => $fundCollection->id,
            'old_values' => $fundCollection->getOriginal(),
            'new_values' => $fundCollection->getAttributes(),
            'performed_by' => $userId,
        ]);

        $currentBalance = FundSummary::getBalance();
        $delta = $newAmount - $oldAmount;
        FundSummary::updateBalance($currentBalance + $delta);
    }

    public function deleted(FundCollection $fundCollection): void
    {
        $userId = auth()->id();
        FundLog::create([
            'action' => 'deleted',
            'model_type' => FundCollection::class,
            'model_id' => $fundCollection->id,
            'old_values' => $fundCollection->getAttributes(),
            'new_values' => null,
            'performed_by' => $userId,
        ]);

        $currentBalance = FundSummary::getBalance();
        FundSummary::updateBalance($currentBalance - $fundCollection->amount);
    }

    /**
     * Handle the FundCollection "restored" event.
     */
    public function restored(FundCollection $fundCollection): void
    {
        //
    }

    /**
     * Handle the FundCollection "force deleted" event.
     */
    public function forceDeleted(FundCollection $fundCollection): void
    {
        //
    }
}
