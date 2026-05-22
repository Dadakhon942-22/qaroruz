<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Criteria;
use App\Models\Alternative;
use App\Models\AlternativeScore;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // === Foydalanuvchilar ===
        $admin = User::firstOrCreate(['email' => 'admin@qaror.uz'], [
            'name'     => 'Administrator',
            'password' => Hash::make('password'),
            'role'     => 'admin',
            'locale'   => 'uz',
            'is_active'=> true,
        ]);
        $expert = User::firstOrCreate(['email' => 'expert@qaror.uz'], [
            'name'     => 'Ekspert Rahimov',
            'password' => Hash::make('password'),
            'role'     => 'expert',
            'locale'   => 'uz',
            'is_active'=> true,
        ]);
        User::firstOrCreate(['email' => 'viewer@qaror.uz'], [
            'name'     => 'Oddiy Foydalanuvchi',
            'password' => Hash::make('password'),
            'role'     => 'viewer',
            'locale'   => 'uz',
            'is_active'=> true,
        ]);

        // === Mezonlar ===
        $criteriaData = [
            ['name_uz' => 'Samaradorlik',       'name_ru' => 'Эффективность',   'name_en' => 'Effectiveness',  'category' => 'effectiveness',  'type' => 'benefit', 'weight' => 0.25],
            ['name_uz' => 'Shaffoflik',          'name_ru' => 'Прозрачность',    'name_en' => 'Transparency',   'category' => 'transparency',   'type' => 'benefit', 'weight' => 0.20],
            ['name_uz' => 'Fuqaro ishtiroki',    'name_ru' => 'Участие граждан', 'name_en' => 'Participation',  'category' => 'participation',  'type' => 'benefit', 'weight' => 0.18],
            ['name_uz' => 'Javobgarlik',         'name_ru' => 'Подотчётность',   'name_en' => 'Accountability', 'category' => 'accountability', 'type' => 'benefit', 'weight' => 0.22],
            ['name_uz' => 'Boshqaruv sifati',   'name_ru' => 'Качество управл.','name_en' => 'Gov. Quality',   'category' => 'efficiency',     'type' => 'benefit', 'weight' => 0.15],
        ];
        $criteria = [];
        foreach ($criteriaData as $d) {
            $criteria[] = Criteria::firstOrCreate(
                ['name_uz' => $d['name_uz']],
                array_merge($d, ['is_active' => true, 'created_by' => $admin->id])
            );
        }

        // === Muqobillar ===
        $altsData = [
            // Mahalliy
            ['title_uz' => 'Toshkent shahri tajribasi',   'title_ru' => 'Опыт г. Ташкент',    'title_en' => 'Tashkent City Case',   'type' => 'local',   'region' => 'Toshkent',   'year' => 2022, 'scores' => [8.5, 7.2, 6.8, 7.5, 7.9]],
            ['title_uz' => 'Samarqand viloyati tajribasi','title_ru' => 'Опыт Самарканда',     'title_en' => 'Samarkand Region Case','type' => 'local',   'region' => 'Samarqand',  'year' => 2023, 'scores' => [7.8, 6.5, 7.2, 7.0, 7.3]],
            ['title_uz' => 'Namangan viloyati tajribasi', 'title_ru' => 'Опыт Намангана',      'title_en' => 'Namangan Region Case', 'type' => 'local',   'region' => 'Namangan',   'year' => 2022, 'scores' => [7.0, 6.8, 7.5, 6.8, 7.1]],
            // Xorijiy
            ['title_uz' => 'Singapur tajribasi',          'title_ru' => 'Опыт Сингапура',      'title_en' => 'Singapore Case',       'type' => 'foreign', 'country' => 'Singapur',  'year' => 2021, 'scores' => [9.5, 9.2, 8.5, 9.0, 9.3]],
            ['title_uz' => 'Estoniya tajribasi',          'title_ru' => 'Опыт Эстонии',        'title_en' => 'Estonia Case',         'type' => 'foreign', 'country' => 'Estoniya',  'year' => 2022, 'scores' => [9.0, 9.5, 8.8, 9.2, 9.1]],
            ['title_uz' => 'Janubiy Koreya tajribasi',    'title_ru' => 'Опыт Южной Кореи',   'title_en' => 'South Korea Case',     'type' => 'foreign', 'country' => 'J. Koreya', 'year' => 2023, 'scores' => [9.2, 8.8, 9.0, 8.9, 9.4]],
        ];

        foreach ($altsData as $ad) {
            $alt = Alternative::firstOrCreate(
                ['title_uz' => $ad['title_uz']],
                [
                    'title_ru'   => $ad['title_ru'],
                    'title_en'   => $ad['title_en'],
                    'type'       => $ad['type'],
                    'country'    => $ad['country'] ?? null,
                    'region'     => $ad['region'] ?? null,
                    'year'       => $ad['year'],
                    'is_active'  => true,
                    'created_by' => $expert->id,
                ]
            );
            foreach ($criteria as $i => $crit) {
                AlternativeScore::updateOrCreate(
                    ['alternative_id' => $alt->id, 'criteria_id' => $crit->id],
                    ['score' => $ad['scores'][$i] ?? 5.0, 'scored_by' => $expert->id]
                );
            }
        }

        $this->command->info('✅ Demo ma\'lumotlar qo\'shildi!');
        $this->command->info('   admin@qaror.uz / password');
        $this->command->info('   expert@qaror.uz / password');
        $this->command->info('   viewer@qaror.uz / password');
    }
}