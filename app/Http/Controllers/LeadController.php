<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class LeadController extends Controller
{
    /**
     * Save a lead from the landing page form (bottom form or popup).
     */
    public function store(Request $request): JsonResponse
    {
        // Honeypot: bots fill the hidden "website" field. Pretend it worked.
        if (filled($request->input('website'))) {
            return response()->json(['ok' => true], 201);
        }

        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'work_email' => ['required', 'email', 'max:160'],
            'phone' => ['required', 'string', 'max:40', function (string $attribute, mixed $value, \Closure $fail) {
                $digits = strlen(preg_replace('/\D/', '', (string) $value));
                if ($digits < 6 || $digits > 18) {
                    $fail('Please enter a valid phone number.');
                }
            }],
            'company' => ['required', 'string', 'max:160'],
            'team_size' => ['required', Rule::in(Lead::TEAM_SIZES)],
            'hq_country' => ['nullable', Rule::in(Lead::HQ_COUNTRIES)],
            'roles' => ['nullable', 'string', 'max:255'],
            'consent' => ['accepted'],
            'form_location' => ['nullable', Rule::in(array_keys(Lead::LOCATIONS))],
            'page_url' => ['nullable', 'string', 'max:500'],
            'landing_url' => ['nullable', 'string', 'max:500'],
            'utm_source' => ['nullable', 'string', 'max:255'],
            'utm_medium' => ['nullable', 'string', 'max:255'],
            'utm_campaign' => ['nullable', 'string', 'max:255'],
            'utm_content' => ['nullable', 'string', 'max:255'],
            'utm_term' => ['nullable', 'string', 'max:255'],
            'gclid' => ['nullable', 'string', 'max:255'],
            'fbclid' => ['nullable', 'string', 'max:255'],
            'li_fat_id' => ['nullable', 'string', 'max:255'],
        ]);

        // Keep only digits, spaces and the leading +.
        $data['phone'] = trim(preg_replace('/[^\d+ ]/', '', $data['phone']));

        $lead = Lead::create([
            ...Arr::except($data, ['consent']),
            'consent' => true,
            'form_location' => $data['form_location'] ?? 'footer',
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 500),
            'status' => 'new',
        ]);

        return response()->json(['ok' => true, 'id' => $lead->id], 201);
    }
}
