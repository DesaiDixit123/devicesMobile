<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Device;
use Carbon\Carbon;

class DeviceController extends Controller
{
    public function saveDeviceId(Request $request)
    {
        $request->validate([
            'device_id' => 'required',
        ]);

        $device = new Device();
        $device->device_id = $request->device_id;
        $device->save();

        return response()->json([
            'status' => true,
            'message' => 'Device ID saved successfully',
            'data' => $device
        ]);
    }



 public function sendOtp(Request $request)
{
    $request->validate([
        'device_id' => 'required',
        'mobile' => 'required'
    ]);

    $otp = rand(100000, 999999);

    $device = Device::updateOrCreate(
        ['device_id' => $request->device_id], // Search condition
        [
            'mobile' => $request->mobile,
            'otp' => $otp
        ]
    );

    return response()->json([
        'status' => true,
        'message' => 'OTP generated successfully',
        'otp' => $otp,
        'data' => $device
    ]);
}



public function verifyOtp(Request $request)
{
    $request->validate([
        'mobile' => 'required',
        'otp' => 'required'
    ]);

    $device = Device::where('mobile', $request->mobile)
        ->where('otp', $request->otp)
        ->first();

    if ($device) {
        // ✅ Check if created_at is older than 1 year
        $createdDate = Carbon::parse($device->created_at);
        $oneYearAgo = now()->subYear();

        if ($createdDate->lessThanOrEqualTo($oneYearAgo)) {
            // 1 year old → device_id blank
            $device->device_id = null;
            $device->save();
        }

        return response()->json([
            'status' => true,
            'message' => 'OTP verified successfully'
        ]);
    } else {
        return response()->json([
            'status' => false,
            'message' => 'Invalid OTP'
        ]);
    }
}

}
