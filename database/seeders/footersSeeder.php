<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\footers;

class footersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $footersData = [
            [
                'key_name' => 'company_name',
                'value' => 'Coffee Shop'
            ],
            [
                'key_name' => 'operating_hours_weekday',
                'value' => 'Senin - Jumat: 08.00 - 22.00'
            ],
            [
                'key_name' => 'operating_hours_weekend',
                'value' => 'Sabtu - Minggu: 09.00 - 23.00'
            ],
            [
                'key_name' => 'address',
                'value' => 'Jl. Kopi No. 123, Jakarta Selatan'
            ],
            [
                'key_name' => 'phone',
                'value' => '(021) 555-0123'
            ],
            [
                'key_name' => 'whatsapp',
                'value' => '0812-3456-7890'
            ],
            [
                'key_name' => 'email',
                'value' => 'info@coffeeshop.com'
            ],
            [
                'key_name' => 'facebook_url',
                'value' => 'https://facebook.com/coffeeshop'
            ],
            [
                'key_name' => 'instagram_url',
                'value' => 'https://instagram.com/coffeeshop'
            ],
            [
                'key_name' => 'whatsapp_url',
                'value' => 'https://wa.me/6281234567890'
            ],
            [
                'key_name' => 'map_embed_url',
                'value' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.262019857934!2d106.8166663153706!3d-6.211544995498998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e7e2b1b1b1%3A0x2e0b0b0b0b0b0b0b!2sJakarta!5e0!3m2!1sen!2sid!4v1620000000000!5m2!1sen!2sid'
            ]
        ];
        foreach ($footersData as $data) {
            footers::updateOrCreate(
                ['key_name' => $data['key_name']],
                ['value' => $data['value']]
            );
        }
    }
}
