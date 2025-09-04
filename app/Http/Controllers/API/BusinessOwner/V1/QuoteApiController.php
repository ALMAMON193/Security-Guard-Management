<?php

namespace App\Http\Controllers\API\BusinessOwner\V1;

use App\Http\Controllers\Controller;
use App\Models\QuoteBuilder;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Models\Quote;
use Illuminate\Support\Facades\Http;

// make sure you have a Quote model

class QuoteApiController extends Controller
{
    use ApiResponse;

    /**
     * Create a new quote
     */
    public function createQuote(Request $request)
    {
        // Validate incoming request
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'client_contact' => 'required|string|max:50',
            'client_email' => 'nullable|email|max:255|unique:quotes,client_email',
            'area_of_operation' => 'nullable|string|max:255',
            'lat'    => 'nullable|numeric',
            'lng'    => 'nullable|numeric',
        ]);

        // Create quote in database
        $quote = Quote::create($validated);

        // Return response
        return $this->sendResponse([
            'quote_id' => $quote->id,
            'client_name' => $quote->client_name,
            'company_name' => $quote->company_name,
        ], 'Quote created successfully');
    }

    //get all Quote
    public function getQuote()
    {

    }

    public function buildQuote(Request $request)
    {
        $validated = $request->validate([
            'quote_id' => 'required|exists:quotes,id',
            'service_type' => 'required|string|max:255',
            'guard_grade' => 'required|string|max:255',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
            'quote_status' => 'nullable|in:pending,approved,rejected,accepted,declined,modified',
        ]);

        // Get the selected quote
        $quote = Quote::findOrFail($validated['quote_id']);

        // Create QuoteBuilder and copy quote details
        $quoteBuilder = QuoteBuilder::create([
            'quote_id' => $quote->id,
            'service_type' => $validated['service_type'],
            'lat' => $validated['lat'] ?? $quote->lat,
            'lng' => $validated['lng'] ?? $quote->lng,
            'guard_grade' => $validated['guard_grade'],
            'quote_status' => $validated['quote_status'] ?? 'pending',
        ]);

        // Optional: Add quote details to response
        $data = [
            'quote_builder' => $quoteBuilder,
            'quote_details' => $quote,
        ];

        return response()->json([
            'success' => true,
            'message' => 'Quote built successfully with details from the selected quote.',
            'data' => $data
        ], 201);
    }
}
