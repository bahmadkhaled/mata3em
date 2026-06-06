<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\Branch;
use App\Models\Tenant\Category;
use App\Models\Tenant\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OnboardingController extends Controller
{
    public function show(int $step): View|RedirectResponse
    {
        $step = max(1, min(4, $step));

        if ($step > 2 && ! session('onboarding_branch_id') && Branch::query()->doesntExist()) {
            return redirect()->route('tenant.onboarding.step', ['step' => 2]);
        }

        return view("tenant.onboarding.step-{$step}", [
            'step' => $step,
            'tenant' => tenant(),
        ]);
    }

    public function store(Request $request, int $step): RedirectResponse
    {
        return match ($step) {
            1 => $this->storeStep1($request),
            2 => $this->storeStep2($request),
            3 => $this->storeStep3($request),
            default => redirect()->route('tenant.onboarding.step', ['step' => min(4, $step + 1)]),
        };
    }

    public function skip(): RedirectResponse
    {
        return $this->completeOnboarding();
    }

    protected function storeStep1(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name_en' => ['required', 'string', 'min:2', 'max:255'],
            'name_ar' => ['nullable', 'string', 'max:255'],
            'name_fr' => ['nullable', 'string', 'max:255'],
            'default_locale' => ['required', 'in:en,ar,fr'],
            'brand_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);

        $tenant = tenant();
        $tenant->update(['name' => $validated['name_en']]);
        $tenant->put('name_translations', [
            'en' => $validated['name_en'],
            'ar' => $validated['name_ar'] ?? '',
            'fr' => $validated['name_fr'] ?? '',
        ]);
        $tenant->put('default_locale', $validated['default_locale']);
        $tenant->put('brand_color', $validated['brand_color']);

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('logos', 'public');
            $tenant->update(['logo' => $path]);
        }

        $tenant->save();

        return redirect()->route('tenant.onboarding.step', ['step' => 2]);
    }

    protected function storeStep2(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name_en' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'whatsapp_number' => ['nullable', 'string', 'max:50'],
            'address_en' => ['nullable', 'string', 'max:255'],
            'same_hours' => ['sometimes', 'boolean'],
            'open_time' => ['nullable', 'date_format:H:i'],
            'close_time' => ['nullable', 'date_format:H:i'],
            'opening_hours' => ['nullable', 'array'],
        ]);

        $openingHours = $this->buildOpeningHours($request, $validated);

        $branch = new Branch([
            'phone' => $validated['phone'] ?? null,
            'whatsapp_number' => $validated['whatsapp_number'] ?? null,
            'opening_hours' => $openingHours,
            'is_active' => true,
        ]);
        $branch->setTranslations('name', [
            'en' => $validated['name_en'],
            'ar' => '',
            'fr' => '',
        ]);
        $branch->setTranslations('address', [
            'en' => $validated['address_en'] ?? '',
            'ar' => '',
            'fr' => '',
        ]);
        $branch->save();

        session(['onboarding_branch_id' => $branch->id]);

        return redirect()->route('tenant.onboarding.step', ['step' => 3]);
    }

    protected function storeStep3(Request $request): RedirectResponse
    {
        $branchId = session('onboarding_branch_id') ?? Branch::query()->value('id');

        $validated = $request->validate([
            'category_name_en' => ['required', 'string', 'max:255'],
            'category_name_ar' => ['nullable', 'string', 'max:255'],
            'category_image' => ['nullable', 'image', 'max:2048'],
            'item_name_en' => ['required', 'string', 'max:255'],
            'item_name_ar' => ['nullable', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'description_en' => ['nullable', 'string', 'max:1000'],
            'item_image' => ['nullable', 'image', 'max:2048'],
        ]);

        $category = new Category([
            'branch_id' => $branchId,
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $category->setTranslations('name', [
            'en' => $validated['category_name_en'],
            'ar' => $validated['category_name_ar'] ?? '',
            'fr' => '',
        ]);
        $category->save();

        if ($request->hasFile('category_image')) {
            $category->addMedia($request->file('category_image')->getRealPath())
                ->usingFileName($request->file('category_image')->getClientOriginalName())
                ->toMediaCollection('image');
        }

        $item = new MenuItem([
            'category_id' => $category->id,
            'price' => $validated['price'],
            'sort_order' => 1,
            'is_available' => true,
        ]);
        $item->setTranslations('name', [
            'en' => $validated['item_name_en'],
            'ar' => $validated['item_name_ar'] ?? '',
            'fr' => '',
        ]);
        $item->setTranslations('description', [
            'en' => $validated['description_en'] ?? '',
            'ar' => '',
            'fr' => '',
        ]);
        $item->save();

        if ($request->hasFile('item_image')) {
            $item->addMedia($request->file('item_image')->getRealPath())
                ->usingFileName($request->file('item_image')->getClientOriginalName())
                ->toMediaCollection('images');
        }

        return redirect()->route('tenant.onboarding.step', ['step' => 4]);
    }

    protected function buildOpeningHours(Request $request, array $validated): array
    {
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
        $hours = [];

        if ($request->boolean('same_hours', true)) {
            foreach ($days as $day) {
                $hours[$day] = [
                    'open' => true,
                    'from' => $validated['open_time'] ?? '09:00',
                    'to' => $validated['close_time'] ?? '22:00',
                ];
            }

            return $hours;
        }

        foreach ($days as $day) {
            $dayData = $validated['opening_hours'][$day] ?? [];
            $hours[$day] = [
                'open' => (bool) ($dayData['open'] ?? false),
                'from' => $dayData['from'] ?? '09:00',
                'to' => $dayData['to'] ?? '22:00',
            ];
        }

        return $hours;
    }

    protected function completeOnboarding(): RedirectResponse
    {
        $tenant = tenant();
        $tenant->put('onboarding_completed', true);
        $tenant->put('onboarding_completed_at', now()->toIso8601String());
        $tenant->save();

        session()->forget('onboarding_branch_id');

        return redirect()
            ->route('tenant.dashboard')
            ->with('success', 'Setup complete! Your menu is live. 🎉');
    }
}
