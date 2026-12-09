<?php

namespace App\Http\Controllers;

use Admark\GoContact\GoContactException;
use App\Http\Requests\TigoLeadRequest;
use App\Services\TigoLeadService;
use Illuminate\Http\Request;

class TigoCampaignController extends Controller
{
    public function index(Request $request, TigoLeadService $leads)
    {
        $tracking = [];
        foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'] as $key) {
            $value = $request->query($key);
            if (is_string($value)) {
                $tracking[$key] = mb_substr($value, 0, 120);
            }
        }
        if ($tracking !== []) {
            $request->session()->put('tigo.tracking', $tracking);
        }

        return response()->view('tigo.index', ['ready' => $leads->ready()])
            ->header('X-Robots-Tag', 'noindex, follow')
            ->header('Cache-Control', 'private, no-store');
    }

    public function store(TigoLeadRequest $request, TigoLeadService $leads)
    {
        if (!$leads->ready()) {
            return $this->unavailable($request, 'Pronto podrás dejar tus datos. Vuelve a visitarnos más adelante.');
        }

        try {
            $leads->submit($request);
        } catch (GoContactException $exception) {
            return $this->unavailable($request, 'No pudimos confirmar tu solicitud. Intenta enviarla nuevamente en unos minutos.');
        }

        $request->session()->put('tigo.success', true);

        return $request->expectsJson()
            ? response()->json(['status' => true, 'redirect' => route('tigo.thanks', ['tsource' => config('tigo.tsource')])])
            : redirect()->route('tigo.thanks', ['tsource' => config('tigo.tsource')]);
    }

    public function thanks(Request $request)
    {
        if (!$request->session()->get('tigo.success')) {
            return redirect()->route('tigo.index', ['tsource' => config('tigo.tsource')]);
        }

        return response()->view('tigo.thanks')->header('X-Robots-Tag', 'noindex, follow')
            ->header('Cache-Control', 'private, no-store');
    }

    private function unavailable(Request $request, string $message)
    {
        return $request->expectsJson()
            ? response()->json(['status' => false, 'message' => $message], 503)
            : redirect()->route('tigo.index', ['tsource' => config('tigo.tsource')])->withInput($request->only('name', 'phone'))
                ->withErrors(['submission' => $message]);
    }
}
