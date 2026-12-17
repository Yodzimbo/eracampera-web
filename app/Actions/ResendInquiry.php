<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\InquiryStatus;
use App\Jobs\SendInquiryToVanyard;
use App\Models\Inquiry;
use Illuminate\Support\Facades\DB;

/**
 * Zaczyna wysyłkę do Vanyard od nowa. Dwa kliknięcia naraz dodają jedno zadanie.
 */
class ResendInquiry
{
    /** @return bool false, gdy zapytanie już doszło albo jego wysyłka trwa */
    public function handle(Inquiry $inquiry): bool
    {
        return DB::transaction(function () use ($inquiry): bool {
            $updated = Inquiry::query()->whereKey($inquiry->id)->undelivered()->update(['vanyard_status' => InquiryStatus::Pending]);

            if ($updated === 1) {
                SendInquiryToVanyard::dispatch($inquiry);
            }

            return $updated === 1;
        });
    }
}
