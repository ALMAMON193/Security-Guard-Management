<?php

namespace App\Http\Controllers\API\BusinessOwner\V1;

use App\Http\Controllers\Controller;
use App\Models\ServiceOffered;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ServiceOfferedAPIController extends Controller
{
    use ApiResponse;

    public function serviceOffered(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'service_offered'   => 'nullable|array',
            'service_offered.*' => 'string|nullable',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation failed', $validator->errors()->toArray(), 422);
        }

        $user = Auth::user();
        if (!$user) {
            return $this->sendError('Unauthorized', ['error' => 'First Login'], 401);
        }

        // Delete old services and reinsert new ones
        ServiceOffered::where('user_id', $user->id)->delete();

        $services = [];
        foreach ($request->service_offered as $service) {
            $services[] = ServiceOffered::create([
                'user_id' => $user->id,
                'service_offered' => $service,
            ]);
        }
        return $this->sendResponse($services, 'Services updated successfully.');
    }

}
