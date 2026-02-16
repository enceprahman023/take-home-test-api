<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    private $apiUrl = "https://bit.ly/48ejMhW";

    private function fetchData()
    {
        $response = Http::withoutVerifying()->get($this->apiUrl);
        $json = $response->json();

        $csv = $json['DATA'] ?? '';
        $lines = explode("\n", $csv);
        $headers = explode('|', array_shift($lines));

        $data = [];
        foreach ($lines as $line) {
            $cols = explode('|', $line);
            if (count($cols) === count($headers)) {
                $data[] = array_combine(
                    array_map(fn($h) => strtolower($h), $headers),
                    $cols
                );
            }
        }

        return collect($data);
    }

    public function searchByName(Request $request)
    {
        $request->validate(['name' => 'required']);

        $data = $this->fetchData();
        $result = $data->filter(function($item) use ($request) {
            return strcasecmp($item['nama'], $request->name) === 0;
        })->values();

        return response()->json([
            'success' => true,
            'data' => $result
        ]);
    }

    public function searchByNim(Request $request)
    {
        $request->validate(['nim' => 'required']);

        $data = $this->fetchData();
        $result = $data->where('nim', $request->nim)->values();

        return response()->json([
            'success' => true,
            'data' => $result
        ]);
    }

    public function searchByYmd(Request $request)
    {
        $request->validate(['ymd' => 'required']);

        $data = $this->fetchData();
        $result = $data->where('ymd', $request->ymd)->values();

        return response()->json([
            'success' => true,
            'data' => $result
        ]);
    }
}
