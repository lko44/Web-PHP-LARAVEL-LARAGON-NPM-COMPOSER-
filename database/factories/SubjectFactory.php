<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subject>
 */
class SubjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
public function definition(): array
{
    $subjects = [
        'matematika' => 'Mempelajari angka, rumus, dan logika untuk memecahkan masalah kuantitatif.',
        'IPA' => 'Mempelajari ilmu alam seperti fisika, kimia, dan biologi.',
        'IPS' => 'Mempelajari kehidupan sosial manusia dan interaksi dalam masyarakat.',
        'Seni Budaya' => 'Mengekspresikan kreativitas melalui seni musik, tari, rupa, dan teater.',
        'PJOK' => 'Mengembangkan kebugaran jasmani, keterampilan olahraga, dan hidup sehat.',
        'Bahasa Indonesia' => 'Mempelajari tata bahasa, sastra, dan kemampuan berkomunikasi dalam bahasa Indonesia.',
        'Bahasa Inggris' => 'Meningkatkan kemampuan berbicara, membaca, menulis, dan mendengar dalam bahasa Inggris.',
        'Sejarah' => 'Mempelajari peristiwa masa lalu untuk memahami asal-usul dan perkembangan bangsa.',
        'Geografi' => 'Mempelajari bumi, lingkungan, dan hubungan manusia dengan ruang.',
        'Ekonomi' => 'Mempelajari cara manusia mengelola sumber daya untuk memenuhi kebutuhan hidup.',
        'Sosiologi' => 'Menganalisis perilaku sosial dan struktur masyarakat.',
        'Fisika' => 'Mempelajari hukum-hukum alam yang mengatur energi dan materi.',
        'Kimia' => 'Mempelajari struktur, sifat, dan reaksi zat.',
        'Biologi' => 'Mempelajari makhluk hidup dan proses kehidupannya.',
        'Agama' => 'Menumbuhkan keimanan dan akhlak mulia sesuai ajaran agama.',
        'PPKN' => 'Mempelajari nilai-nilai Pancasila dan kewarganegaraan.',
        'TIK' => 'Mempelajari teknologi informasi, komputer, dan penggunaannya.',
        'Produktif RPL' => 'Mempelajari dasar-dasar pemrograman, basis data, dan pengembangan perangkat lunak.',
    ];

    $name = fake()->randomElement(array_keys($subjects));

    return [
        'name' => $name,
        'description' => $subjects[$name],
    ];
}

}
