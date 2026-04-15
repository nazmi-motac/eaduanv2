<?php

namespace Database\Factories;

use App\Enums\ComplaintPriority;
use App\Enums\ComplaintStatus;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Complaint>
 */
class ComplaintFactory extends Factory
{
    private static array $titles = [
        'Jalan berlubang besar di hadapan sekolah',
        'Longkang tersumbat menyebabkan banjir kilat',
        'Lampu jalan tidak berfungsi sejak seminggu lalu',
        'Sampah tidak dikutip lebih dari tiga hari',
        'Pokok tumbang menghalang laluan awam',
        'Tandas awam dalam keadaan kotor dan tidak terurus',
        'Jambatan rosak berbahaya untuk dilalui',
        'Bau busuk dari tong sampah berdekatan taman perumahan',
        'Paip bocor menyebabkan air bertakung di jalan',
        'Signboard jalan telah jatuh dan tidak diperbaiki',
        'Haiwan liar berkeliaran di kawasan perumahan',
        'Laluan pejalan kaki rosak dan berbahaya',
        'Taman permainan kanak-kanak dalam keadaan bahaya',
        'Bising daripada tapak pembinaan pada waktu malam',
        'Pencemaran air sungai berdekatan kawasan industri',
        'Lampu isyarat tidak berfungsi di persimpangan utama',
        'Longkang terbuka tanpa penutup di tepi jalan',
        'Kebocoran paip air bersih di tepi jalan raya',
        'Tempat letak kereta awam dalam keadaan teruk',
        'Tong sampah awam penuh dan tidak diganti',
        'Asap tebal dari kilang berdekatan kawasan kediaman',
        'Jalan berlubang menyebabkan kemalangan motosikal',
        'Kerusi dan meja di taman awam sudah rosak',
        'Air minuman tidak mengalir sejak dua hari lalu',
        'Kawasan gelap akibat lampu jalan padam',
        'Pembuangan sampah haram di tepi jalan',
        'Pokok terlalu rapat menghalang pandangan pemandu',
        'Bau klorin berlebihan dalam air paip',
        'Wakaf taman rosak akibat vandalisme',
        'Banjir kilat berlaku setiap kali hujan lebat',
    ];

    private static array $locations = [
        'Jalan Tuanku Abdul Halim, Alor Setar',
        'Taman Melati, Kuala Lumpur',
        'Jalan Ipoh, Batu Caves, Selangor',
        'Taman Sri Muda, Shah Alam',
        'Persiaran Gurney, Georgetown, Pulau Pinang',
        'Jalan Bukit Bintang, Kuala Lumpur',
        'Taman Universiti, Skudai, Johor Bahru',
        'Jalan Raja Chulan, Kuala Lumpur',
        'Lebuh Cator, Georgetown, Pulau Pinang',
        'Taman Daya, Johor Bahru',
        'Jalan Pahang, Kuala Lumpur',
        'Bandar Baru Bangi, Selangor',
        'Jalan Sultan Ismail, Kuala Lumpur',
        'Taman Perling, Johor Bahru',
        'Simpang Ampat, Pulau Pinang',
        'Jalan Masjid India, Kuala Lumpur',
        'Taman Gombak Utama, Selangor',
        'Batu Pahat, Johor',
        'Jalan Kebun, Shah Alam, Selangor',
        'Kota Damansara, Petaling Jaya',
    ];

    private static array $descriptions = [
        'Masalah ini telah dilaporkan beberapa kali namun belum diselesaikan. Keadaan semakin teruk dan membahayakan penduduk setempat.',
        'Isu ini menjejaskan keselamatan orang ramai terutama kanak-kanak dan warga emas yang tinggal berhampiran.',
        'Penduduk kawasan ini amat terganggu dengan masalah berkenaan. Mohon pihak berkuasa segera mengambil tindakan.',
        'Keadaan ini telah berlangsung lebih dari seminggu tanpa sebarang tindakan daripada pihak berkuasa tempatan.',
        'Masalah ini menyebabkan ketidakselesaan kepada penghuni dan pengunjung kawasan tersebut setiap hari.',
        'Situasi ini amat membimbangkan kerana boleh mengakibatkan kemalangan dan kecederaan kepada orang awam.',
        'Beberapa aduan telah dibuat sebelum ini tetapi tiada tindakan susulan yang diambil oleh pihak berkenaan.',
        'Keadaan infrastruktur yang uzur ini perlu segera diperbaiki demi keselamatan dan keselesaan semua pihak.',
        'Masalah ini bukan sahaja menjejaskan estetika kawasan, malah turut mengganggu ketenteraman awam.',
        'Mohon pihak terbabit memberikan kerjasama untuk menyelesaikan isu ini secepat mungkin demi kepentingan bersama.',
    ];

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'assigned_officer_id' => null,
            'title' => fake()->randomElement(self::$titles),
            'description' => fake()->randomElement(self::$descriptions),
            'location' => fake()->randomElement(self::$locations),
            'latitude' => null,
            'longitude' => null,
            'status' => ComplaintStatus::Pending,
            'priority' => fake()->randomElement(ComplaintPriority::cases()),
            'resolved_at' => null,
        ];
    }

    public function resolved(): static
    {
        return $this->state([
            'status' => ComplaintStatus::Resolved,
            'resolved_at' => fake()->dateTimeBetween('-30 days', 'now'),
        ]);
    }

    public function inProgress(): static
    {
        return $this->state(['status' => ComplaintStatus::InProgress]);
    }
}
