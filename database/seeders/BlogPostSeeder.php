<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use Illuminate\Database\Seeder;

class BlogPostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title' => 'Why QR menus are the future for MENA restaurants',
                'slug' => 'qr-menus-mena-restaurants',
                'excerpt' => 'How QR menus help restaurants in Lebanon, Jordan, and Egypt serve customers faster.',
                'content' => '<p>QR menus are transforming how MENA restaurants operate. Customers scan once and browse instantly—no app downloads, no printed menu costs.</p><p>With Mata3em, you update prices and items in seconds across all branches.</p>',
            ],
            [
                'title' => 'How to set up your WhatsApp ordering in 10 minutes',
                'slug' => 'whatsapp-ordering-setup',
                'excerpt' => 'A quick guide to connecting your digital menu with WhatsApp orders.',
                'content' => '<p>WhatsApp is the preferred ordering channel across MENA. Mata3em pre-fills order messages with items, quantities, and table numbers.</p><p>Follow our onboarding wizard to go live in under ten minutes.</p>',
            ],
            [
                'title' => '5 ways a digital menu increases restaurant revenue',
                'slug' => 'digital-menu-restaurant-revenue',
                'excerpt' => 'Digital menus boost upsells, reduce errors, and improve customer experience.',
                'content' => '<p>Featured items, high-quality photos, and multilingual menus help guests order more confidently.</p><p>Analytics show which dishes get attention so you can optimize your menu.</p>',
            ],
        ];

        foreach ($posts as $post) {
            BlogPost::query()->updateOrCreate(
                ['slug' => $post['slug']],
                [
                    ...$post,
                    'author_name' => 'Mata3em Team',
                    'is_published' => true,
                    'published_at' => now(),
                ]
            );
        }
    }
}
