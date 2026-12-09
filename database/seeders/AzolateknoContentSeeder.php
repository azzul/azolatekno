<?php

namespace Database\Seeders;

use App\Models\CaseStudy;
use App\Models\Client;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class AzolateknoContentSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Testimonials
        $testimonials = [
            [
                'name' => 'Altratex Group',
                'context' => 'Group perusahaan textile di Jawa Tengah dengan 4 factory & 6 depo kain kaos',
                'quote' => 'Web design dan SEO-nya bagus, sekarang web perusahaan textile kami sudah di halaman 1 Google dan banyak yang top 1 Google. Orderan kain meningkat ke WhatsApp kami hariannya capai puluhan order tanpa iklan sama sekali. Dan sudah masuk rekomendasi supplier kain terbaik di ChatGPT dan AI lainnya. Keren sih, totalitas banget dengan biaya yang terjangkau.',
                'rating' => 5,
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Dian Heditio',
                'context' => 'Local Guide · Ulasan Google Maps',
                'quote' => 'Mantap. Kualitas web dan SEO-nya bagus, harga relatif murah, profesional & fast respon. Lanjutkan lur. Mantul.',
                'rating' => 5,
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'AMS Buran',
                'context' => 'Ulasan Google Maps · 5.0 ★',
                'quote' => 'Keren sih, konsultasi gratis dan bener-bener diarahin saran strateginya seperti apa. Jadi plong dan tau strategi ke depannya mau gimana.',
                'rating' => 5,
                'order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Tarmuji',
                'context' => 'Owner, Fajar Rentcar',
                'quote' => 'Saya suka banget.',
                'rating' => 5,
                'order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Hanifan',
                'context' => 'Owner, Merpati Rentcar',
                'quote' => 'Mantap.',
                'rating' => 5,
                'order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Ghozi',
                'context' => 'Klien Azolatekno',
                'quote' => 'Kualitas, profesionalisme, nilai.',
                'rating' => 5,
                'order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($testimonials as $item) {
            Testimonial::updateOrCreate(
                ['name' => $item['name']],
                $item
            );
        }

        // 2. Seed Clients
        $clients = config('clients.list', []);
        $order = 1;
        foreach ($clients as $client) {
            Client::updateOrCreate(
                ['name' => $client['name']],
                [
                    'sector' => $client['sector'] ?? '',
                    'logo' => $client['logo'] ?? null,
                    'description' => $client['description'] ?? '',
                    'website' => $client['website'] ?? null,
                    'slug' => $client['slug'] ?? null,
                    'order' => $order++,
                    'is_active' => true,
                ]
            );
        }

        // 3. Seed Case Studies
        $caseStudies = config('case-studies', []);
        $caseOrder = 1;
        foreach ($caseStudies as $case) {
            CaseStudy::updateOrCreate(
                ['slug' => $case['slug']],
                [
                    'name' => $case['name'],
                    'sector' => $case['sector'] ?? null,
                    'city' => $case['city'] ?? null,
                    'website' => $case['website'] ?? null,
                    'logo' => $case['logo'] ?? null,
                    'hero_subtitle' => $case['hero_subtitle'] ?? null,
                    'services' => $case['services'] ?? [],
                    'related_products' => $case['related_products'] ?? [],
                    'meta' => $case['meta'] ?? [],
                    'challenge' => $case['challenge'] ?? [],
                    'solution_intro' => $case['solution_intro'] ?? null,
                    'solution_points' => $case['solution_points'] ?? [],
                    'results' => $case['results'] ?? [],
                    'faqs' => $case['faqs'] ?? [],
                    'order' => $caseOrder++,
                    'is_active' => true,
                ]
            );
        }
    }
}
