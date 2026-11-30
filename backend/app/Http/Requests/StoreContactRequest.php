<?php

namespace App\Http\Requests;

use App\Services\Content\ServiceCatalog;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactRequest extends FormRequest
{
    public const CHANNELS = ['Facebook', 'Instagram', 'TikTok', 'X'];

    public function authorize(): bool
    {
        return true;
    }

    /**
     * The contact page sends email/phone/message. Service quote forms (e.g. /uslugi/marketing-social-media)
     * add `source` (a service slug) and the extra fields below; `name` is then required.
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50', Rule::when($this->filled('source'), ['regex:/^\+?[\d\s()-]{7,20}$/'])],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'source' => ['nullable', 'string', Rule::in(app(ServiceCatalog::class)->keys())],
            'name' => ['nullable', 'required_with:source', 'string', 'max:120'],
            'package' => ['nullable', 'string', 'max:80'],
            'channels' => ['nullable', 'array', 'max:'.count(self::CHANNELS)],
            'channels.*' => ['string', Rule::in(self::CHANNELS)],
            'ads' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Adres email jest wymagany.',
            'email.email' => 'Podaj prawidłowy adres email.',
            'phone.regex' => 'Podaj prawidłowy numer telefonu.',
            'message.required' => 'Treść wiadomości jest wymagana.',
            'message.min' => 'Wiadomość musi zawierać co najmniej 10 znaków.',
            'name.required_with' => 'Podaj imię i nazwisko lub nazwę firmy.',
            'source.in' => 'Nieznana usługa.',
            'channels.*.in' => 'Wybierz kanały z listy.',
        ];
    }

    /**
     * Fields stored in contact_requests. Service-form details are written into the message
     * so the admin panel, notification e-mail and SMS show them without a schema change.
     */
    public function contactAttributes(): array
    {
        $data = $this->validated();
        $message = trim($data['message']);

        if (! empty($data['source'])) {
            $service = app(ServiceCatalog::class)->find($data['source']);
            $lines = ['Zapytanie ze strony usługi: '.($service['navLabel'] ?? $data['source'])];
            $lines[] = 'Imię / firma: '.$data['name'];
            if (! empty($data['package'])) {
                $lines[] = 'Pakiet: '.$data['package'];
            }
            if (! empty($data['channels'])) {
                $lines[] = 'Kanały: '.implode(', ', $data['channels']);
            }
            if (array_key_exists('ads', $data) && $data['ads'] !== null) {
                $lines[] = 'Kampanie płatne: '.($data['ads'] ? 'tak' : 'nie');
            }
            $message = implode("\n", $lines)."\n\n".$message;
        }

        return [
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'message' => $message,
        ];
    }

    public function serviceLabel(): ?string
    {
        $source = $this->validated('source');

        return $source ? (app(ServiceCatalog::class)->find($source)['navLabel'] ?? $source) : null;
    }
}
