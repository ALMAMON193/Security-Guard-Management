<?php

namespace App\Http\Controllers\API\BusinessOwner\V1;

use App\Http\Controllers\Controller;
use App\Mail\QuoteBuiltMail;
use App\Models\QuoteBuilder;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Models\Quote;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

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
        $allquote = Quote::all ();
        return $this->sendResponse($allquote, 'Quote retrieved successfully');


    }
    public function buildQuote(Request $request)
    {
        $validated = $request->validate([
            'quote_id'      => 'required|exists:quotes,id',
            'service_type'  => 'required|string|max:255',
            'guard_grade'   => 'required|string|max:255',
            'site_location' => 'required|string|max:255',
        ]);

        // Get the selected quote
        $quote = Quote::findOrFail($validated['quote_id']);

        // Create QuoteBuilder entry
        $quoteBuilder = QuoteBuilder::create([
            'quote_id'      => $quote->id,
            'service_type'  => $validated['service_type'],
            'site_location' => $validated['site_location'],
            'guard_grade'   => $validated['guard_grade'],
        ]);

        // ✅ Send email to client_email (not client_contact)
        if (!empty($quote->client_email) && filter_var($quote->client_email, FILTER_VALIDATE_EMAIL)) {
            Mail::to($quote->client_email)->send(new QuoteBuiltMail($quote, $quoteBuilder));
        } else {
            \Log::warning("No valid client email found for Quote ID {$quote->id}");
        }

        $data = [
            'quote_builder' => $quoteBuilder,
            'quote_details' => $quote,
        ];

        return $this->sendResponse($data, 'Quote built successfully with details from the selected quote.');
    }


}
