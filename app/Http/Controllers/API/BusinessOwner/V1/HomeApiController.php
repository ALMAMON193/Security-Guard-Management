<?php

namespace App\Http\Controllers\API\BusinessOwner\V1;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class HomeApiController extends Controller
{
    use ApiResponse;
    public function index()
    {
        $userId = auth()->id(); // or some specific user
        $documents = Document::where('user_id', $userId)->first();

        $compliance_status = [
            'coida' => $documents ? ucfirst($documents->coida_status) : 'No Document',
            'uif' => $documents ? ucfirst($documents->uif_status) : 'No Document',
            'psira' => $documents ? ucfirst($documents->psira_status) : 'No Document',
        ];

        $data = [
            'user_name' => 'Welcome back, John',
            'business_name' => 'Security Solutions Ltd',
            'active_contracts' => [
                'active' => 18,
                'pending' => 4,
                'expired' => 2,
                'total' => 24
            ],
            'compliance_status' => $compliance_status,
            'quote_pipeline' => [
                'pending' => 8,
                'sent' => 12,
                'accepted' => 5
            ],
            'staff_availability' => [
                'available' => 42,
                'on_leave' => 15,
                'on_duty' => 28
            ],
            'wallet_overview' => [
                'current_balance' => '$24,580.00',
                'pending_deductions' => '-$1,250.00',
                'expected_payments' => '$0.00'
            ]
        ];

        return $this->sendResponse($data, 'Dashboard data fetched successfully');
    }
}
