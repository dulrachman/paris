<?php

namespace Database\Seeders;

use App\Models\DestinationCategory;
use App\Models\TouristDestinations;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        User::factory()->create([
            'name' => 'admin',
            'role_id' => '2',
            'email' => 'admin@gmail.com',
            'nohp' => '7287788221533',
            'tanggal_lahir' => '2002-10-16',
            'password' => Hash::make('123'),
        ]);
        User::factory()->create([
            'name' => 'Recker',
            'role_id' => '1',
            'email' => 'recker@gmail.com',
            'nohp' => '7287788221533',
            'tanggal_lahir' => '2002-10-16',
            'password' => Hash::make('123'),
        ]);

        DestinationCategory::factory()->create([
            'category_name' => 'Pesona Indonesia'
        ]);
        DestinationCategory::factory()->create([
            'category_name' => 'Desa wisata'
        ]);
        DestinationCategory::factory()->create([
            'category_name' => 'Luar Negri'
        ]);


        TouristDestinations::factory()->create([
            'destination_category_id' => 2,
            'embed_gmap' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d64594587.18008037!2d43.36615690000005!3d-8.829143200000003!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd2500503808f13%3A0x34326abe297b8d24!2sTari%20Kecak%20%26%20Api%20Uluwatu!5e0!3m2!1sid!2sid!4v1749880125372!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>',
            'destination_img' => 'img/destinasi/bromo.jpg',
            'destination_name' => 'Bali Uluwatu Kecak Dance Show All Inclusive',
            'city' => 'Pecatu, Kec. Kuta Sel., Kabupaten Badung, Bali, Indonesia',
            'desc' => '<h2>Pengalaman yang Menunggumu</h2><p>Nikmati Pesona Uluwatu dalam Perjalanan Eksklusif!<br><br>Siap merasakan petualangan tak terlupakan di Bali Selatan dengan kenyamanan dan kemewahan penuh? Mari bergabung dalam Private Tour Uluwatu &amp; Pertunjukan Tari Kecak Api, di mana anda akan dimanjakan dengan pemandangan menakjubkan, budaya khas Bali, dan layanan premium tanpa repot!&nbsp;<br><br>Perjalanan Eksklusif dan Nyaman dijemput langsung dari hotel anda dengan kendaraan pribadi ber-AC, Anda akan diantar menuju destinasi ikonik Bali. Tak perlu khawatir soal tiket atau antre panjang — semuanya sudah kami siapkan!</p>',
            'rundown' => '<p>•12:00-15:00 Waktu penjemputan sesuai paket yang di pilih. Noted: pastikan klik see details sebelum melakukan reservasi<br><br>•13:00-14:30 Mengunjungi GWK Cultural Park, NOTED: Hanya untuk pilihan paket yang termasuk GWK saja!<br><br>•15:00-16:00 Mengunjungi Pantai Pandawa/Pantai Melasti/Padang Padang. NOTED: Hanya untuk pilihan paket yang termasuk ke Pantai Pandawa/Melasti atau Padang Padang saja.<br><br>•16:30-19:00 Keliling Pura Uluwatu dan menyaksikan pertunjukan Tari Kecak Api yang spektakuler disaat matahari tenggelam<br><br>•19:30-20:30 Makan malam di Pantai Jimbaran dengan menu Ikan Bakar. Noted: Hanya untuk pilihan paket yang termasuk dinner saja!<br><br>•21:00-21:30 Tiba kembali di hotel&nbsp;</p>',
            'include' => '<ul><li>Ticket</li><li>Hotel</li></ul>',
            'price_adult' => 500000,
            'total_adult_ticket' => 234,
            'price_child' => 300000,
            'total_child_ticket' => 234,
            'price_infant' => 150000,
            'total_infant_ticket' => 234,
            'minimum_total_tourist' => 3,
            'days' => 1,
            'ratings' => 5
        ]);
        TouristDestinations::factory()->create([
            'destination_category_id' => 2,
            'embed_gmap' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d64594587.18008037!2d43.36615690000005!3d-8.829143200000003!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd2500503808f13%3A0x34326abe297b8d24!2sTari%20Kecak%20%26%20Api%20Uluwatu!5e0!3m2!1sid!2sid!4v1749880125372!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>',
            'destination_img' => 'img/destinasi/denpasar.jpg',
            'destination_name' => 'Bali Uluwatu Kecak Dance Show All Inclusive',
            'city' => 'Pecatu, Kec. Kuta Sel., Kabupaten Badung, Bali, Indonesia',
            'desc' => '<h2>Pengalaman yang Menunggumu</h2><p>Nikmati Pesona Uluwatu dalam Perjalanan Eksklusif!<br><br>Siap merasakan petualangan tak terlupakan di Bali Selatan dengan kenyamanan dan kemewahan penuh? Mari bergabung dalam Private Tour Uluwatu &amp; Pertunjukan Tari Kecak Api, di mana anda akan dimanjakan dengan pemandangan menakjubkan, budaya khas Bali, dan layanan premium tanpa repot!&nbsp;<br><br>Perjalanan Eksklusif dan Nyaman dijemput langsung dari hotel anda dengan kendaraan pribadi ber-AC, Anda akan diantar menuju destinasi ikonik Bali. Tak perlu khawatir soal tiket atau antre panjang — semuanya sudah kami siapkan!</p>',
            'rundown' => '<p>•12:00-15:00 Waktu penjemputan sesuai paket yang di pilih. Noted: pastikan klik see details sebelum melakukan reservasi<br><br>•13:00-14:30 Mengunjungi GWK Cultural Park, NOTED: Hanya untuk pilihan paket yang termasuk GWK saja!<br><br>•15:00-16:00 Mengunjungi Pantai Pandawa/Pantai Melasti/Padang Padang. NOTED: Hanya untuk pilihan paket yang termasuk ke Pantai Pandawa/Melasti atau Padang Padang saja.<br><br>•16:30-19:00 Keliling Pura Uluwatu dan menyaksikan pertunjukan Tari Kecak Api yang spektakuler disaat matahari tenggelam<br><br>•19:30-20:30 Makan malam di Pantai Jimbaran dengan menu Ikan Bakar. Noted: Hanya untuk pilihan paket yang termasuk dinner saja!<br><br>•21:00-21:30 Tiba kembali di hotel&nbsp;</p>',
            'include' => '<ul><li>Ticket</li><li>Hotel</li></ul>',
            'price_adult' => 500000,
            'total_adult_ticket' => 234,
            'price_child' => 300000,
            'total_child_ticket' => 234,
            'price_infant' => 150000,
            'total_infant_ticket' => 234,
            'minimum_total_tourist' => 3,
            'days' => 1,
            'ratings' => 5
        ]);
        TouristDestinations::factory()->create([
            'destination_category_id' => 2,
            'embed_gmap' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d64594587.18008037!2d43.36615690000005!3d-8.829143200000003!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd2500503808f13%3A0x34326abe297b8d24!2sTari%20Kecak%20%26%20Api%20Uluwatu!5e0!3m2!1sid!2sid!4v1749880125372!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>',
            'destination_img' => 'img/destinasi/kota-tua.jpg',
            'destination_name' => 'Bali Uluwatu Kecak Dance Show All Inclusive',
            'city' => 'Pecatu, Kec. Kuta Sel., Kabupaten Badung, Bali, Indonesia',
            'desc' => '<h2>Pengalaman yang Menunggumu</h2><p>Nikmati Pesona Uluwatu dalam Perjalanan Eksklusif!<br><br>Siap merasakan petualangan tak terlupakan di Bali Selatan dengan kenyamanan dan kemewahan penuh? Mari bergabung dalam Private Tour Uluwatu &amp; Pertunjukan Tari Kecak Api, di mana anda akan dimanjakan dengan pemandangan menakjubkan, budaya khas Bali, dan layanan premium tanpa repot!&nbsp;<br><br>Perjalanan Eksklusif dan Nyaman dijemput langsung dari hotel anda dengan kendaraan pribadi ber-AC, Anda akan diantar menuju destinasi ikonik Bali. Tak perlu khawatir soal tiket atau antre panjang — semuanya sudah kami siapkan!</p>',
            'rundown' => '<p>•12:00-15:00 Waktu penjemputan sesuai paket yang di pilih. Noted: pastikan klik see details sebelum melakukan reservasi<br><br>•13:00-14:30 Mengunjungi GWK Cultural Park, NOTED: Hanya untuk pilihan paket yang termasuk GWK saja!<br><br>•15:00-16:00 Mengunjungi Pantai Pandawa/Pantai Melasti/Padang Padang. NOTED: Hanya untuk pilihan paket yang termasuk ke Pantai Pandawa/Melasti atau Padang Padang saja.<br><br>•16:30-19:00 Keliling Pura Uluwatu dan menyaksikan pertunjukan Tari Kecak Api yang spektakuler disaat matahari tenggelam<br><br>•19:30-20:30 Makan malam di Pantai Jimbaran dengan menu Ikan Bakar. Noted: Hanya untuk pilihan paket yang termasuk dinner saja!<br><br>•21:00-21:30 Tiba kembali di hotel&nbsp;</p>',
            'include' => '<ul><li>Ticket</li><li>Hotel</li></ul>',
            'price_adult' => 500000,
            'total_adult_ticket' => 234,
            'price_child' => 300000,
            'total_child_ticket' => 234,
            'price_infant' => 150000,
            'total_infant_ticket' => 234,
            'minimum_total_tourist' => 3,
            'days' => 1,
            'ratings' => 5
        ]);
        TouristDestinations::factory()->create([
            'destination_category_id' => 2,
            'embed_gmap' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d64594587.18008037!2d43.36615690000005!3d-8.829143200000003!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd2500503808f13%3A0x34326abe297b8d24!2sTari%20Kecak%20%26%20Api%20Uluwatu!5e0!3m2!1sid!2sid!4v1749880125372!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>',
            'destination_img' => 'img/destinasi/gunung-rinjani.jpg',
            'destination_name' => 'Bali Uluwatu Kecak Dance Show All Inclusive',
            'city' => 'Pecatu, Kec. Kuta Sel., Kabupaten Badung, Bali, Indonesia',
            'desc' => '<h2>Pengalaman yang Menunggumu</h2><p>Nikmati Pesona Uluwatu dalam Perjalanan Eksklusif!<br><br>Siap merasakan petualangan tak terlupakan di Bali Selatan dengan kenyamanan dan kemewahan penuh? Mari bergabung dalam Private Tour Uluwatu &amp; Pertunjukan Tari Kecak Api, di mana anda akan dimanjakan dengan pemandangan menakjubkan, budaya khas Bali, dan layanan premium tanpa repot!&nbsp;<br><br>Perjalanan Eksklusif dan Nyaman dijemput langsung dari hotel anda dengan kendaraan pribadi ber-AC, Anda akan diantar menuju destinasi ikonik Bali. Tak perlu khawatir soal tiket atau antre panjang — semuanya sudah kami siapkan!</p>',
            'rundown' => '<p>•12:00-15:00 Waktu penjemputan sesuai paket yang di pilih. Noted: pastikan klik see details sebelum melakukan reservasi<br><br>•13:00-14:30 Mengunjungi GWK Cultural Park, NOTED: Hanya untuk pilihan paket yang termasuk GWK saja!<br><br>•15:00-16:00 Mengunjungi Pantai Pandawa/Pantai Melasti/Padang Padang. NOTED: Hanya untuk pilihan paket yang termasuk ke Pantai Pandawa/Melasti atau Padang Padang saja.<br><br>•16:30-19:00 Keliling Pura Uluwatu dan menyaksikan pertunjukan Tari Kecak Api yang spektakuler disaat matahari tenggelam<br><br>•19:30-20:30 Makan malam di Pantai Jimbaran dengan menu Ikan Bakar. Noted: Hanya untuk pilihan paket yang termasuk dinner saja!<br><br>•21:00-21:30 Tiba kembali di hotel&nbsp;</p>',
            'include' => '<ul><li>Ticket</li><li>Hotel</li></ul>',
            'price_adult' => 500000,
            'total_adult_ticket' => 234,
            'price_child' => 300000,
            'total_child_ticket' => 234,
            'price_infant' => 150000,
            'total_infant_ticket' => 234,
            'minimum_total_tourist' => 3,
            'days' => 1,
            'ratings' => 5
        ]);
        TouristDestinations::factory()->create([
            'destination_category_id' => 2,
            'embed_gmap' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d64594587.18008037!2d43.36615690000005!3d-8.829143200000003!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd2500503808f13%3A0x34326abe297b8d24!2sTari%20Kecak%20%26%20Api%20Uluwatu!5e0!3m2!1sid!2sid!4v1749880125372!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>',
            'destination_img' => 'img/destinasi/masjid-1000.png',
            'destination_name' => 'Bali Uluwatu Kecak Dance Show All Inclusive',
            'city' => 'Pecatu, Kec. Kuta Sel., Kabupaten Badung, Bali, Indonesia',
            'desc' => '<h2>Pengalaman yang Menunggumu</h2><p>Nikmati Pesona Uluwatu dalam Perjalanan Eksklusif!<br><br>Siap merasakan petualangan tak terlupakan di Bali Selatan dengan kenyamanan dan kemewahan penuh? Mari bergabung dalam Private Tour Uluwatu &amp; Pertunjukan Tari Kecak Api, di mana anda akan dimanjakan dengan pemandangan menakjubkan, budaya khas Bali, dan layanan premium tanpa repot!&nbsp;<br><br>Perjalanan Eksklusif dan Nyaman dijemput langsung dari hotel anda dengan kendaraan pribadi ber-AC, Anda akan diantar menuju destinasi ikonik Bali. Tak perlu khawatir soal tiket atau antre panjang — semuanya sudah kami siapkan!</p>',
            'rundown' => '<p>•12:00-15:00 Waktu penjemputan sesuai paket yang di pilih. Noted: pastikan klik see details sebelum melakukan reservasi<br><br>•13:00-14:30 Mengunjungi GWK Cultural Park, NOTED: Hanya untuk pilihan paket yang termasuk GWK saja!<br><br>•15:00-16:00 Mengunjungi Pantai Pandawa/Pantai Melasti/Padang Padang. NOTED: Hanya untuk pilihan paket yang termasuk ke Pantai Pandawa/Melasti atau Padang Padang saja.<br><br>•16:30-19:00 Keliling Pura Uluwatu dan menyaksikan pertunjukan Tari Kecak Api yang spektakuler disaat matahari tenggelam<br><br>•19:30-20:30 Makan malam di Pantai Jimbaran dengan menu Ikan Bakar. Noted: Hanya untuk pilihan paket yang termasuk dinner saja!<br><br>•21:00-21:30 Tiba kembali di hotel&nbsp;</p>',
            'include' => '<ul><li>Ticket</li><li>Hotel</li></ul>',
            'price_adult' => 500000,
            'total_adult_ticket' => 234,
            'price_child' => 300000,
            'total_child_ticket' => 234,
            'price_infant' => 150000,
            'total_infant_ticket' => 234,
            'minimum_total_tourist' => 3,
            'days' => 1,
            'ratings' => 5
        ]);
    }
}
