<?php

namespace Database\Seeders;

use App\Models\CaseStudy;
use App\Models\Club;
use App\Models\News;
use App\Models\Service;
use App\Models\Trainer;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@territory-strength.ru'],
            [
                'name' => 'Администратор',
                'password' => Hash::make('password'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'client@example.com'],
            [
                'name' => 'Клиент Демо',
                'password' => Hash::make('password'),
                'is_admin' => false,
                'email_verified_at' => now(),
            ]
        );

        $clubs = [
            [
                'name' => 'Территория Силы — Владивосток',
                'slug' => 'vladivostok',
                'city' => 'Владивосток',
                'address' => 'ул. Светланская, 115',
                'phone' => '+7 (423) 200-45-67',
                'email' => 'vladivostok@territory-strength.ru',
                'description' => 'Флагманский клуб сети на Дальнем Востоке: силовой зал 800 м², зона кроссфита Rogue, студия групповых программ, SPA и зона восстановления. Парковка для 80 автомобилей, раздевалки с душевыми премиум-класса.',
                'working_hours' => 'Пн–Вс: 06:00–23:00',
                'area_sqm' => 1200,
                'latitude' => 43.115542,
                'longitude' => 131.885494,
                'image' => '/images/club-vladivostok.jpg',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Территория Силы — Хабаровск',
                'slug' => 'khabarovsk',
                'city' => 'Хабаровск',
                'address' => 'ул. Муравьёва-Амурского, 28',
                'phone' => '+7 (4212) 300-12-34',
                'email' => 'khabarovsk@territory-strength.ru',
                'description' => 'Современный комплекс 950 м²: функциональный тренинг, силовые рамы, кардио-зона Technogym, детская секция по выходным. Удобное расположение в центре города.',
                'working_hours' => 'Пн–Вс: 07:00–22:00',
                'area_sqm' => 950,
                'latitude' => 48.480223,
                'longitude' => 135.071917,
                'image' => '/images/club-khabarovsk.jpg',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Территория Силы — Южно-Сахалинск',
                'slug' => 'yuzhno-sakhalinsk',
                'city' => 'Южно-Сахалинск',
                'address' => 'пр. Мира, 45',
                'phone' => '+7 (4242) 400-56-78',
                'email' => 'sakhalin@territory-strength.ru',
                'description' => 'Клуб для тех, кто выбирает силу: полноценный зал свободных весов, зона HIIT, групповые классы, сауна. Камерная атмосфера и внимательный персонал.',
                'working_hours' => 'Пн–Вс: 07:00–22:00',
                'area_sqm' => 800,
                'latitude' => 46.959133,
                'longitude' => 142.738041,
                'image' => '/images/club-sakhalin.jpg',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($clubs as $data) {
            Club::updateOrCreate(['slug' => $data['slug']], $data);
        }

        $services = [
            [
                'title' => 'Абонементы',
                'slug' => 'abonementy',
                'short_description' => 'Гибкие тарифы: Старт, Сила, Безлимит',
                'description' => "Тариф «Старт» — 12 посещений в месяц, доступ в силовой и кардио-зоны.\n\n«Сила» — безлимит в один клуб + 4 гостевых визита.\n\n«Безлимит» — все клубы сети, групповые программы, сауна 2 раза в месяц.\n\nЗаморозка до 30 дней, семейная скидка 15%.",
                'price_from' => 3500,
                'image' => '/images/service-abonement.jpg',
                'sort_order' => 1,
            ],
            [
                'title' => 'Персональные тренировки',
                'slug' => 'personalnye-trenirovki',
                'short_description' => 'Индивидуальный план с сертифицированным тренером',
                'description' => "Первичная диагностика: состав тела, мобильность, цели.\n\nПлан на 4–12 недель с корректировкой нагрузки.\n\nПакеты от 8 занятий. Возможна онлайн-сопровождение питания.",
                'price_from' => 2500,
                'image' => '/images/service-personal.jpg',
                'sort_order' => 2,
            ],
            [
                'title' => 'Групповые программы',
                'slug' => 'gruppovye-programmy',
                'short_description' => 'Кроссфит, HIIT, силовые классы',
                'description' => "Расписание 40+ занятий в неделю: CrossFit WOD, Functional Strength, Core & Mobility.\n\nГруппы до 12 человек. Новичкам — вводный курс «База силы».",
                'price_from' => 500,
                'image' => '/images/service-group.jpg',
                'sort_order' => 3,
            ],
            [
                'title' => 'Детский фитнес',
                'slug' => 'detskiy-fitnes',
                'short_description' => 'Безопасные занятия для детей от 7 лет',
                'description' => "ОФП, координация, основы силовых упражнений с собственным весом.\n\nГруппы 7–10, 11–14, 15–17 лет. Тренеры с педагогическим образованием.",
                'price_from' => 2800,
                'image' => '/images/service-kids.jpg',
                'sort_order' => 4,
            ],
            [
                'title' => 'SPA и восстановление',
                'slug' => 'spa-vosstanovlenie',
                'short_description' => 'Сауна, массаж, зона восстановления',
                'description' => "Финская сауна, массаж спортивный 60/90 мин, компрессионные сапоги.\n\nАбонемент «Восстановление» — 4 процедуры в месяц со скидкой.",
                'price_from' => 800,
                'image' => '/images/service-spa.jpg',
                'sort_order' => 5,
            ],
        ];

        foreach ($services as $data) {
            Service::updateOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, ['is_active' => true])
            );
        }

        $vlad = Club::where('slug', 'vladivostok')->first();
        $khab = Club::where('slug', 'khabarovsk')->first();

        Trainer::updateOrCreate(
            ['slug' => 'aleksey-morozov'],
            [
                'club_id' => $vlad->id,
                'name' => 'Алексей Морозов',
                'specialization' => 'Силовой тренинг / пауэрлифтинг',
                'bio' => 'Мастер спорта, 12 лет опыта. Подготовка к соревнованиям и реабилитация после травм. Сертификаты NASM, FPA.',
                'experience_years' => 12,
                'photo' => '/images/trainer-male.jpg',
                'is_active' => true,
            ]
        );
        Trainer::updateOrCreate(
            ['slug' => 'mariya-kovaleva'],
            [
                'club_id' => $vlad->id,
                'name' => 'Мария Ковалева',
                'specialization' => 'Кроссфит / HIIT',
                'bio' => 'CrossFit Level 2, специализация на жиросжигании и выносливости. Ведёт группы «Burn» и «Engine».',
                'experience_years' => 8,
                'photo' => '/images/trainer-female.jpg',
                'is_active' => true,
            ]
        );
        Trainer::updateOrCreate(
            ['slug' => 'dmitriy-sokolov'],
            [
                'club_id' => $khab->id,
                'name' => 'Дмитрий Соколов',
                'specialization' => 'Функциональный тренинг',
                'bio' => 'Работа с офисными клиентами: осанка, мобильность, сила без перегруза суставов.',
                'experience_years' => 6,
                'photo' => '/images/trainer-male.jpg',
                'is_active' => true,
            ]
        );

        CaseStudy::updateOrCreate(
            ['slug' => 'minus-18-kg'],
            [
                'title' => '−18 кг за 4 месяца',
                'excerpt' => 'История клиента Владивостока: системный подход, питание и силовые тренировки.',
                'content' => "Дмитрий, 34 года, пришёл с весом 102 кг и болями в коленях при беге.\n\nЭтап 1 — диагностика и техника базовых движений.\nЭтап 2 — дефицит калорий с сохранением белка 2 г/кг.\nЭтап 3 — прогрессия нагрузок в приседе, тяге, жиме.\n\nИтог: −18 кг за 4 месяца, бег без дискомфорта, жим лёжа +20 кг.",
                'client_name' => 'Дмитрий, 34 года',
                'result_metric' => '−18 кг',
                'image_before' => '/images/case-transformation.jpg',
                'image_after' => '/images/crossfit-zone.jpg',
                'members_only' => true,
                'is_published' => true,
                'published_at' => now()->subDays(30),
            ]
        );
        CaseStudy::updateOrCreate(
            ['slug' => 'podgotovka-k-sorevnovaniyam'],
            [
                'title' => 'Подготовка к соревнованиям',
                'excerpt' => 'Выход на региональный турнир по пауэрлифтингу за 6 месяцев.',
                'content' => "Анна, 27 лет, цель — выступление в IPF региональных соревнованиях.\n\nЦикл включал периодизацию, работу над техникой троеборья, психологическую подготовку.\n\nРезультат: 2 место в категории 63 кг, сумма троя 325 кг.",
                'client_name' => 'Анна, 27 лет',
                'result_metric' => '2 место',
                'image_before' => '/images/case-competition.jpg',
                'image_after' => '/images/gallery-1.jpg',
                'members_only' => true,
                'is_published' => true,
                'published_at' => now()->subDays(14),
            ]
        );
        CaseStudy::updateOrCreate(
            ['slug' => 'vozvrat-k-sportu'],
            [
                'title' => 'Возврат к спорту после травмы',
                'excerpt' => 'Реабилитация плеча и возврат к тренировкам за 3 месяца.',
                'content' => "Совместная работа с реабилитологом, постепенное включение жимов и тяг.\n\nКлиент вернулся к полноценным тренировкам без боли.",
                'client_name' => 'Сергей, 41 год',
                'result_metric' => '100% ROM',
                'image_before' => '/images/gallery-3.jpg',
                'image_after' => '/images/trainer-male.jpg',
                'members_only' => false,
                'is_published' => true,
                'published_at' => now()->subDays(7),
            ]
        );

        News::updateOrCreate(
            ['slug' => 'novaya-zona-krossfit'],
            [
                'title' => 'Открытие новой зоны кроссфита во Владивостоке',
                'type' => 'news',
                'excerpt' => 'Расширяем пространство для функционального тренинга — +200 м².',
                'content' => "С 1 июня во флагманском клубе открывается обновлённая зона кроссфита с оборудованием Rogue: 4 стойки, олимпийские грифы, гантели до 50 кг.\n\nДля клиентов тарифа «Сила» и выше — бесплатный вводный класс с тренером.",
                'image' => '/images/crossfit-zone.jpg',
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ]
        );
        News::updateOrCreate(
            ['slug' => 'akciya-pervyj-mesyac'],
            [
                'title' => 'Акция: первый месяц −30%',
                'type' => 'promo',
                'excerpt' => 'Специальное предложение для новых клиентов до конца месяца.',
                'content' => "Оформите абонемент «Старт» и получите скидку 30% на первый месяц во всех клубах сети.\n\nАкция не суммируется с другими предложениями. Подробности у администратора.",
                'image' => '/images/news-promo.jpg',
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ]
        );
        News::updateOrCreate(
            ['slug' => 'master-klass-pauerlifting'],
            [
                'title' => 'Мастер-класс по пауэрлифтингу',
                'type' => 'news',
                'excerpt' => 'Бесплатный семинар для клиентов сети — 15 июня, Владивосток.',
                'content' => "Разбор техники приседаний, жима и становой. Ведёт Алексей Морозов.\n\nЗапись через администратора или форму на сайте.",
                'image' => '/images/gallery-1.jpg',
                'is_published' => true,
                'published_at' => now()->subDay(),
            ]
        );

        Vacancy::updateOrCreate(
            ['slug' => 'administrator-kluba'],
            [
                'title' => 'Администратор клуба',
                'city' => 'Владивосток',
                'club_id' => $vlad->id,
                'description' => 'Встреча клиентов, оформление абонементов, работа с CRM, консультации по тарифам.',
                'requirements' => 'Опыт в сфере услуг от 1 года. Коммуникабельность, грамотная речь.',
                'salary' => 'от 45 000 ₽',
                'is_active' => true,
            ]
        );
        Vacancy::updateOrCreate(
            ['slug' => 'fitnes-trener'],
            [
                'title' => 'Фитнес-тренер',
                'city' => 'Хабаровск',
                'club_id' => $khab->id,
                'description' => 'Проведение персональных и групповых тренировок, ведение дневников клиентов.',
                'requirements' => 'Сертификат тренера, опыт от 2 лет. Желателен опыт в силовых видах.',
                'salary' => 'от 60 000 ₽',
                'is_active' => true,
            ]
        );
        Vacancy::updateOrCreate(
            ['slug' => 'menedzher-prodazh'],
            [
                'title' => 'Менеджер по продажам',
                'city' => 'Южно-Сахалинск',
                'club_id' => Club::where('slug', 'yuzhno-sakhalinsk')->first()->id,
                'description' => 'Продажа абонементов, работа с лидами, проведение экскурсий по клубу.',
                'requirements' => 'Опыт продаж от 6 месяцев. Ориентация на результат.',
                'salary' => 'от 50 000 ₽ + бонусы',
                'is_active' => true,
            ]
        );
    }
}
