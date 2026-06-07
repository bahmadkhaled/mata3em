<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\Tenant;
use App\Models\Tenant\Analytic;
use App\Models\Tenant\Branch;
use App\Models\Tenant\Category;
use App\Models\Tenant\MenuItem;
use App\Models\Tenant\QrCode;
use App\Models\Tenant\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $proPlan = Plan::query()->where('slug', 'pro')->first();
        if (! $proPlan) {
            $this->command?->warn('Pro plan not found. Run PlanSeeder first.');

            return;
        }

        $tenant = Tenant::query()->find('demo');

        if (! $tenant) {
            $tenant = Tenant::query()->create([
                'id' => 'demo',
                'name' => 'Demo Restaurant',
                'slug' => 'demo',
                'phone' => '+96170000000',
                'plan_id' => $proPlan->id,
                'trial_ends_at' => now()->addYear(),
                'is_active' => true,
            ]);

            $tenant->domains()->create(['domain' => 'demo.localhost']);
            $tenant->put('email', 'demo@Mata3em.com');
            $tenant->put('onboarding_completed', true);
            $tenant->save();
        } else {
            $tenant->update([
                'name' => 'Demo Restaurant',
                'plan_id' => $proPlan->id,
                'is_active' => true,
            ]);
            $tenant->put('onboarding_completed', true);
            $tenant->save();

            if (! $tenant->domains()->where('domain', 'demo.localhost')->exists()) {
                $tenant->domains()->create(['domain' => 'demo.localhost']);
            }
        }

        $tenant->run(function () {
            $this->seedTenantData();
        });
    }

    protected function seedTenantData(): void
    {
        Analytic::query()->delete();
        QrCode::query()->delete();
        MenuItem::query()->delete();
        Category::query()->delete();
        Branch::query()->delete();
        User::query()->delete();

        $owner = User::query()->create([
            'name' => 'Demo Owner',
            'email' => 'demo@Mata3em.com',
            'password' => Hash::make('demo1234'),
            'email_verified_at' => now(),
        ]);

        $branches = [
            ['en' => 'Beirut Branch', 'ar' => 'فرع بيروت'],
            ['en' => 'Amman Branch', 'ar' => 'فرع عمان'],
        ];

        $categoryNames = [
            ['en' => 'Burgers', 'ar' => 'برغر'],
            ['en' => 'Pizza', 'ar' => 'بيتزا'],
            ['en' => 'Salads', 'ar' => 'سلطات'],
            ['en' => 'Drinks', 'ar' => 'مشروبات'],
            ['en' => 'Desserts', 'ar' => 'حلويات'],
        ];

        $itemsByCategory = [
            'Burgers' => [
                ['en' => 'Classic Burger', 'ar' => 'برغر كلاسيك', 'price' => 12.50, 'featured' => true],
                ['en' => 'Cheese Burger', 'ar' => 'برغر جبنة', 'price' => 14.00],
                ['en' => 'BBQ Burger', 'ar' => 'برغر باربكيو', 'price' => 15.50, 'featured' => true],
                ['en' => 'Mushroom Burger', 'ar' => 'برغر فطر', 'price' => 13.75],
                ['en' => 'Spicy Chicken Burger', 'ar' => 'برغر دجاج حار', 'price' => 13.00],
            ],
            'Pizza' => [
                ['en' => 'Margherita', 'ar' => 'مارغريتا', 'price' => 11.00],
                ['en' => 'Pepperoni', 'ar' => 'بيبروني', 'price' => 13.50, 'featured' => true],
                ['en' => 'Four Cheese', 'ar' => 'أربع أجبان', 'price' => 14.25],
                ['en' => 'Veggie Supreme', 'ar' => 'خضار سوبر', 'price' => 12.75],
                ['en' => 'Meat Lovers', 'ar' => 'عشاق اللحوم', 'price' => 16.00],
            ],
            'Salads' => [
                ['en' => 'Caesar Salad', 'ar' => 'سلطة سيزر', 'price' => 9.50],
                ['en' => 'Greek Salad', 'ar' => 'سلطة يونانية', 'price' => 8.75],
                ['en' => 'Quinoa Bowl', 'ar' => 'وعاء كينوا', 'price' => 10.25],
                ['en' => 'Fattoush', 'ar' => 'فتوش', 'price' => 7.50, 'featured' => true],
                ['en' => 'Tabbouleh', 'ar' => 'تبولة', 'price' => 7.00],
            ],
            'Drinks' => [
                ['en' => 'Fresh Lemonade', 'ar' => 'ليموناضة طازجة', 'price' => 4.50],
                ['en' => 'Iced Tea', 'ar' => 'شاي مثلج', 'price' => 3.75],
                ['en' => 'Mango Smoothie', 'ar' => 'سموذي مانجو', 'price' => 5.50, 'featured' => true],
                ['en' => 'Espresso', 'ar' => 'إسبريسو', 'price' => 3.00],
                ['en' => 'Mint Lemonade', 'ar' => 'ليموناضة نعناع', 'price' => 4.75],
            ],
            'Desserts' => [
                ['en' => 'Chocolate Lava Cake', 'ar' => 'كيكة شوكولا', 'price' => 6.50, 'featured' => true],
                ['en' => 'Kunafa', 'ar' => 'كنافة', 'price' => 7.00],
                ['en' => 'Cheesecake', 'ar' => 'تشيز كيك', 'price' => 6.25],
                ['en' => 'Ice Cream Scoop', 'ar' => 'آيس كريم', 'price' => 4.00],
                ['en' => 'Fruit Salad', 'ar' => 'سلطة فواكه', 'price' => 5.25],
            ],
        ];

        $firstQrToken = null;

        foreach ($branches as $branchIndex => $branchNames) {
            $branch = new Branch;
            $branch->setTranslations('name', $branchNames);
            $branch->whatsapp_number = '+96170000000';
            $branch->is_active = true;
            $branch->save();

            $sort = 0;
            foreach ($categoryNames as $catNames) {
                $category = new Category;
                $category->branch_id = $branch->id;
                $category->setTranslations('name', $catNames);
                $category->sort_order = $sort++;
                $category->is_active = true;
                $category->save();

                $catKey = $catNames['en'];
                $items = $itemsByCategory[$catKey] ?? [];

                foreach ($items as $itemIndex => $itemData) {
                    $item = new MenuItem;
                    $item->category_id = $category->id;
                    $item->setTranslations('name', ['en' => $itemData['en'], 'ar' => $itemData['ar']]);
                    $item->setTranslations('description', [
                        'en' => 'Freshly prepared '.$itemData['en'].'.',
                        'ar' => 'محضّر طازجاً.',
                    ]);
                    $item->price = $itemData['price'];
                    $item->is_available = true;
                    $item->is_featured = $itemData['featured'] ?? false;
                    $item->sort_order = $itemIndex;
                    $item->save();
                }
            }

            $qrLabels = ['Table 1', 'Table 2', 'Takeaway'];
            foreach ($qrLabels as $label) {
                $qr = QrCode::query()->create([
                    'branch_id' => $branch->id,
                    'label' => $label,
                    'token' => Str::random(32),
                ]);

                if ($branchIndex === 0 && $label === 'Table 1') {
                    $firstQrToken = $qr->token;
                }
            }

            $qrCodes = QrCode::query()->where('branch_id', $branch->id)->get();
            for ($day = 0; $day < 30; $day++) {
                $date = now()->subDays($day);
                $scanCount = random_int(5, 40);
                for ($i = 0; $i < $scanCount; $i++) {
                    Analytic::query()->create([
                        'branch_id' => $branch->id,
                        'qr_code_id' => $qrCodes->random()->id,
                        'event' => 'scan',
                        'ip_address' => '127.0.0.1',
                        'created_at' => $date->copy()->addMinutes(random_int(0, 1439)),
                        'updated_at' => $date,
                    ]);
                }
                for ($i = 0; $i < random_int(10, 80); $i++) {
                    Analytic::query()->create([
                        'branch_id' => $branch->id,
                        'qr_code_id' => $qrCodes->random()->id,
                        'event' => 'view',
                        'ip_address' => '127.0.0.1',
                        'created_at' => $date->copy()->addMinutes(random_int(0, 1439)),
                        'updated_at' => $date,
                    ]);
                }
                for ($i = 0; $i < random_int(1, 15); $i++) {
                    Analytic::query()->create([
                        'branch_id' => $branch->id,
                        'qr_code_id' => $qrCodes->random()->id,
                        'event' => 'whatsapp_click',
                        'ip_address' => '127.0.0.1',
                        'created_at' => $date->copy()->addMinutes(random_int(0, 1439)),
                        'updated_at' => $date,
                    ]);
                }
            }
        }

        if ($firstQrToken) {
            tenant()->put('demo_qr_token', $firstQrToken);
            tenant()->save();
        }

        unset($owner);
    }
}
