<?php

declare(strict_types=1);

namespace App\Integrations\Vanyard;

use Illuminate\Container\Attributes\Bind;

#[Bind(HttpVanyardClient::class)]
interface VanyardClient
{
    /** @param  string  $body  gotowa treść z EnquiryPayload */
    public function send(string $body): VanyardResult;
}
