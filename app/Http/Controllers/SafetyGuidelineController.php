<?php

namespace App\Http\Controllers;

use App\Models\SafetyGuideline;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SafetyGuidelineController extends Controller
{
    private const DISASTERS = [
        'flood' => 'Flood',
        'cyclone' => 'Cyclone',
        'earthquake' => 'Earthquake',
    ];

    private const PHASES = [
        'before' => 'Before',
        'during' => 'During',
        'after' => 'After',
    ];

    public function index(Request $request): View
    {
        $disaster = $request->query('disaster', 'flood');
        if (! array_key_exists($disaster, self::DISASTERS)) {
            $disaster = 'flood';
        }

        $guidelines = SafetyGuideline::query()
            ->where('is_active', true)
            ->where('disaster_type', $disaster)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('phase');

        return view('safety-guidelines.index', [
            'disaster' => $disaster,
            'disasterLabel' => self::DISASTERS[$disaster],
            'disasters' => self::DISASTERS,
            'phases' => self::PHASES,
            'guidelines' => $guidelines,
            'geminiConfigured' => filled(config('services.gemini.api_key')),
        ]);
    }
}
