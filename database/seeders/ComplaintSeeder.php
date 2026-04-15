<?php

namespace Database\Seeders;

use App\Enums\ComplaintStatus;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Database\Seeder;

class ComplaintSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect([
            ['name' => 'Jalan & Infrastruktur', 'slug' => 'jalan-infrastruktur', 'description' => 'Jalan berlubang, kerosakan jalan raya, jambatan, dan isu infrastruktur awam.', 'icon' => 'wrench-screwdriver'],
            ['name' => 'Keselamatan Awam', 'slug' => 'keselamatan-awam', 'description' => 'Lampu jalan, keadaan berbahaya, dan kebimbangan keselamatan orang ramai.', 'icon' => 'shield-exclamation'],
            ['name' => 'Pengurusan Sampah', 'slug' => 'pengurusan-sampah', 'description' => 'Pengutipan sampah, pembuangan haram, dan kebersihan kawasan awam.', 'icon' => 'trash'],
            ['name' => 'Air & Perparitan', 'slug' => 'air-perparitan', 'description' => 'Banjir kilat, longkang tersumbat, dan masalah bekalan air.', 'icon' => 'beaker'],
            ['name' => 'Kemudahan Awam', 'slug' => 'kemudahan-awam', 'description' => 'Taman, tandas awam, bangku, dan kemudahan rekreasi awam.', 'icon' => 'building-office'],
            ['name' => 'Bunyi & Pencemaran', 'slug' => 'bunyi-pencemaran', 'description' => 'Aduan bunyi bising, pencemaran udara, dan isu alam sekitar.', 'icon' => 'speaker-wave'],
        ])->map(fn ($data) => Category::firstOrCreate(['slug' => $data['slug']], $data));

        $users = User::all();

        if ($users->isEmpty()) {
            $users = User::factory(20)->create();
        }

        Complaint::factory(30)
            ->recycle($categories)
            ->recycle($users)
            ->create();

        Complaint::factory(10)
            ->resolved()
            ->recycle($categories)
            ->recycle($users)
            ->create();

        Complaint::factory(8)
            ->inProgress()
            ->recycle($categories)
            ->recycle($users)
            ->create();

        Complaint::factory(5)
            ->state(['status' => ComplaintStatus::Rejected])
            ->recycle($categories)
            ->recycle($users)
            ->create();

        Complaint::factory(3)
            ->state(['status' => ComplaintStatus::Closed])
            ->recycle($categories)
            ->recycle($users)
            ->create();
    }
}
