<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FaQ>
 */
class FaQFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['umum', 'menu', 'pemesanan', 'pembayaran', 'layanan', 'lainnya'];
        
        $questions = [
            'Apakah coffee shop ini buka 24 jam?',
            'Bagaimana cara melakukan pemesanan online?',
            'Apakah tersedia menu vegetarian?',
            'Metode pembayaran apa saja yang diterima?',
            'Berapa lama waktu tunggu untuk pesanan?',
            'Apakah bisa pesan untuk acara catering?',
            'Bagaimana jika saya alergi dengan bahan tertentu?',
            'Apakah ada diskon untuk pelanggan setia?',
            'Bisakah saya membatalkan pesanan?',
            'Apakah ada WiFi gratis di coffee shop?'
        ];

        $answers = [
            'Kami buka setiap hari dari pukul 07:00 hingga 22:00. Untuk hari libur nasional, jam operasional mungkin berbeda.',
            'Anda dapat melakukan pemesanan melalui website kami atau dengan scan QR code yang tersedia di setiap meja.',
            'Ya, kami menyediakan berbagai pilihan menu vegetarian dan vegan. Silakan cek menu kami untuk detail lengkap.',
            'Kami menerima pembayaran tunai, kartu debit/kredit, e-wallet (GoPay, OVO, DANA), dan transfer bank.',
            'Waktu tunggu biasanya 10-15 menit untuk minuman dan 15-25 menit untuk makanan, tergantung tingkat keramaian.',
            'Ya, kami melayani catering untuk acara. Mohon hubungi kami minimal 3 hari sebelumnya untuk pemesanan catering.',
            'Mohon informasikan alergi Anda kepada staff kami saat memesan. Kami akan membantu memilihkan menu yang aman.',
            'Ya, kami memiliki program loyalty card. Setiap pembelian akan mendapat poin yang bisa ditukar dengan diskon.',
            'Pembatalan dapat dilakukan maksimal 5 menit setelah konfirmasi pesanan. Setelah itu pesanan tidak dapat dibatalkan.',
            'Ya, kami menyediakan WiFi gratis untuk semua pelanggan. Password WiFi dapat ditanyakan kepada staff kami.'
        ];

        return [
            'question' => $this->faker->randomElement($questions),
            'answer' => $this->faker->randomElement($answers),
            'category' => $this->faker->randomElement($categories),
        ];
    }
}
