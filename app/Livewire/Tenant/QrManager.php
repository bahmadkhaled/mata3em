<?php

namespace App\Livewire\Tenant;

use App\Models\Tenant\Branch;
use App\Models\Tenant\QrCode;
use Livewire\Attributes\Layout;
use Livewire\Component;
use SimpleSoftwareIO\QrCode\Facades\QrCode as QrGenerator;

#[Layout('layouts.tenant', ['title' => 'QR Codes'])]
class QrManager extends Component
{
    public ?int $branchId = null;

    public string $label = '';

    public function rules(): array
    {
        return [
            'branchId' => ['required', 'exists:branches,id'],
            'label' => ['required', 'string', 'max:255'],
        ];
    }

    public function mount(): void
    {
        $this->branchId = Branch::query()->value('id');
    }

    public function generate(): void
    {
        $this->validate();

        QrCode::query()->create([
            'branch_id' => $this->branchId,
            'label' => $this->label,
        ]);

        $this->label = '';
        $this->dispatch('toast', message: 'QR code generated.', type: 'success');
    }

    public function deleteQr(int $qrId): void
    {
        QrCode::query()->whereKey($qrId)->delete();
        $this->dispatch('toast', message: 'QR code deleted.', type: 'success');
    }

    public function qrSvg(QrCode $qrCode): string
    {
        return QrGenerator::size(72)->generate($qrCode->menuUrl());
    }

    public function render()
    {
        return view('livewire.tenant.qr-manager', [
            'branches' => Branch::query()->orderBy('id')->get(),
            'qrCodes' => QrCode::query()
                ->when($this->branchId, fn ($q) => $q->where('branch_id', $this->branchId))
                ->with('branch')
                ->latest()
                ->get(),
        ]);
    }
}
