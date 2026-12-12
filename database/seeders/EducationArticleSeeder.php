<?php

namespace Database\Seeders;

use App\Models\EducationArticle;
use Illuminate\Database\Seeder;

class EducationArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        EducationArticle::firstOrCreate(
            ['slug' => 'memahami-informasi-edukasi-kb'],
            [
                'title' => 'Memahami Informasi Edukasi KB',
                'category' => 'Dasar KB',
                'author_name' => 'Tim Edukasi FemCare',
                'summary' => 'Draf pengantar untuk membantu pengguna menyiapkan pertanyaan seputar keluarga berencana.',
                'content' => 'Informasi pada artikel ini perlu ditinjau oleh editor dan tenaga kesehatan sebelum dipublikasikan. Untuk menentukan pilihan yang sesuai dengan kebutuhan dan kondisi kesehatan, diskusikan pertanyaan Anda bersama tenaga kesehatan.',
                'source_reference' => 'Materi internal FemCare — wajib ditinjau sebelum publikasi.',
                'status' => 'draft',
            ],
        );
    }
}
