<?php

namespace App\Policies;

use App\Models\PungliTicket;
use App\Models\User;

class PungliTicketPolicy
{

    public function viewEvidence(User $user, PungliTicket $ticket): bool
    {
        return ($ticket->user_id !== null && $ticket->user_id === $user->id)
            || $user->isCs()
            || $user->isSuperAdmin()
            || ($user->isAgency() && $ticket->target_agency_type === $user->agency_type);
    }
}
