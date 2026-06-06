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

class BulkTenantSeeder extends Seeder
{
    protected array $restaurants = [
        [
            'id'    => 'burger-lab',
            'name'  => 'Burger Lab',
            'phone' => '+96170111001',
            'email' => 'owner@burgerlab.com',
            'plan'  => 'pro',
            'country' => 'Lebanon',
            'city'    => 'Beirut',
            'branches' => [
                ['en' => 'Hamra Branch',    'ar' => 'فرع الحمرا'],
                ['en' => 'Achrafieh Branch','ar' => 'فرع الأشرفية'],
            ],
        ],
        [
            'id'    => 'levant-kitchen',
            'name'  => 'Levant Kitchen',
            'phone' => '+96279111002',
            'email' => 'owner@levantkitchen.com',
            'plan'  => 'starter',
            'country' => 'Jordan',
            'city'    => 'Amman',
            'branches' => [
                ['en' => 'Abdoun Branch', 'ar' => 'فرع عبدون'],
            ],
        ],
        [
            'id'    => 'nour-bistro',
            'name'  => 'Nour Bistro',
            'phone' => '+20102111003',
            'email' => 'owner@nourbistro.com',
            'plan'  => 'pro',
            'country' => 'Egypt',
            'city'    => 'Cairo',
            'branches' => [
                ['en' => 'Zamalek Branch',  'ar' => 'فرع الزمالك'],
                ['en' => 'Maadi Branch',    'ar' => 'فرع المعادي'],
                ['en' => 'New Cairo Branch','ar' => 'فرع القاهرة الجديدة'],
            ],
        ],
        [
            'id'    => 'saffron-uae',
            'name'  => 'Saffron UAE',
            'phone' => '+97150111004',
            'email' => 'owner@saffronuae.com',
            'plan'  => 'enterprise',
            'country' => 'UAE',
            'city'    => 'Dubai',
            'branches' => [
                ['en' => 'Downtown Branch', 'ar' => 'فرع وسط المدينة'],
                ['en' => 'JBR Branch',      'ar' => 'فرع الجي بي آر'],
                ['en' => 'Deira Branch',    'ar' => 'فرع ديرة'],
            ],
        ],
        [
            'id'    => 'tawlet-lb',
            'name'  => 'Tawlet',
            'phone' => '+96171111005',
            'email' => 'owner@tawlet.com',
            'plan'  => 'starter',
            'country' => 'Lebanon',
            'city'    => 'Beirut',
            'branches' => [
                ['en' => 'Mar Mikhael Branch', 'ar' => 'فرع مار مخايل'],
            ],
        ],
        [
            'id'    => 'mashawi-house',
            'name'  => 'Mashawi House',
            'phone' => '+96279222006',
            'email' => 'owner@mashawihouse.com',
            'plan'  => 'pro',
            'country' => 'Jordan',
            'city'    => 'Irbid',
            'branches' => [
                ['en' => 'Irbid Main', 'ar' => 'إربد الرئيسي'],
                ['en' => 'Zarqa Branch', 'ar' => 'فرع الزرقاء'],
            ],
        ],
        [
            'id'    => 'sea-view-alex',
            'name'  => 'Sea View',
            'phone' => '+20103333007',
            'email' => 'owner@seaview.com',
            'plan'  => 'starter',
            'country' => 'Egypt',
            'city'    => 'Alexandria',
            'branches' => [
                ['en' => 'Corniche Branch', 'ar' => 'فرع الكورنيش'],
            ],
        ],
        [
            'id'    => 'al-baik-dxb',
            'name'  => 'Al Baik Dubai',
            'phone' => '+97155444008',
            'email' => 'owner@albaik-dxb.com',
            'plan'  => 'enterprise',
            'country' => 'UAE',
            'city'    => 'Abu Dhabi',
            'branches' => [
                ['en' => 'Mall Branch',     'ar' => 'فرع المول'],
                ['en' => 'Airport Branch',  'ar' => 'فرع المطار'],
                ['en' => 'Marina Branch',   'ar' => 'فرع المارينا'],
                ['en' => 'Khalidiyah Branch','ar' => 'فرع الخالدية'],
            ],
        ],
        [
            'id'    => 'pizza-palace-lb',
            'name'  => 'Pizza Palace',
            'phone' => '+96176555009',
            'email' => 'owner@pizzapalace.lb',
            'plan'  => 'pro',
            'country' => 'Lebanon',
            'city'    => 'Tripoli',
            'branches' => [
                ['en' => 'Mina Branch',   'ar' => 'فرع الميناء'],
                ['en' => 'Zahrieh Branch','ar' => 'فرع الزاهرية'],
            ],
        ],
        [
            'id'    => 'falafel-king',
            'name'  => 'Falafel King',
            'phone' => '+96279666010',
            'email' => 'owner@falafelking.com',
            'plan'  => 'starter',
            'country' => 'Jordan',
            'city'    => 'Aqaba',
            'branches' => [
                ['en' => 'Aqaba Main', 'ar' => 'العقبة الرئيسي'],
            ],
        ],
    ];

    protected array $categoryNames = [
        ['en' => 'Starters',  'ar' => 'مقبلات'],
        ['en' => 'Mains',     'ar' => 'أطباق رئيسية'],
        ['en' => 'Grills',    'ar' => 'مشاوي'],
        ['en' => 'Salads',    'ar' => 'سلطات'],
        ['en' => 'Drinks',    'ar' => 'مشروبات'],
        ['en' => 'Desserts',  'ar' => 'حلويات'],
    ];

    protected array $menuItems = [
        'Starters' => [
            ['en' => 'Hummus',        'ar' => 'حمص',           'price' => 5.50, 'featured' => true],
            ['en' => 'Moutabal',      'ar' => 'متبل',           'price' => 5.50],
            ['en' => 'Falafel Plate', 'ar' => 'طبق فلافل',     'price' => 7.00, 'featured' => true],
            ['en' => 'Stuffed Grape Leaves','ar' => 'ورق عنب', 'price' => 8.50],
            ['en' => 'Kibbeh',        'ar' => 'كبة',            'price' => 9.00],
        ],
        'Mains' => [
            ['en' => 'Shawarma Plate', 'ar' => 'طبق شاورما',   'price' => 14.00, 'featured' => true],
            ['en' => 'Grilled Chicken','ar' => 'دجاج مشوي',    'price' => 16.50],
            ['en' => 'Lamb Chops',     'ar' => 'كستليتة ضأن',  'price' => 22.00, 'featured' => true],
            ['en' => 'Grilled Fish',   'ar' => 'سمك مشوي',     'price' => 19.50],
            ['en' => 'Vegetarian Bowl','ar' => 'وعاء نباتي',   'price' => 11.00],
        ],
        'Grills' => [
            ['en' => 'Mixed Grill',    'ar' => 'مشاوي مشكلة',  'price' => 28.00, 'featured' => true],
            ['en' => 'Kafta Skewers',  'ar' => 'كفتة مشوية',   'price' => 15.00],
            ['en' => 'Chicken Tawook', 'ar' => 'تاووق دجاج',   'price' => 14.50, 'featured' => true],
            ['en' => 'Shish Tawouk',   'ar' => 'شيش طاووق',    'price' => 14.00],
            ['en' => 'Lamb Kofta',     'ar' => 'كفتة ضأن',     'price' => 16.00],
        ],
        'Salads' => [
            ['en' => 'Fattoush',       'ar' => 'فتوش',          'price' => 7.00, 'featured' => true],
            ['en' => 'Tabbouleh',      'ar' => 'تبولة',         'price' => 7.00],
            ['en' => 'Caesar Salad',   'ar' => 'سلطة سيزر',    'price' => 9.50],
            ['en' => 'Greek Salad',    'ar' => 'سلطة يونانية', 'price' => 8.75],
            ['en' => 'Garden Salad',   'ar' => 'سلطة خضراء',   'price' => 6.50],
        ],
        'Drinks' => [
            ['en' => 'Mint Lemonade',  'ar' => 'ليمون بالنعنع', 'price' => 4.75, 'featured' => true],
            ['en' => 'Fresh Orange',   'ar' => 'عصير برتقال',   'price' => 4.50],
            ['en' => 'Jallab',         'ar' => 'جلاب',          'price' => 4.00, 'featured' => true],
            ['en' => 'Ayran',          'ar' => 'عيران',         'price' => 3.50],
            ['en' => 'Soft Drink',     'ar' => 'مشروب غازي',   'price' => 2.50],
        ],
        'Desserts' => [
            ['en' => 'Kunafa',         'ar' => 'كنافة',         'price' => 7.00, 'featured' => true],
            ['en' => 'Baklava',        'ar' => 'بقلاوة',        'price' => 6.00],
            ['en' => 'Mouhallabieh',   'ar' => 'مهلبية',        'price' => 5.50, 'featured' => true],
            ['en' => 'Om Ali',         'ar' => 'أم علي',        'price' => 6.50],
            ['en' => 'Chocolate Lava', 'ar' => 'كيكة شوكولا',  'price' => 6.75],
        ],
    ];

    public function run(): void
    {
        $plans = Plan::query()->pluck('id', 'slug');

        foreach ($this->restaurants as $data) {
            if (Tenant::query()->find($data['id'])) {
                $this->command?->warn("Tenant [{$data['id']}] already exists — skipping.");
                continue;
            }

            $this->command?->info("Creating tenant: {$data['name']}");

            $planId = $plans[$data['plan']] ?? $plans['starter'];

            $tenant = Tenant::query()->create([
                'id'            => $data['id'],
                'name'          => $data['name'],
                'slug'          => $data['id'],
                'phone'         => $data['phone'],
                'plan_id'       => $planId,
                'trial_ends_at' => now()->addDays(rand(7, 90)),
                'is_active'     => true,
            ]);

            $domain = $data['id'] . '.' . config('moviyum.tenant_domain_suffix', 'localhost');
            $tenant->domains()->create(['domain' => $domain]);
            $tenant->put('email', $data['email']);
            $tenant->put('onboarding_completed', true);
            $tenant->put('country', $data['country']);
            $tenant->put('city', $data['city']);
            $tenant->save();

            $tenant->run(function () use ($data) {
                $this->seedTenantData($data);
            });

            $this->command?->line("  ✓ {$data['name']} ({$data['plan']}) — {$data['email']}");
        }

        $this->command?->newLine();
        $this->command?->info('10 tenants seeded successfully.');
    }

    protected function seedTenantData(array $data): void
    {
        User::query()->create([
            'name'               => $data['name'] . ' Owner',
            'email'              => $data['email'],
            'password'           => Hash::make('password'),
            'email_verified_at'  => now(),
        ]);

        foreach ($data['branches'] as $branchIndex => $branchNames) {
            $branch = new Branch;
            $branch->setTranslations('name', $branchNames);
            $branch->whatsapp_number = $data['phone'];
            $branch->is_active = true;
            $branch->save();

            $sort = 0;
            foreach ($this->categoryNames as $catNames) {
                $category = new Category;
                $category->branch_id  = $branch->id;
                $category->setTranslations('name', $catNames);
                $category->sort_order = $sort++;
                $category->is_active  = true;
                $category->save();

                $items = $this->menuItems[$catNames['en']] ?? [];
                foreach ($items as $itemIndex => $itemData) {
                    $priceVariance = $itemData['price'] * (rand(-10, 10) / 100);
                    $item = new MenuItem;
                    $item->category_id  = $category->id;
                    $item->setTranslations('name', ['en' => $itemData['en'], 'ar' => $itemData['ar']]);
                    $item->setTranslations('description', [
                        'en' => 'Freshly prepared ' . $itemData['en'] . '.',
                        'ar' => 'محضّر طازجاً بأفضل المكوّنات.',
                    ]);
                    $item->price        = round($itemData['price'] + $priceVariance, 2);
                    $item->is_available = true;
                    $item->is_featured  = $itemData['featured'] ?? false;
                    $item->sort_order   = $itemIndex;
                    $item->save();
                }
            }

            // QR codes per table
            $tableCount = rand(4, 8);
            $qrCodes = [];
            for ($t = 1; $t <= $tableCount; $t++) {
                $qrCodes[] = QrCode::query()->create([
                    'branch_id' => $branch->id,
                    'label'     => 'Table ' . $t,
                    'token'     => Str::random(32),
                ]);
            }
            $qrCodes[] = QrCode::query()->create([
                'branch_id' => $branch->id,
                'label'     => 'Takeaway',
                'token'     => Str::random(32),
            ]);

            // 30 days of analytics
            $qrCollection = collect($qrCodes);
            for ($day = 0; $day < 30; $day++) {
                $date = now()->subDays($day);
                foreach (['scan' => [3, 30], 'view' => [8, 60], 'whatsapp_click' => [1, 10]] as $event => [$min, $max]) {
                    $count = rand($min, $max);
                    for ($i = 0; $i < $count; $i++) {
                        Analytic::query()->create([
                            'branch_id'  => $branch->id,
                            'qr_code_id' => $qrCollection->random()->id,
                            'event'      => $event,
                            'ip_address' => '127.0.0.1',
                            'created_at' => $date->copy()->addMinutes(rand(0, 1439)),
                            'updated_at' => $date,
                        ]);
                    }
                }
            }
        }
    }
}
