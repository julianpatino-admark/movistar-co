<?php

namespace App\Services;

use Admark\GoContact\GoContact;
use Admark\Tracking\Http\Models\Form;
use Admark\Tracking\Http\Repositories\FormRepository;
use App\Http\Requests\TigoLeadRequest;
use Illuminate\Support\Facades\DB;

class TigoLeadService
{
    public function ready(): bool
    {
        $id = (string) config('tigo.database_id');

        return config('tigo.enabled')
            && ctype_digit($id) && (int) $id > 0
            && !in_array($id, [
                (string) config('gocontact.database_id'),
                (string) config('gocontact.routing.alternate_database_id'),
            ], true)
            && filter_var(config('tigo.privacy_url'), FILTER_VALIDATE_URL)
            && parse_url(config('tigo.privacy_url'), PHP_URL_SCHEME) === 'https';
    }

    public function submit(TigoLeadRequest $request): void
    {
        $data = $request->validated();
        $form = Form::whereKey($request->session()->get('tigo.form_id'))
            ->where('id_version', 'tigo-sms')
            ->where('phone', $data['phone'])->where('name', $data['name'])->first();

        if ($form === null) {
            $form = DB::transaction(function () use ($request, $data) {
                $form = Form::create([
                    'name' => $data['name'], 'phone' => $data['phone'],
                    'legal' => '1', 'legal_version' => config('tigo.privacy_version'),
                    'ip' => $request->ip(), 'form_url' => route('tigo.index', ['tsource' => config('tigo.tsource')]),
                    'path' => 'tigo/formulario', 'id_version' => 'tigo-sms',
                    'tsource' => config('tigo.tsource'), 'provider' => 'tigo',
                    'batch_id' => 'TIGO_SMS', 'priority' => 500,
                    // Retry through this campaign's endpoint; never enter the generic queue.
                    'queued' => 0, 'stored' => 1,
                    'form_data' => json_encode([
                        'campaign' => 'tigo-sms', 'medium' => 'sms',
                        'tracking' => $request->session()->get('tigo.tracking', []),
                        'privacy_url' => config('tigo.privacy_url'),
                        'privacy_version' => config('tigo.privacy_version'),
                        'consented_at' => now()->toIso8601String(),
                    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                ]);

                // Persist the fixed destination before HTTP, without advancing the existing split.
                DB::table('gocontact_routing_assignments')->insert([
                    'form_id' => $form->id, 'database_id' => (string) config('tigo.database_id'),
                    'alternate_percentage' => 0, 'created_at' => now(),
                ]);

                return $form;
            });
            $request->session()->put('tigo.form_id', $form->id);
        }

        if ($form->inconcert_status) {
            return;
        }

        $databaseId = DB::table('gocontact_routing_assignments')
            ->where('form_id', $form->id)->value('database_id');
        // Missing assignments must fail closed instead of falling back to the default databases.
        abort_if($databaseId === null, 503, 'El formulario no está disponible en este momento.');

        $response = app(GoContact::class)->executeFlowState([
            'form_id' => $form->id,
            'contact' => $form->name,
            'first_phone' => $form->phone,
            'direct_to_hopper' => true,
        ], $databaseId, 'tigo-'.$form->id);

        app(FormRepository::class)->updateResponse($form, $response);
    }
}
