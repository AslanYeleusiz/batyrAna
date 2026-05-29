<?php

namespace Database\Seeders\Voluntour;

use App\Models\TourDestination;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = DB::table('users')->where('email', 'admin@voluntour.test')->value('id');
        $motherId = DB::table('users')->where('email', 'madina@voluntour.test')->value('id');
        $volunteerId = DB::table('users')->where('email', 'ainur@voluntour.test')->value('id');
        $partnerUserId = DB::table('users')->where('email', 'partner@voluntour.test')->value('id');

        $this->seedBatyrAna($motherId);
        $this->seedTourism($volunteerId, $partnerUserId);
        $this->seedVolunteer($adminId, $volunteerId);
        $this->seedEco($adminId, $volunteerId);
        $this->seedModerationAndNotifications($adminId, $volunteerId);
    }

    private function seedBatyrAna(?int $motherId): void
    {
        $posts = [
            [
                'title' => 'Как мы нашли спокойный режим занятий',
                'slug' => 'spokojnyj-rezhim-zanyatij',
                'category' => 'личный опыт',
                'excerpt' => 'Практичный опыт семьи, которая выстроила ритм реабилитации без перегруза.',
                'body' => 'Мы начали с коротких занятий, визуального расписания и обязательных пауз. Главное открытие: стабильность важнее количества упражнений.',
                'image' => 'https://images.unsplash.com/photo-1516627145497-ae6968895b74?auto=format&fit=crop&w=1200&q=80',
                'is_anonymous' => false,
                'comments_count' => 0,
                'reading_time_minutes' => 5,
                'views_count' => 248,
                'thanks_count' => 42,
            ],
            [
                'title' => 'Список контактов для ранней помощи в Туркестане',
                'slug' => 'kontakty-rannej-pomoshhi-turkestan',
                'category' => 'полезные контакты',
                'excerpt' => 'Собрали проверенные адреса специалистов, центров и групп поддержки.',
                'body' => 'Материал обновляется модераторами и волонтерами. Перед визитом уточняйте график приема и формат консультации.',
                'image' => 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?auto=format&fit=crop&w=1200&q=80',
                'is_anonymous' => false,
                'comments_count' => 0,
                'reading_time_minutes' => 4,
                'views_count' => 391,
                'thanks_count' => 57,
            ],
            [
                'title' => 'Вопросы, которые стоит задать специалисту',
                'slug' => 'voprosy-specialistu',
                'category' => 'психологическая поддержка',
                'excerpt' => 'Короткий чек-лист для консультации, чтобы мама не оставалась один на один с тревогой.',
                'body' => 'Записывайте наблюдения заранее: сон, питание, реакции, новые навыки. Это помогает специалисту быстрее увидеть картину.',
                'image' => 'https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?auto=format&fit=crop&w=1200&q=80',
                'is_anonymous' => true,
                'comments_count' => 0,
                'reading_time_minutes' => 6,
                'views_count' => 176,
                'thanks_count' => 33,
            ],
            [
                'title' => 'Как подготовиться к первой реабилитации',
                'slug' => 'pervaya-reabilitaciya-podgotovka',
                'category' => 'реабилитация',
                'excerpt' => 'Небольшой план для мамы: документы, ожидания, вопросы и спокойная адаптация ребенка.',
                'body' => 'Перед первой реабилитацией мы собрали выписки, список лекарств, любимую игрушку и короткое описание привычного режима. Самое полезное оказалось не пытаться пройти все процедуры сразу, а оставить ребенку время привыкнуть к месту и людям.',
                'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1200&q=80',
                'is_anonymous' => true,
                'comments_count' => 0,
                'reading_time_minutes' => 4,
                'views_count' => 132,
                'thanks_count' => 24,
            ],
            [
                'title' => 'Индивидуальный маршрут в школе: что помогло нам',
                'slug' => 'individualnyj-marshrut-v-shkole',
                'category' => 'образование',
                'excerpt' => 'История семьи о разговоре со школой, документах и мягком переходе к индивидуальному плану.',
                'body' => 'Мы начали с разговора с классным руководителем и заранее подготовили заключения специалистов. Помогло говорить не языком требований, а языком конкретных условий: короткие инструкции, место для отдыха, понятный план на день.',
                'image' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1200&q=80',
                'is_anonymous' => false,
                'comments_count' => 0,
                'reading_time_minutes' => 5,
                'views_count' => 209,
                'thanks_count' => 39,
            ],
            [
                'title' => null,
                'slug' => 'roditelskij-vopros-son-posle-zanyatij',
                'category' => null,
                'excerpt' => null,
                'body' => 'После занятий ребенок часто плачет и долго не может уснуть. У кого было похоже? Как вы понимали, что это адаптация, а не перегруз?',
                'image' => null,
                'is_anonymous' => true,
                'comments_count' => 0,
                'reading_time_minutes' => 1,
                'views_count' => 84,
                'thanks_count' => 11,
            ],
        ];

        foreach ($posts as $post) {
            DB::table('batyr_ana_posts')->updateOrInsert(
                ['slug' => $post['slug']],
                array_merge($post, ['user_id' => $motherId, 'status' => 'approved', 'updated_at' => now(), 'created_at' => now()])
            );
        }

        $postIds = DB::table('batyr_ana_posts')->whereIn('slug', array_column($posts, 'slug'))->pluck('id', 'slug');
        $comments = [
            [
                'slug' => 'spokojnyj-rezhim-zanyatij',
                'display_name' => 'Айгерим',
                'body' => 'Спасибо за честный опыт. Мы тоже начали с короткого расписания, и ребенку стало легче переходить между занятиями.',
                'is_anonymous' => false,
                'helpful_count' => 6,
                'created_at' => now()->subDays(3),
            ],
            [
                'slug' => 'spokojnyj-rezhim-zanyatij',
                'display_name' => null,
                'body' => 'Очень откликнулось про паузы. Иногда кажется, что если не делать все сразу, значит я плохая мама. Ваш текст помогает выдохнуть.',
                'is_anonymous' => true,
                'helpful_count' => 12,
                'created_at' => now()->subDays(2)->subHours(4),
            ],
            [
                'slug' => 'spokojnyj-rezhim-zanyatij',
                'display_name' => 'Сообщество Batyr Ana',
                'body' => 'Вы уже делаете важную работу. Если понадобится помощь с расписанием, напишите в анонимный чат, мы подскажем мягкий шаблон.',
                'is_anonymous' => false,
                'helpful_count' => 9,
                'created_at' => now()->subDay(),
            ],
            [
                'slug' => 'kontakty-rannej-pomoshhi-turkestan',
                'display_name' => 'Модератор Batyr Ana',
                'body' => 'Мы проверили телефоны на этой неделе. Если заметите неактуальный контакт, оставьте комментарий, обновим список.',
                'is_anonymous' => false,
                'helpful_count' => 4,
                'created_at' => now()->subHours(18),
            ],
            [
                'slug' => 'kontakty-rannej-pomoshhi-turkestan',
                'display_name' => null,
                'body' => 'Благодарю за подборку. Было страшно звонить впервые, но теперь хотя бы понятно, с чего начать.',
                'is_anonymous' => true,
                'helpful_count' => 8,
                'created_at' => now()->subHours(9),
            ],
            [
                'slug' => 'voprosy-specialistu',
                'display_name' => null,
                'body' => 'Сохранила чек-лист перед консультацией. Особенно помог пункт про сон и реакции после занятий.',
                'is_anonymous' => true,
                'helpful_count' => 5,
                'created_at' => now()->subDays(1)->subHours(3),
            ],
            [
                'slug' => 'pervaya-reabilitaciya-podgotovka',
                'display_name' => 'Гульнара',
                'body' => 'Про любимую игрушку очень верно. У нас именно она помогла пережить первые минуты в новом кабинете.',
                'is_anonymous' => false,
                'helpful_count' => 3,
                'created_at' => now()->subHours(12),
            ],
            [
                'slug' => 'individualnyj-marshrut-v-shkole',
                'display_name' => null,
                'body' => 'Спасибо, беру формулировку про конкретные условия. Так проще начать разговор без конфликта.',
                'is_anonymous' => true,
                'helpful_count' => 7,
                'created_at' => now()->subHours(6),
            ],
            [
                'slug' => 'roditelskij-vopros-son-posle-zanyatij',
                'display_name' => 'Мама Алия',
                'body' => 'У нас было похоже первые две недели. Помогло сократить занятие на 10 минут и сделать спокойный вечер без новых задач.',
                'is_anonymous' => false,
                'helpful_count' => 4,
                'created_at' => now()->subHours(5),
            ],
            [
                'slug' => 'roditelskij-vopros-son-posle-zanyatij',
                'display_name' => null,
                'body' => 'Я бы еще записывала, после каких именно упражнений тяжелее. Так мы заметили, что перегруз шел не от всех занятий, а от сенсорного блока.',
                'is_anonymous' => true,
                'helpful_count' => 6,
                'created_at' => now()->subHours(2),
            ],
        ];

        foreach ($comments as $comment) {
            $postId = $postIds[$comment['slug']] ?? null;

            if (! $postId) {
                continue;
            }

            $createdAt = $comment['created_at'];

            DB::table('batyr_ana_comments')->updateOrInsert(
                ['batyr_ana_post_id' => $postId, 'body' => $comment['body']],
                [
                    'user_id' => $motherId,
                    'display_name' => $comment['display_name'],
                    'is_anonymous' => $comment['is_anonymous'],
                    'status' => 'approved',
                    'helpful_count' => $comment['helpful_count'],
                    'published_at' => $createdAt,
                    'updated_at' => now(),
                    'created_at' => $createdAt,
                ]
            );
        }

        foreach ($postIds as $postId) {
            DB::table('batyr_ana_posts')
                ->where('id', $postId)
                ->update([
                    'comments_count' => DB::table('batyr_ana_comments')
                        ->where('batyr_ana_post_id', $postId)
                        ->where('status', 'approved')
                        ->count(),
                    'updated_at' => now(),
                ]);
        }

        foreach ([
            ['category' => 'реабилитация', 'question' => 'Как понять, что ребенку подходит новый специалист?', 'answer' => 'Оценивайте не только методику, но и реакцию ребенка после занятий, понятность плана и открытость специалиста к вопросам.', 'expert_name' => 'Психолог А. Нурланова'],
            ['category' => 'образование', 'question' => 'Можно ли просить индивидуальный маршрут в школе?', 'answer' => 'Да, начните с заявления и заключения ПМПК. Модераторы Batyr Ana помогут подготовить список документов.', 'expert_name' => 'Координатор инклюзии'],
            ['category' => 'поддержка', 'question' => 'Куда обратиться, если я эмоционально выгорела?', 'answer' => 'Попросите о короткой передышке у близких и запишитесь на бесплатную группу поддержки. Это нормальная часть заботы о себе.', 'expert_name' => 'Семейный консультант'],
        ] as $question) {
            DB::table('anonymous_questions')->updateOrInsert(
                ['question' => $question['question']],
                array_merge($question, ['user_id' => $motherId, 'status' => 'approved', 'updated_at' => now(), 'created_at' => now()])
            );
        }

        foreach ([
            ['title' => 'Встреча с логопедом-дефектологом', 'description' => 'Практикум по домашним упражнениям и мягкой коммуникации.', 'starts_at' => now()->addDays(6)->setTime(11, 0), 'location' => 'Центр поддержки Batyr Ana', 'facilitator' => 'Гульмира Садыкова', 'capacity' => 24],
            ['title' => 'Группа восстановления ресурса для мам', 'description' => 'Теплая встреча с психологом и безопасным кругом вопросов.', 'starts_at' => now()->addDays(12)->setTime(17, 0), 'location' => 'Онлайн + Туркестан', 'facilitator' => 'Айдана Нурланова', 'capacity' => 18],
        ] as $training) {
            DB::table('trainings')->updateOrInsert(
                ['title' => $training['title']],
                array_merge($training, ['status' => 'published', 'updated_at' => now(), 'created_at' => now()])
            );
        }
    }

    private function seedTourism(?int $volunteerId, ?int $partnerUserId): void
    {
        $destinations = [
            ['title' => 'Мавзолей Ходжи Ахмеда Ясави', 'slug' => 'yasawi-mausoleum', 'category' => 'исторические места', 'excerpt' => 'Главный духовный символ Туркестана и объект всемирного наследия.', 'description' => 'Маршрут подходит для первого знакомства с городом: история, архитектура, музейная зона и спокойные прогулочные пространства.', 'history' => 'Мавзолей построен в конце XIV века по приказу Амира Тимура.', 'image' => 'https://images.unsplash.com/photo-1609328064477-9d0e2502435b?auto=format&fit=crop&w=1200&q=80', 'address' => 'Туркестан, музей-заповедник Азрет-Султан', 'latitude' => 43.2973, 'longitude' => 68.2718, 'visit_time' => '2-3 часа', 'price' => 'от 500 KZT', 'is_accessible' => true, 'rating' => 4.9, 'nearby_services' => ['гид', 'кафе', 'парковка']],
            ['title' => 'Отырарское городище', 'slug' => 'otyrar-ancient-city', 'category' => 'культурные объекты', 'excerpt' => 'Археологический маршрут по следам древнего города на Шелковом пути.', 'description' => 'Локация раскрывает торговую и научную историю региона. Лучше ехать с гидом и водой.', 'history' => 'Отырар был крупным центром культуры, торговли и науки.', 'image' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=80', 'address' => 'Отырарский район, Туркестанская область', 'latitude' => 42.8513, 'longitude' => 68.3027, 'visit_time' => '4-5 часов', 'price' => 'индивидуально', 'is_accessible' => false, 'rating' => 4.7, 'nearby_services' => ['такси', 'гид']],
            ['title' => 'Сауран', 'slug' => 'sauran-fortress', 'category' => 'малоизвестные места', 'excerpt' => 'Атмосферная крепость среди степи для вдумчивого исторического тура.', 'description' => 'Сауран особенно красив на закате. Маршрут можно объединить с эко-пикником без мусора.', 'history' => 'Средневековый город-крепость известен оборонительными стенами и системой водоснабжения.', 'image' => 'https://images.unsplash.com/photo-1500534314209-a25ddb2bd429?auto=format&fit=crop&w=1200&q=80', 'address' => '45 км от Туркестана', 'latitude' => 43.5168, 'longitude' => 67.7667, 'visit_time' => '3 часа', 'price' => 'бесплатно', 'is_accessible' => false, 'rating' => 4.8, 'nearby_services' => ['трансфер', 'волонтер-гид']],
        ];

        foreach ($destinations as $destination) {
            DB::table('tour_destinations')->updateOrInsert(
                ['slug' => $destination['slug']],
                array_merge($destination, ['nearby_services' => json_encode($destination['nearby_services'], JSON_UNESCAPED_UNICODE), 'status' => 'approved', 'updated_at' => now(), 'created_at' => now()])
            );
        }

        $routeSlug = 'inclusive-turkestan-day';
        DB::table('tour_routes')->updateOrInsert(
            ['slug' => $routeSlug],
            [
                'title' => 'Инклюзивный день в Туркестане',
                'description' => 'Мягкий городской маршрут с короткими переходами, доступными точками отдыха и волонтером-гидом.',
                'duration' => '1 день',
                'distance' => '8 км',
                'estimated_cost' => 'от 12 000 KZT',
                'transport' => 'адаптированное такси',
                'difficulty' => 'easy',
                'is_inclusive' => true,
                'recommendations' => json_encode(['бронь транспорта заранее', 'вода', 'головной убор'], JSON_UNESCAPED_UNICODE),
                'status' => 'published',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        $routeId = DB::table('tour_routes')->where('slug', $routeSlug)->value('id');
        foreach (TourDestination::whereIn('slug', ['yasawi-mausoleum', 'sauran-fortress'])->get() as $index => $destination) {
            DB::table('tour_route_points')->updateOrInsert(
                ['tour_route_id' => $routeId, 'tour_destination_id' => $destination->id],
                ['title' => $destination->title, 'description' => $destination->excerpt, 'sort_order' => $index + 1, 'updated_at' => now(), 'created_at' => now()]
            );
        }

        DB::table('partners')->updateOrInsert(
            ['name' => 'Turkestan Travel Care'],
            ['user_id' => $partnerUserId, 'type' => 'guide', 'description' => 'Гиды и трансфер для социальных и инклюзивных маршрутов.', 'phone' => '+7 700 000 00 01', 'address' => 'Туркестан', 'status' => 'active', 'updated_at' => now(), 'created_at' => now()]
        );
    }

    private function seedVolunteer(?int $adminId, ?int $volunteerId): void
    {
        $events = [
            ['title' => 'Помощь туристам на маршруте Ясави', 'slug' => 'yasawi-tourist-help', 'direction' => 'помощь туристам', 'excerpt' => 'Волонтеры встречают гостей, помогают с навигацией и доступным маршрутом.', 'description' => 'Участники получают короткий инструктаж, карту маршрута и поддержку координатора на месте.', 'image' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1200&q=80', 'starts_at' => now()->addDays(4)->setTime(9, 0), 'ends_at' => now()->addDays(4)->setTime(14, 0), 'location' => 'Мавзолей Ясави', 'capacity' => 30, 'registered_count' => 18, 'hours' => 5, 'requirements' => ['пунктуальность', 'знание казахского или русского', 'удобная обувь']],
            ['title' => 'Склад помощи Batyr Ana', 'slug' => 'batyr-ana-help-storage', 'direction' => 'поддержка Batyr Ana', 'excerpt' => 'Сортировка гуманитарной помощи и подготовка наборов для семей.', 'description' => 'Нужны внимательные волонтеры для учета, упаковки и доставки наборов.', 'image' => 'https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=1200&q=80', 'starts_at' => now()->addDays(8)->setTime(14, 0), 'ends_at' => now()->addDays(8)->setTime(18, 0), 'location' => 'Центр поддержки Batyr Ana', 'capacity' => 20, 'registered_count' => 12, 'hours' => 4, 'requirements' => ['бережная коммуникация', 'готовность работать в команде']],
            ['title' => 'Волонтер-гид для Сауран экспедиции', 'slug' => 'sauran-volunteer-guide', 'direction' => 'волонтер-гид', 'excerpt' => 'Поддержка группы студентов на историческом маршруте.', 'description' => 'Волонтеры помогают с маршрутом, фотофиксацией и принципами путешествия без следа.', 'image' => 'https://images.unsplash.com/photo-1500534314209-a25ddb2bd429?auto=format&fit=crop&w=1200&q=80', 'starts_at' => now()->addDays(15)->setTime(8, 30), 'ends_at' => now()->addDays(15)->setTime(17, 0), 'location' => 'Сауран', 'capacity' => 10, 'registered_count' => 6, 'hours' => 8, 'requirements' => ['опыт экскурсий', 'ответственность', 'пауэрбанк']],
        ];

        foreach ($events as $event) {
            DB::table('volunteer_events')->updateOrInsert(
                ['slug' => $event['slug']],
                array_merge($event, ['organizer_id' => $adminId, 'requirements' => json_encode($event['requirements'], JSON_UNESCAPED_UNICODE), 'status' => 'registration_open', 'updated_at' => now(), 'created_at' => now()])
            );
        }

        $eventId = DB::table('volunteer_events')->where('slug', 'yasawi-tourist-help')->value('id');
        if ($eventId && $volunteerId) {
            DB::table('event_registrations')->updateOrInsert(
                ['volunteer_event_id' => $eventId, 'user_id' => $volunteerId],
                ['status' => 'attended', 'confirmed_at' => now()->subDays(10), 'updated_at' => now(), 'created_at' => now()]
            );
            DB::table('volunteer_hours')->updateOrInsert(
                ['volunteer_event_id' => $eventId, 'user_id' => $volunteerId],
                ['hours' => 5, 'source' => 'event', 'approved_at' => now()->subDays(9), 'updated_at' => now(), 'created_at' => now()]
            );
            DB::table('volunteer_certificates')->updateOrInsert(
                ['certificate_number' => 'VT-2026-0001'],
                ['user_id' => $volunteerId, 'volunteer_event_id' => $eventId, 'hours' => 5, 'organizer' => 'Voluntour', 'qr_payload' => 'voluntour:certificate:VT-2026-0001', 'issued_at' => now()->subDays(8), 'updated_at' => now(), 'created_at' => now()]
            );
        }
    }

    private function seedEco(?int $adminId, ?int $volunteerId): void
    {
        $locations = [
            ['title' => 'Пластик у канала Карачик', 'slug' => 'karachik-plastic', 'description' => 'После выходных остается много пластиковых бутылок и пакетов.', 'image' => 'https://images.unsplash.com/photo-1611284446314-60a58ac0deb9?auto=format&fit=crop&w=1200&q=80', 'pollution_type' => 'plastic', 'severity' => 'high', 'address' => 'Канал Карачик, Туркестан', 'latitude' => 43.3011, 'longitude' => 68.2601, 'status' => 'in_progress'],
            ['title' => 'Стихийная свалка возле парка', 'slug' => 'park-illegal-dump', 'description' => 'Нужна проверка и вывоз крупного мусора.', 'image' => 'https://images.unsplash.com/photo-1604187351574-c75ca79f5807?auto=format&fit=crop&w=1200&q=80', 'pollution_type' => 'mixed', 'severity' => 'critical', 'address' => 'Северный парк', 'latitude' => 43.3121, 'longitude' => 68.2452, 'status' => 'approved'],
            ['title' => 'Очищенная зона у веломаршрута', 'slug' => 'bike-route-cleaned', 'description' => 'Точка очищена, опубликован фотоотчет до и после.', 'image' => 'https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?auto=format&fit=crop&w=1200&q=80', 'pollution_type' => 'household', 'severity' => 'medium', 'address' => 'Веломаршрут к Саурану', 'latitude' => 43.3901, 'longitude' => 68.0212, 'status' => 'cleaned'],
        ];

        foreach ($locations as $location) {
            DB::table('eco_locations')->updateOrInsert(
                ['slug' => $location['slug']],
                array_merge($location, ['user_id' => $volunteerId, 'updated_at' => now(), 'created_at' => now()])
            );
        }

        $locationId = DB::table('eco_locations')->where('slug', 'karachik-plastic')->value('id');
        DB::table('eco_events')->updateOrInsert(
            ['slug' => 'karachik-cleanup'],
            [
                'eco_location_id' => $locationId,
                'organizer_id' => $adminId,
                'title' => 'Чистый Карачик',
                'description' => 'Уборка берега канала, сортировка пластика и публикация before/after отчета.',
                'starts_at' => now()->addDays(5)->setTime(10, 0),
                'location' => 'Канал Карачик',
                'capacity' => 50,
                'participants_count' => 24,
                'tools_needed' => json_encode(['перчатки', 'мешки', 'грабли', 'вода'], JSON_UNESCAPED_UNICODE),
                'safety_rules' => 'Работаем группами, не трогаем острые предметы без координатора, дети участвуют только с сопровождающими.',
                'before_image' => 'https://images.unsplash.com/photo-1611284446314-60a58ac0deb9?auto=format&fit=crop&w=1200&q=80',
                'after_image' => null,
                'status' => 'registration_open',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        $ecoEventId = DB::table('eco_events')->where('slug', 'karachik-cleanup')->value('id');
        if ($ecoEventId && $volunteerId) {
            DB::table('eco_event_participants')->updateOrInsert(
                ['eco_event_id' => $ecoEventId, 'user_id' => $volunteerId],
                ['status' => 'registered', 'updated_at' => now(), 'created_at' => now()]
            );
            DB::table('eco_reports')->updateOrInsert(
                ['eco_event_id' => $ecoEventId],
                ['summary' => 'Пилотная команда собрала первую партию пластика и подготовила точку для большой уборки.', 'waste_collected_kg' => 180, 'participants_count' => 18, 'before_photos' => json_encode(['https://images.unsplash.com/photo-1611284446314-60a58ac0deb9?auto=format&fit=crop&w=1200&q=80']), 'after_photos' => json_encode(['https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?auto=format&fit=crop&w=1200&q=80']), 'status' => 'approved', 'updated_at' => now(), 'created_at' => now()]
            );
        }
    }

    private function seedModerationAndNotifications(?int $adminId, ?int $volunteerId): void
    {
        DB::table('moderation_logs')->updateOrInsert(
            ['action' => 'approved', 'comment' => 'Демо-контент проверен для MVP'],
            ['moderator_id' => $adminId, 'moderatable_type' => null, 'moderatable_id' => null, 'updated_at' => now(), 'created_at' => now()]
        );

        if ($volunteerId && DB::getSchemaBuilder()->hasTable('notifications')) {
            DB::table('notifications')->updateOrInsert(
                ['id' => '00000000-0000-0000-0000-000000000001'],
                [
                    'type' => 'voluntour.certificate.ready',
                    'notifiable_type' => 'App\\Models\\User',
                    'notifiable_id' => $volunteerId,
                    'data' => json_encode(['title' => 'Сертификат готов', 'message' => 'Ваш сертификат VT-2026-0001 доступен в профиле.'], JSON_UNESCAPED_UNICODE),
                    'read_at' => null,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
