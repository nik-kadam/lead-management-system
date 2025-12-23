<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\CrmLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CrmService
{
    protected $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('services.crm.base_url', 'http://localhost:3000/api');
    }

    /**
     * Send lead data to CRM.
     *
     * @param  \App\Models\Lead  $lead
     * @return void
     */
    public function sendLead(Lead $lead)
    {
        $payload = [
            'name' => $lead->name,
            'email' => $lead->email,
            'phone' => $lead->phone,
            'source' => $lead->source,
            'message' => $lead->message,
        ];

        try {
            $response = Http::post("{$this->baseUrl}/crm-leads", $payload);

            // Log the request and response
            $this->logCrmRequest($lead, $payload, $response->json(), $response->successful() ? '1' : '0');

            if (!$response->successful()) {
                throw new \Exception('Failed to send lead to CRM: ' . $response->body());
            }

            return $response->json();
        } catch (\Exception $e) {
            $this->logCrmRequest($lead, $payload, ['error' => $e->getMessage()], '0');
            throw $e;
        }
    }

    /**
     * Log CRM request and response.
     */
    protected function logCrmRequest(Lead $lead, array $requestPayload, array $responsePayload, string $status): CrmLog
    {
        return CrmLog::create([
            'lead_id' => $lead->id,
            'request_payload' => $requestPayload,
            'response_payload' => $responsePayload,
            'status' => $status,
        ]);
    }
}