<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Livewire\Admin\Leads;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LeadExportController extends Controller
{
    /**
     * Download the leads as CSV, using the same filters as the Leads page.
     */
    public function __invoke(Request $request): StreamedResponse
    {
        $query = Leads::filteredQuery(
            search: $request->query('search'),
            status: $request->query('status'),
            location: $request->query('location'),
            teamSize: $request->query('team'),
            from: $request->query('from'),
            to: $request->query('to'),
        );

        $columns = [
            'id' => 'ID', 'created_at' => 'Received', 'status' => 'Status', 'full_name' => 'Name', 'work_email' => 'Email',
            'phone' => 'Phone', 'company' => 'Company', 'team_size' => 'Team size', 'hq_country' => 'Head office',
            'roles' => 'Roles', 'form_location' => 'Form', 'utm_source' => 'UTM source', 'utm_medium' => 'UTM medium',
            'utm_campaign' => 'UTM campaign', 'utm_content' => 'UTM content', 'utm_term' => 'UTM term',
            'gclid' => 'GCLID', 'fbclid' => 'FBCLID', 'li_fat_id' => 'LinkedIn ID', 'landing_url' => 'Landing URL', 'notes' => 'Notes',
        ];

        $filename = 'gcc-kochi-leads-'.now()->format('Y-m-d-His').'.csv';

        return response()->streamDownload(function () use ($query, $columns) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel opens it cleanly
            fputcsv($out, array_values($columns));
            $query->orderByDesc('created_at')->chunk(500, function ($leads) use ($out, $columns) {
                foreach ($leads as $lead) {
                    $row = [];
                    foreach (array_keys($columns) as $key) {
                        $value = $lead->{$key};
                        $value = $value instanceof \DateTimeInterface ? $value->format('Y-m-d H:i') : (string) $value;
                        // Stop spreadsheet formula injection
                        $row[] = preg_match('/^[=+\-@]/', $value) ? "'".$value : $value;
                    }
                    fputcsv($out, $row);
                }
            });
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
