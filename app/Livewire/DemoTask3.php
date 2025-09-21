<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Str;
use App\Models\Registrant;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DemoTask3 extends Component
{
    public ?string $email = null;

    public ?string $first_name = null;
    public ?string $dob = null;

    public bool $isCompany = false;

    public ?string $company_name = null;
    public ?string $nip = null;

    public string $statusMessage = '';

    public function mount(): void
    {
        $this->isCompany = false;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'max:255', Rule::unique('registrants', 'email')],
            'first_name' => ['nullable', 'required_if_declined:isCompany', 'string', 'max:255'],
            'dob' => ['nullable', 'required_if_declined:isCompany', 'date', 'before:today'],
            'nip' => ['nullable', 'required_if_accepted:isCompany', 'regex:/^[0-9]{10}$/', Rule::unique('registrants', 'nip')],
            'company_name' => ['nullable', 'required_if_accepted:isCompany', 'string', 'max:255'],
        ];
    }

    protected $validationAttributes = [
        'first_name' => 'first name',
        'company_name' => 'company name',
        'email' => 'email address',
        'dob' => 'date of birth',
        'nip' => 'tax ID (NIP)',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function register(): void
    {
        $this->email = $this->email ? Str::lower(trim($this->email)) : null;
        $this->first_name = $this->first_name ? trim($this->first_name) : null;
        $this->dob = $this->dob ? trim($this->dob) : null;
        $this->nip = $this->nip ? preg_replace('/[^0-9]/', '', $this->nip) : null;
        $this->company_name = $this->company_name ? trim($this->company_name) : null;

        $validated = $this->validate();

        $data = [
            'email' => $validated['email'],
            'is_company' => (bool) $this->isCompany,
        ];

        if ($this->isCompany) {
            $data['first_name'] = $validated['first_name'] ?? null;
            $data['dob'] = $validated['dob'] ?? null;
        } else {
            $data['nip'] = $validated['nip'] ?? null;
            $data['company_name'] = $validated['company_name'] ?? null;
        }

        try {
            DB::beginTransaction();

            $registrant = Registrant::create($data);

            DB::commit();

            $this->statusMessage = 'Registrant saved. ID: ' . $registrant->id;
        } catch (\Exception $e) {
            DB::rollBack();
            $this->statusMessage = 'Save error: ' . $e->getMessage();
        }
    }

    public function render()
    {
        return view('livewire.demo-task3', [
            'isCompany' => $this->isCompany,
            'first_name' => $this->first_name,
            'company_name' => $this->company_name,
            'email' => $this->email,
            'dob' => $this->dob,
            'nip' => $this->nip,
            'statusMessage' => $this->statusMessage,
        ]);
    }
}
