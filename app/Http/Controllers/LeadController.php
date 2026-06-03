<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeadRequest;
use App\Models\Lead;
use Illuminate\Http\RedirectResponse;

class LeadController extends Controller
{
    public function store(StoreLeadRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $meta = [];

        if (! empty($data['vacancy_slug'])) {
            $meta['vacancy_slug'] = $data['vacancy_slug'];
            unset($data['vacancy_slug']);
        }

        Lead::create([
            ...collect($data)->except('vacancy_slug')->toArray(),
            'meta' => $meta ?: null,
            'ip_address' => $request->ip(),
            'status' => 'new',
        ]);

        return back()->with('success', 'Заявка успешно отправлена! Мы свяжемся с вами в ближайшее время.');
    }
}
