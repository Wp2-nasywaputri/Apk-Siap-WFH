<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Routing\Controller;

class SettingApiController extends Controller
{
    public function index()
    {
        $interval = (int) (Setting::where('key', 'wfh_tracking_interval_minutes')->value('value') ?? 5);
        $radius = Setting::where('key', 'wfh_radius_meters')->value('value');
        $officeLat = Setting::where('key', 'office_latitude')->value('value');
        $officeLng = Setting::where('key', 'office_longitude')->value('value');

        return response()->json([
            'trackingIntervalMinutes' => $interval,
            'officeLatitude' => $officeLat !== null ? (float) $officeLat : null,
            'officeLongitude' => $officeLng !== null ? (float) $officeLng : null,
            'radiusMeters' => $radius !== null ? (float) $radius : null,
        ]);
    }
}

