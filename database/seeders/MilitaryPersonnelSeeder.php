<?php

namespace Database\Seeders;

use App\Models\MilitaryPersonnel;
use App\Models\User;
use Illuminate\Database\Seeder;

class MilitaryPersonnelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'aidosabdrakhman@gmail.com')->first();

        $firstNames = ['Сергеев', 'Козлов', 'Михайлова', 'Новиков', 'Петров', 'Иванов', 'Смирнова', 'Кузнецов', 
                       'Волков', 'Соколов', 'Лебедев', 'Орлов', 'Морозов', 'Павлов', 'Васильев', 'Федоров',
                       'Сидоров', 'Егоров', 'Матвеев', 'Фомин', 'Романов', 'Крылов', 'Королев', 'Никитин',
                       'Богданов', 'Ершов', 'Герасимов', 'Зубков', 'Игнатьев', 'Калашников', 'Лазарев', 'Макаров'];
        
        $secondNames = ['Александр', 'Дмитрий', 'Елена', 'Андрей', 'Владимир', 'Сергей', 'Ольга', 'Игорь',
                        'Анатолий', 'Виталий', 'Геннадий', 'Григорий', 'Денис', 'Евгений', 'Зинаида', 'Инна',
                        'Юрий', 'Константин', 'Леонид', 'Максим', 'Николай', 'Олег', 'Павел', 'Раиса'];
        
        $thirdNames = ['Иванович', 'Петрович', 'Сергеевич', 'Дмитриевич', 'Владимирович', 'Nikolaevich', 
                       'Nikolaevna', 'Сергеевна', 'Викторовна', 'Альбертовна', 'Евгеньевна', 'Константиновна'];
        
        $ranks = ['Рядовой', 'Ефрейтор', 'Младший сержант', 'Сержант', 'Старший сержант', 
                  'Старшина', 'Прапорщик', 'Старший прапорщик', 'Младший лейтенант', 'Лейтенант',
                  'Старший лейтенант', 'Капитан', 'Майор', 'Подполковник', 'Полковник'];
        
        $units = ['1-й мотострелковый батальон', '2-й мотострелковый батальон', '3-й мотострелковый батальон',
                  'Стрелковая рота', 'Пулеметная рота', 'Противотанковая рота', 'Медицинская рота',
                  'Рота связи', 'Штаб батальона', 'Штаб бригады', 'Взвод разведки', 'Инженерный взвод',
                  'Танковая рота', 'Артиллерийское отделение', 'Логистический отдел'];
        
        $personnel = [];
        for ($i = 1; $i <= 100; $i++) {
            $gender = rand(0, 100) > 20 ? 'male' : 'female';
            $firstName = $firstNames[array_rand($firstNames)];
            $secondName = $secondNames[array_rand($secondNames)];
            $thirdName = $thirdNames[array_rand($thirdNames)];
            
            $personnel[] = [
                'service_number' => chr(1040 + $i % 26) . '-' . str_pad($i, 6, '0', STR_PAD_LEFT),
                'full_name' => $firstName . ' ' . $secondName . ' ' . $thirdName,
                'rank' => $ranks[array_rand($ranks)],
                'unit' => $units[array_rand($units)],
                'birth_date' => date('Y-m-d', strtotime('-' . rand(25, 55) . ' years -' . rand(0, 364) . ' days')),
                'service_start_date' => date('Y-m-d', strtotime('-' . rand(2, 23) . ' years -' . rand(0, 364) . ' days')),
                'gender' => $gender,
                'phone' => '+7 (' . rand(900, 999) . ') ' . str_pad(rand(100, 999), 3, '0', STR_PAD_LEFT) . '-' . str_pad(rand(10, 99), 2, '0', STR_PAD_LEFT) . '-' . str_pad(rand(10, 99), 2, '0', STR_PAD_LEFT),
                'email' => strtolower($firstName . '.' . $secondName . '@army.mil'),
                'is_active' => rand(0, 100) > 10,
            ];
        }

        foreach ($personnel as $data) {
            MilitaryPersonnel::updateOrCreate(
                ['service_number' => $data['service_number']],
                array_merge($data, ['created_by' => $admin->id])
            );
        }
    }
}
