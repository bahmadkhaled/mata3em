<?php

namespace App\Livewire\Tenant;

use App\Models\Tenant\Branch;
use App\Models\Tenant\QrCode;
use Livewire\Component;
use SimpleSoftwareIO\QrCode\Facades\QrCode as QrGenerator;

class OnboardingQr extends Component
{
    public string $label = 'Table 1';

    public ?QrCode $generatedQr = null;

    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:255'],
        ];
    }

    public function generate(): void
    {
        $this->validate();

        $branchId = session('onboarding_branch_id') ?? Branch::query()->value('id');

        if (! $branchId) {
            $this->dispatch('toast', message: 'Create a branch first.', type: 'error');

            return;
        }

        $this->generatedQr = QrCode::query()->create([
            'branch_id' => $branchId,
            'label' => $this->label,
        ]);
    }

    public function qrSvg(): string
    {
        if (! $this->generatedQr) {
            return '';
        }

        return QrGenerator::size(300)->generate($this->generatedQr->menuUrl());
    }

    public function render()
    {
        return view('livewire.tenant.onboarding-qr');
    }
}
