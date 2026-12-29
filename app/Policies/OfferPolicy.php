<?php

namespace App\Policies;

use App\Models\Offer;
use App\Models\User;

class OfferPolicy
{
    public function view(User $user, Offer $offer): bool
    {
        return $user->isAdmin()
            || $offer->buyer_id === $user->id
            || $offer->seller_id === $user->id;
    }

    public function respond(User $user, Offer $offer): bool
    {
        if (! in_array($offer->status, ['pending', 'counter_offer'], true)) {
            return false;
        }

        $isParticipant = $offer->buyer_id === $user->id || $offer->seller_id === $user->id;

        return $isParticipant && $offer->last_offered_by !== $user->id;
    }

    public function cancel(User $user, Offer $offer): bool
    {
        return $offer->buyer_id === $user->id
            && in_array($offer->status, ['pending', 'counter_offer'], true);
    }
}
