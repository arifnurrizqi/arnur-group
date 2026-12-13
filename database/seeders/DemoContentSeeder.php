<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Company;
use App\Models\Inquiry;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use Illuminate\Database\Seeder;

class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $content = [
            'group' => [
                'home' => ['Ide baik. Nilai nyata.', '<p>Kami menghubungkan riset, produksi, produk organik, dan perdagangan untuk membangun nilai yang berkelanjutan.</p>'],
                'about' => ['Satu grup. Empat mesin pertumbuhan.', '<p>Arnur Group adalah kelompok usaha Indonesia yang tumbuh dari semangat membuat sesuatu yang berguna. Setiap unit bergerak mandiri sekaligus saling memperkuat.</p>'],
                'post' => ['Membangun ekosistem usaha yang saling menguatkan', 'Mengapa teknologi, manufaktur, produk konsumsi, dan distribusi tumbuh lebih baik ketika berbagi kapabilitas.'],
                'project' => ['Integrasi Ekosistem Arnur', 'Arnur Group', 'Pemetaan proses lintas unit dari validasi ide hingga akses pasar.', ['Strategy', 'Operations', 'Brand']],
                'product' => ['Kolaborasi Lintas Unit', 'ARN-GRP-001', 'Paket kolaborasi untuk kebutuhan pengembangan produk dari hulu ke hilir.', null],
                'image' => '/assets/images/arnur-group-hero-v2.png',
            ],
            'tech' => [
                'home' => ['Technology made useful.', '<p>Riset, pengembangan, dan dukungan teknologi untuk IoT, embedded system, otomasi, dashboard web, serta infrastruktur digital.</p>'],
                'about' => ['Dari masalah menjadi sistem yang bekerja.', '<p>Kami menggabungkan pemahaman lapangan, rekayasa perangkat keras, dan software untuk menghasilkan solusi yang dapat digunakan dan dikembangkan.</p>'],
                'post' => ['Memulai implementasi IoT tanpa over-engineering', 'Langkah praktis menentukan sensor, konektivitas, dashboard, dan target bisnis sebelum membangun sistem IoT.'],
                'project' => ['Remote Environment Monitoring', 'Pilot Project', 'Sistem pemantauan suhu, kelembapan, dan kualitas udara dengan dashboard real-time.', ['IoT', 'Embedded', 'Web Dashboard']],
                'product' => ['IoT Monitoring Gateway', 'ARN-TECH-001', 'Gateway ringkas untuk menghubungkan sensor lapangan dengan dashboard monitoring.', 2750000],
                'image' => '/assets/images/arnur-tech-hero-v1.png',
            ],
            '3dprint' => [
                'home' => ['From digital to physical.', '<p>Jasa cetak 3D untuk prototipe, komponen fungsional, kebutuhan edukasi, dan produk custom dalam jumlah fleksibel.</p>'],
                'about' => ['Iterasi lebih cepat, hasil lebih nyata.', '<p>Kami membantu menerjemahkan model digital menjadi benda fisik yang dapat diuji, diperbaiki, dan digunakan.</p>'],
                'post' => ['Memilih material yang tepat untuk cetak 3D', 'Perbandingan sederhana PLA, PETG, dan material engineering berdasarkan fungsi serta lingkungan penggunaan.'],
                'project' => ['Functional Sensor Enclosure', 'Arnur Tech', 'Prototipe enclosure sensor yang dirancang untuk perakitan cepat dan pengujian lapangan.', ['FDM', 'CAD', 'PETG']],
                'product' => ['Jasa Cetak Prototipe FDM', 'ARN-3DP-001', 'Pembuatan prototipe berdasarkan file 3D dengan pilihan material dan finishing.', 150000],
                'image' => '/assets/images/arnur-3dprint-hero-v1.png',
            ],
            'sugar' => [
                'home' => ['Sweetness, naturally.', '<p>Gula kristal organik untuk rumah tangga, bisnis kuliner, distributor, dan kebutuhan bahan baku industri.</p>'],
                'about' => ['Kepercayaan di setiap butir.', '<p>Kami membawa potensi komoditas lokal ke dalam produk yang praktis, konsisten, dan relevan bagi pasar modern.</p>'],
                'post' => ['Mengenal karakter gula kristal organik', 'Cara warna, aroma, tekstur, dan proses alami membentuk karakter gula kristal organik.'],
                'project' => ['Pengembangan Pasokan Horeca', 'Mitra Kuliner', 'Penyesuaian ukuran kemasan dan ritme pasokan untuk kebutuhan bisnis kuliner.', ['Supply', 'Packaging', 'Horeca']],
                'product' => ['Gula Kristal Organik', 'ARN-SGR-001', 'Gula kristal alami untuk minuman, memasak, membuat kue, dan kebutuhan usaha.', 45000],
                'image' => '/assets/images/arnur-sugar-hero.png',
            ],
            'store' => [
                'home' => ['Useful tech, within reach.', '<p>Kanal resmi produk hardware dan software Arnur serta perangkat elektronik pilihan untuk orang-orang yang membangun.</p>'],
                'about' => ['Commerce with knowledge.', '<p>Produk dipilih berdasarkan kegunaan dan didukung oleh pemahaman teknis dari ekosistem Arnur.</p>'],
                'post' => ['Checklist komponen untuk memulai proyek maker', 'Daftar perangkat dasar yang membantu proses eksperimen elektronik menjadi lebih rapi dan efektif.'],
                'project' => ['Kurasi Starter Kit Maker', 'Arnur Store', 'Penyusunan paket komponen dasar untuk kebutuhan belajar elektronika dan IoT.', ['Commerce', 'Maker', 'Electronics']],
                'product' => ['IoT Maker Starter Kit', 'ARN-STR-001', 'Paket board, sensor, kabel, dan komponen dasar untuk memulai eksperimen IoT.', 585000],
                'image' => '/assets/images/arnur-store-hero-v1.png',
            ],
        ];

        foreach ($content as $companySlug => $data) {
            $company = Company::query()->where('slug', $companySlug)->firstOrFail();

            Page::query()->updateOrCreate(
                ['company_id' => $company->id, 'slug' => 'home'],
                ['title' => $data['home'][0], 'content' => $data['home'][1], 'template' => 'home', 'status' => 'published', 'published_at' => now()->subMonth()],
            );
            Page::query()->updateOrCreate(
                ['company_id' => $company->id, 'slug' => 'about'],
                ['title' => $data['about'][0], 'content' => $data['about'][1], 'template' => 'default', 'status' => 'published', 'published_at' => now()->subMonth()],
            );

            $postCategory = $this->category($company, 'Insight', 'insight', 'post');
            $projectCategory = $this->category($company, 'Portfolio', 'portfolio', 'project');
            $productCategory = $this->category($company, 'Katalog', 'katalog', 'product');

            Post::query()->updateOrCreate(
                ['company_id' => $company->id, 'slug' => str($data['post'][0])->slug()],
                ['category_id' => $postCategory->id, 'title' => $data['post'][0], 'excerpt' => $data['post'][1], 'content' => '<p>'.$data['post'][1].'</p><h2>Mulai dari kebutuhan nyata</h2><p>Contoh konten ini dapat diedit dari modul Posts pada panel CMS.</p>', 'featured_image' => $data['image'], 'status' => 'published', 'published_at' => now()->subDays(7)],
            );

            Project::query()->updateOrCreate(
                ['company_id' => $company->id, 'slug' => str($data['project'][0])->slug()],
                ['category_id' => $projectCategory->id, 'title' => $data['project'][0], 'client' => $data['project'][1], 'summary' => $data['project'][2], 'description' => '<p>'.$data['project'][2].'</p><p>Detail, hasil, dan dokumentasi project dapat dikembangkan melalui panel CMS.</p>', 'technologies' => $data['project'][3], 'images' => [$data['image']], 'completion_date' => now()->subMonth()->toDateString(), 'is_featured' => true, 'status' => 'published', 'published_at' => now()->subDays(14)],
            );

            Product::query()->updateOrCreate(
                ['company_id' => $company->id, 'slug' => str($data['product'][0])->slug()],
                ['category_id' => $productCategory->id, 'name' => $data['product'][0], 'sku' => $data['product'][1], 'summary' => $data['product'][2], 'description' => '<p>'.$data['product'][2].'</p>', 'specifications' => ['Status' => 'Tersedia', 'Pemenuhan' => 'Hubungi tim Arnur'], 'price' => $data['product'][3], 'stock' => null, 'images' => [$data['image']], 'is_featured' => true, 'status' => 'published', 'published_at' => now()->subDays(10)],
            );

            if ($companySlug === 'tech') {
                Project::query()->updateOrCreate(
                    ['company_id' => $company->id, 'slug' => 'erp-contractor'],
                    ['category_id' => $projectCategory->id, 'title' => 'ERP Contractor', 'landing_path' => '/erp', 'client' => 'Produk Arnur Tech', 'summary' => 'Sistem ERP untuk menyatukan operasional proyek, tim lapangan, progres, dan pelaporan kontraktor.', 'description' => '<p>ERP Contractor dikembangkan dari kebutuhan operasional nyata dan kini tersedia sebagai produk Arnur Tech.</p>', 'technologies' => ['ERP', 'Project Management', 'Web Application'], 'images' => ['/prototype/arnur-tech-erp/assets/erp-contractor-share.jpg'], 'completion_date' => now()->subMonth()->toDateString(), 'is_featured' => true, 'status' => 'published', 'published_at' => now()->subDays(5)],
                );

                Product::query()->updateOrCreate(
                    ['company_id' => $company->id, 'slug' => 'erp-contractor'],
                    ['category_id' => $productCategory->id, 'name' => 'ERP Contractor', 'landing_path' => '/erp', 'sku' => 'ARN-TECH-ERP', 'summary' => 'Platform operasional terpadu untuk perusahaan kontraktor dan tim berbasis proyek.', 'description' => '<p>Kelola pekerjaan, progres lapangan, dokumentasi, dan laporan dalam satu sistem.</p>', 'specifications' => ['Tipe' => 'Web Application', 'Demo' => 'Tersedia'], 'price' => null, 'stock' => null, 'images' => ['/prototype/arnur-tech-erp/assets/erp-contractor-share.jpg'], 'is_featured' => true, 'status' => 'published', 'published_at' => now()->subDays(5)],
                );
            }

            Inquiry::query()->updateOrCreate(
                ['company_id' => $company->id, 'email' => 'demo+'.str_replace('3dprint', 'print', $companySlug).'@example.com'],
                ['source' => 'seed-demo', 'name' => 'Calon Mitra '.$company->name, 'phone' => '6281234567890', 'message' => 'Saya tertarik mengetahui layanan dan peluang kerja sama dengan '.$company->name.'.', 'status' => 'new', 'notes' => 'Contoh inquiry untuk memahami alur pengelolaan lead.'],
            );
        }
    }

    private function category(Company $company, string $name, string $slug, string $type): Category
    {
        return Category::query()->updateOrCreate(
            ['company_id' => $company->id, 'type' => $type, 'slug' => $slug],
            ['name' => $name, 'description' => "Kategori {$name} untuk {$company->name}."],
        );
    }
}
