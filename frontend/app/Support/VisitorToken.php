<?php

namespace App\Support;

use Illuminate\Http\Request;

class VisitorToken
{
    /**
     * Resolve a stable, anonymous visitor token for blog engagement.
     * Browsers send a UUID persisted in localStorage; requests without a valid
     * token fall back to a deterministic IP + user-agent fingerprint.
     */
    public static function fromRequest(Request $request): string
    {
        $header = strtolower(trim((string) $request->header('X-Visitor-Token', '')));

        if (preg_match('/^[a-z0-9][a-z0-9_-]{7,63}$/', $header) === 1) {
            return $header;
        }

        return 'guest-'.substr(hash('sha256', $request->ip().'|'.(string) $request->userAgent()), 0, 32);
    }
}
