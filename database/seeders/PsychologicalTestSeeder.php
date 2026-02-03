<?php

namespace Database\Seeders;

use App\Models\PsychologicalTest;
use App\Models\User;
use Illuminate\Database\Seeder;

class PsychologicalTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'aidosabdrakhman@gmail.com')->first();

        // Тест 1: Шкала тревожности
        $anxietyTest = PsychologicalTest::updateOrCreate(
            ['code' => 'ANXIETY-01'],
            [
                'name' => 'Шкала тревожности Спилбергера-Ханина',
                'description' => 'Тест для оценки уровня ситуативной и личностной тревожности',
                'instructions' => 'Прочитайте внимательно каждое из приведенных ниже предложений и выберите ответ в зависимости от того, как вы себя чувствуете в данный момент.',
                'time_limit' => 30,
                'is_active' => true,
                'created_by' => $admin->id,
            ]
        );

        $this->addAnxietyQuestions($anxietyTest);

        // Тест 2: Оценка стрессоустойчивости
        $stressTest = PsychologicalTest::updateOrCreate(
            ['code' => 'STRESS-01'],
            [
                'name' => 'Тест на стрессоустойчивость',
                'description' => 'Комплексная оценка стрессоустойчивости военнослужащего',
                'instructions' => 'Ответьте на вопросы, выбирая наиболее подходящий вариант ответа.',
                'time_limit' => 45,
                'is_active' => true,
                'created_by' => $admin->id,
            ]
        );

        $this->addStressQuestions($stressTest);

        // Тест 3: Психологическая устойчивость
        $resilienceTest = PsychologicalTest::updateOrCreate(
            ['code' => 'RESILIENCE-01'],
            [
                'name' => 'Тест психологической устойчивости',
                'description' => 'Комплексная оценка психологической устойчивости и готовности к выполнению боевых задач',
                'instructions' => 'Внимательно прочитайте каждый вопрос и выберите ответ, который лучше всего описывает ваше состояние за последний месяц.',
                'time_limit' => 60,
                'is_active' => true,
                'created_by' => $admin->id,
            ]
        );

        $this->addResilienceQuestions($resilienceTest);
    }

    private function addAnxietyQuestions(PsychologicalTest $test): void
    {
        $questions = [
            [
                'text' => 'Я чувствую себя спокойно',
                'category' => 'anxiety',
                'is_reverse' => true,
                'options' => [
                    ['text' => 'Совершенно неверно', 'score' => 4],
                    ['text' => 'Скорее неверно', 'score' => 3],
                    ['text' => 'Скорее верно', 'score' => 2],
                    ['text' => 'Совершенно верно', 'score' => 1],
                ],
            ],
            [
                'text' => 'Мне ничто не угрожает',
                'category' => 'anxiety',
                'is_reverse' => true,
                'options' => [
                    ['text' => 'Совершенно неверно', 'score' => 4],
                    ['text' => 'Скорее неверно', 'score' => 3],
                    ['text' => 'Скорее верно', 'score' => 2],
                    ['text' => 'Совершенно верно', 'score' => 1],
                ],
            ],
            [
                'text' => 'Я нахожусь в напряжении',
                'category' => 'anxiety',
                'is_reverse' => false,
                'options' => [
                    ['text' => 'Совершенно неверно', 'score' => 1],
                    ['text' => 'Скорее неверно', 'score' => 2],
                    ['text' => 'Скорее верно', 'score' => 3],
                    ['text' => 'Совершенно верно', 'score' => 4],
                ],
            ],
            [
                'text' => 'Я испытываю сожаление',
                'category' => 'anxiety',
                'is_reverse' => false,
                'options' => [
                    ['text' => 'Совершенно неверно', 'score' => 1],
                    ['text' => 'Скорее неверно', 'score' => 2],
                    ['text' => 'Скорее верно', 'score' => 3],
                    ['text' => 'Совершенно верно', 'score' => 4],
                ],
            ],
            [
                'text' => 'Я чувствую себя свободно',
                'category' => 'anxiety',
                'is_reverse' => true,
                'options' => [
                    ['text' => 'Совершенно неверно', 'score' => 4],
                    ['text' => 'Скорее неверно', 'score' => 3],
                    ['text' => 'Скорее верно', 'score' => 2],
                    ['text' => 'Совершенно верно', 'score' => 1],
                ],
            ],
        ];

        $this->createQuestions($test, $questions);
    }

    private function addStressQuestions(PsychologicalTest $test): void
    {
        $questions = [
            [
                'text' => 'Как часто вы чувствуете, что не можете контролировать важные вещи в вашей жизни?',
                'category' => 'stress',
                'is_reverse' => false,
                'options' => [
                    ['text' => 'Никогда', 'score' => 0],
                    ['text' => 'Редко', 'score' => 1],
                    ['text' => 'Иногда', 'score' => 2],
                    ['text' => 'Часто', 'score' => 3],
                    ['text' => 'Очень часто', 'score' => 4],
                ],
            ],
            [
                'text' => 'Как часто вы чувствуете уверенность в своей способности справиться с личными проблемами?',
                'category' => 'stress',
                'is_reverse' => true,
                'options' => [
                    ['text' => 'Никогда', 'score' => 4],
                    ['text' => 'Редко', 'score' => 3],
                    ['text' => 'Иногда', 'score' => 2],
                    ['text' => 'Часто', 'score' => 1],
                    ['text' => 'Очень часто', 'score' => 0],
                ],
            ],
            [
                'text' => 'Как часто вы чувствуете, что все идет так, как вы хотите?',
                'category' => 'stress',
                'is_reverse' => true,
                'options' => [
                    ['text' => 'Никогда', 'score' => 4],
                    ['text' => 'Редко', 'score' => 3],
                    ['text' => 'Иногда', 'score' => 2],
                    ['text' => 'Часто', 'score' => 1],
                    ['text' => 'Очень часто', 'score' => 0],
                ],
            ],
            [
                'text' => 'Как часто вы чувствуете, что трудности накапливаются настолько, что вы не можете их преодолеть?',
                'category' => 'stress',
                'is_reverse' => false,
                'options' => [
                    ['text' => 'Никогда', 'score' => 0],
                    ['text' => 'Редко', 'score' => 1],
                    ['text' => 'Иногда', 'score' => 2],
                    ['text' => 'Часто', 'score' => 3],
                    ['text' => 'Очень часто', 'score' => 4],
                ],
            ],
            [
                'text' => 'Как вы справляетесь с конфликтными ситуациями?',
                'category' => 'stress',
                'is_reverse' => true,
                'options' => [
                    ['text' => 'Очень плохо', 'score' => 4],
                    ['text' => 'Плохо', 'score' => 3],
                    ['text' => 'Удовлетворительно', 'score' => 2],
                    ['text' => 'Хорошо', 'score' => 1],
                    ['text' => 'Отлично', 'score' => 0],
                ],
            ],
        ];

        $this->createQuestions($test, $questions);
    }

    private function addResilienceQuestions(PsychologicalTest $test): void
    {
        $questions = [
            [
                'text' => 'Я способен адаптироваться к изменениям',
                'category' => 'resilience',
                'is_reverse' => true,
                'options' => [
                    ['text' => 'Совершенно не согласен', 'score' => 0],
                    ['text' => 'Не согласен', 'score' => 1],
                    ['text' => 'Нейтрально', 'score' => 2],
                    ['text' => 'Согласен', 'score' => 3],
                    ['text' => 'Полностью согласен', 'score' => 4],
                ],
            ],
            [
                'text' => 'Я могу справиться с любой проблемой',
                'category' => 'resilience',
                'is_reverse' => true,
                'options' => [
                    ['text' => 'Совершенно не согласен', 'score' => 0],
                    ['text' => 'Не согласен', 'score' => 1],
                    ['text' => 'Нейтрально', 'score' => 2],
                    ['text' => 'Согласен', 'score' => 3],
                    ['text' => 'Полностью согласен', 'score' => 4],
                ],
            ],
            [
                'text' => 'Я вижу юмор в сложных ситуациях',
                'category' => 'resilience',
                'is_reverse' => true,
                'options' => [
                    ['text' => 'Совершенно не согласен', 'score' => 0],
                    ['text' => 'Не согласен', 'score' => 1],
                    ['text' => 'Нейтрально', 'score' => 2],
                    ['text' => 'Согласен', 'score' => 3],
                    ['text' => 'Полностью согласен', 'score' => 4],
                ],
            ],
            [
                'text' => 'Стресс делает меня сильнее',
                'category' => 'resilience',
                'is_reverse' => true,
                'options' => [
                    ['text' => 'Совершенно не согласен', 'score' => 0],
                    ['text' => 'Не согласен', 'score' => 1],
                    ['text' => 'Нейтрально', 'score' => 2],
                    ['text' => 'Согласен', 'score' => 3],
                    ['text' => 'Полностью согласен', 'score' => 4],
                ],
            ],
            [
                'text' => 'Я быстро восстанавливаюсь после болезней или трудностей',
                'category' => 'resilience',
                'is_reverse' => true,
                'options' => [
                    ['text' => 'Совершенно не согласен', 'score' => 0],
                    ['text' => 'Не согласен', 'score' => 1],
                    ['text' => 'Нейтрально', 'score' => 2],
                    ['text' => 'Согласен', 'score' => 3],
                    ['text' => 'Полностью согласен', 'score' => 4],
                ],
            ],
            [
                'text' => 'Опишите свои чувства относительно текущей службы',
                'category' => 'motivation',
                'is_reverse' => false,
                'type' => 'text',
                'options' => [],
            ],
        ];

        $this->createQuestions($test, $questions);
    }

    private function createQuestions(PsychologicalTest $test, array $questions): void
    {
        foreach ($questions as $index => $questionData) {
            $question = $test->questions()->updateOrCreate(
                ['question_text' => $questionData['text']],
                [
                    'question_type' => $questionData['type'] ?? 'single_choice',
                    'category' => $questionData['category'],
                    'is_reverse_scored' => $questionData['is_reverse'],
                    'order' => $index + 1,
                    'weight' => 1,
                    'is_active' => true,
                ]
            );

            // Добавляем варианты ответов
            if (!empty($questionData['options'])) {
                $question->answerOptions()->delete();
                foreach ($questionData['options'] as $optIndex => $option) {
                    $question->answerOptions()->create([
                        'option_text' => $option['text'],
                        'score' => $option['score'],
                        'order' => $optIndex + 1,
                    ]);
                }
            }
        }
    }
}
