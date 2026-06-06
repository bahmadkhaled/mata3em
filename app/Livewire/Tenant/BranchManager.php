<?php

namespace App\Livewire\Tenant;

use App\Models\Tenant\Branch;
use App\Services\MenuCache;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.tenant', ['title' => 'Branches'])]
class BranchManager extends Component
{
    public bool $showModal = false;

    public ?int $editingId = null;

    public array $form = [
        'name' => ['en' => '', 'ar' => '', 'fr' => ''],
        'phone' => '',
        'whatsapp_number' => '',
        'address' => ['en' => '', 'ar' => '', 'fr' => ''],
        'google_maps_url' => '',
        'latitude' => '',
        'longitude' => '',
        'opening_hours' => [],
        'is_active' => true,
    ];

    public string $localeTab = 'en';

    public array $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

    public function mount(): void
    {
        $this->initOpeningHours();
    }

    protected function initOpeningHours(): void
    {
        foreach ($this->days as $day) {
            $this->form['opening_hours'][$day] = $this->form['opening_hours'][$day] ?? [
                'open' => false,
                'from' => '09:00',
                'to' => '22:00',
            ];
        }
    }

    public function rules(): array
    {
        return [
            'form.name.en' => ['required', 'string', 'max:255'],
            'form.name.ar' => ['nullable', 'string', 'max:255'],
            'form.name.fr' => ['nullable', 'string', 'max:255'],
            'form.phone' => ['nullable', 'string', 'max:50'],
            'form.whatsapp_number' => ['nullable', 'string', 'max:50'],
            'form.google_maps_url' => ['nullable', 'url'],
            'form.latitude' => ['nullable', 'numeric'],
            'form.longitude' => ['nullable', 'numeric'],
        ];
    }

    public function openModal(?int $branchId = null): void
    {
        $this->resetValidation();
        $this->localeTab = 'en';
        $this->editingId = $branchId;

        if ($branchId) {
            $branch = Branch::query()->findOrFail($branchId);
            $this->form = [
                'name' => array_merge(['en' => '', 'ar' => '', 'fr' => ''], $branch->getTranslations('name')),
                'phone' => $branch->phone ?? '',
                'whatsapp_number' => $branch->whatsapp_number ?? '',
                'address' => array_merge(['en' => '', 'ar' => '', 'fr' => ''], $branch->getTranslations('address')),
                'google_maps_url' => $branch->google_maps_url ?? '',
                'latitude' => $branch->latitude !== null ? (string) $branch->latitude : '',
                'longitude' => $branch->longitude !== null ? (string) $branch->longitude : '',
                'opening_hours' => $branch->opening_hours ?? [],
                'is_active' => $branch->is_active,
            ];
            $this->initOpeningHours();
        } else {
            $this->form = [
                'name' => ['en' => '', 'ar' => '', 'fr' => ''],
                'phone' => '',
                'whatsapp_number' => '',
                'address' => ['en' => '', 'ar' => '', 'fr' => ''],
                'google_maps_url' => '',
                'latitude' => '',
                'longitude' => '',
                'opening_hours' => [],
                'is_active' => true,
            ];
            $this->initOpeningHours();
        }

        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate();

        if (! $this->editingId && ! app(\App\Services\PlanLimits::class)->canAddBranch()) {
            $this->dispatch('toast',
                message: 'Branch limit reached. Upgrade your plan.',
                type: 'error'
            );
            auth()->user()?->notify(new \App\Notifications\PlanLimitReachedNotification('branch'));

            return;
        }

        $data = [
            'phone' => $this->form['phone'] ?: null,
            'whatsapp_number' => $this->form['whatsapp_number'] ?: null,
            'google_maps_url' => $this->form['google_maps_url'] ?: null,
            'latitude' => $this->form['latitude'] !== '' ? $this->form['latitude'] : null,
            'longitude' => $this->form['longitude'] !== '' ? $this->form['longitude'] : null,
            'opening_hours' => $this->form['opening_hours'],
            'is_active' => $this->form['is_active'],
        ];

        if ($this->editingId) {
            $branch = Branch::query()->findOrFail($this->editingId);
            $branch->update($data);
        } else {
            $branch = new Branch($data);
        }

        $branch->setTranslations('name', $this->form['name']);
        $branch->setTranslations('address', $this->form['address']);
        $branch->save();

        MenuCache::forgetForBranch($branch->id);

        $this->showModal = false;
        $this->dispatch('toast', message: 'Branch saved.', type: 'success');
    }

    public function toggleActive(int $branchId): void
    {
        $branch = Branch::query()->findOrFail($branchId);
        $branch->update(['is_active' => ! $branch->is_active]);
        MenuCache::forgetForBranch($branchId);
        $this->dispatch('toast', message: 'Branch status updated.', type: 'success');
    }

    public function render()
    {
        return view('livewire.tenant.branch-manager', [
            'branches' => Branch::query()->orderBy('id')->get(),
            'maxLangs' => app(\App\Services\PlanLimits::class)->getMaxLanguages(),
        ]);
    }
}
