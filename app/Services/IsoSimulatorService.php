<?php

namespace App\Services;

use App\Models\SimulatorProfile;
use App\Models\SimulatorProfileField;
use TerminalHero\Iso8583\Iso8583;
use TerminalHero\Iso8583\Message;

/**
 * Core ISO8583 simulator logic.
 * Given a raw request + a profile, produce the response wire string.
 */
class IsoSimulatorService
{
    protected Iso8583 $iso;

    public function __construct()
    {
        $this->iso = new Iso8583();
    }

    /**
     * Build a response from a raw request based on profile mode.
     *
     * @return array{response_raw: string, message: Message}
     */
    public function respond(SimulatorProfile $profile, string $rawRequest): array
    {
        // Parse incoming request (best effort; keep raw if parse fails)
        $requestMessage = $this->tryParse($rawRequest);

        $mode = $profile->mode;
        $response = match ($mode) {
            'custom' => $this->buildCustomResponse($profile, $requestMessage, $rawRequest),
            default  => $this->buildEchoResponse($profile, $requestMessage),
        };

        $responseRaw = $this->iso->build($response);

        return [
            'response_raw' => $responseRaw,
            'message'      => $response,
        ];
    }

    /**
     * Echo mode: mirror the request fields, switch MTI to response, set RC.
     */
    protected function buildEchoResponse(SimulatorProfile $profile, ?Message $request): Message
    {
        $mti = $profile->response_mti ?: '0210';

        if ($request === null) {
            // Couldn't parse: return bare response with RC set
            return $this->iso->makeMessage($mti)->setResponseCode($profile->response_code);
        }

        // Clone all fields from request (like createResponse with copyAllFields)
        $response = $request->createResponse($profile->response_code, $mti, true);

        // Apply profile overrides: enabled fields with values replace/append
        // Skip bit 39 (RC) — it is set from profile->response_code
        foreach ($profile->fields()->where('enabled', true)->get() as $field) {
            if ($field->bit === 39) {
                continue;
            }
            if ($field->value !== null && $field->value !== '') {
                $response->setField($field->bit, $field->value);
            }
        }

        return $response;
    }

    /**
     * Custom mode: only fields defined in the profile are set.
     * Echo the request's matching fields unless profile specifies other values.
     */
    protected function buildCustomResponse(SimulatorProfile $profile, ?Message $request, string $rawRequest): Message
    {
        $mti = $profile->response_mti ?: '0210';
        $response = $this->iso->makeMessage($mti);

        // Copy STAN / RRN / PAN etc from request when present (sane defaults)
        if ($request !== null) {
            $matchFields = [2, 3, 4, 7, 11, 12, 13, 37, 41, 42, 49];
            foreach ($matchFields as $bit) {
                if ($request->hasField($bit)) {
                    $response->setField($bit, $request->getField($bit));
                }
            }
        }

        // Profile fields are the source of truth
        $enabled = $profile->fields()->where('enabled', true)->get();
        foreach ($enabled as $field) {
            if ($field->value === null || $field->value === '') {
                // empty value in custom mode = drop (don't include bit)
                $response->removeField($field->bit);
            } else {
                $response->setField($field->bit, $field->value);
            }
        }

        // Ensure RC is set even when not in profile
        $response->setResponseCode($profile->response_code);

        return $response;
    }

    protected function tryParse(string $raw): ?Message
    {
        try {
            return $this->iso->parse($raw);
        } catch (\Throwable) {
            return null;
        }
    }

    public function tryParseToArray(string $raw): ?array
    {
        $message = $this->tryParse($raw);
        return $message?->toArray();
    }
}