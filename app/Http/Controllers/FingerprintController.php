<?php

namespace App\Http\Controllers;

use App\Services\FingerprintParserService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class FingerprintController extends Controller
{
    protected FingerprintParserService $parser;

    public function __construct(FingerprintParserService $parser)
    {
        $this->parser = $parser;
    }

    public function upload(Request $request)
    {
        $data = $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt'],
        ]);

        $this->parser->parseCsv($data['file']);

        return response()->json([
            'message' => 'Fingerprint logs imported successfully',
        ]);
    }
}

