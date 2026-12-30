<?php

declare(strict_types=1);

namespace Velorah\Core\Services;

final class LocaleService
{
    private const STRINGS = [
        'ru' => [
            'lang' => 'ru',
            'og_locale' => 'ru_RU',
            'prefix' => '',
            'nav_discipline' => 'Услуги',
            'nav_work' => 'Кейсы',
            'nav_studio' => 'О студии',
            'nav_pricing' => 'Тарифы',
            'nav_journal' => 'Журнал',
            'nav_contact' => 'Обсудить проект',
            'nav_all_cases' => 'Все проекты',
            'nav_all_services' => 'Все услуги',
            'hero_badge' => 'Независимое Digital-Ателье · 1С-Битрикс D7',
            'hero_title_1' => 'Создаём цифровые монументы.',
            'hero_title_2' => 'Вне информационного шума.',
            'hero_desc' => 'Проектируем флагманские веб-продукты, интерактивные 3D-интерфейсы и корпоративные платформы на 1С-Битрикс (D7) для брендов, которым важна безупречная инженерия.',
            'cta_start' => 'Обсудить проект',
            'cta_showcase' => 'Смотреть превью',
            'ticker_label' => 'Избранные коллаборации и признание',
            'showcase_badge' => 'Интерактивное превью студии',
            'showcase_title' => 'Индивидуальная режиссура для брендов, которые не хотят быть похожими на остальных.',
            'showcase_sub' => 'Каждая деталь продумана вручную: авторская типографика, физика интерфейсов, субсекундная загрузка и чистая D7-архитектура без шаблонного кода.',
            'showcase_cta' => 'Заказать проект',
            'chat_role' => 'Креативный директор',
            'chat_status' => 'Прямая консультация',
            'chat_msg_1' => 'Добро пожаловать в Velorah Atelier. Мы создаём флагманские сайты и интерактивные цифровые продукты. Какую задачу планируете?',
            'chat_msg_2' => 'Нужен кинематографичный корпоративный флагман с высокой скоростью загрузки и удобным управлением контентом.',
            'chat_msg_3' => 'Принято. Берём на себя арт-дирекшн, интерактивный фронтенд и разработку на 1С-Битрикс D7 с тегированным кешем и SEO. Обсудим сроки!',
            'chat_ph' => 'Напишите сообщение или задачу...',
            'work_badge' => 'Избранное портфолио',
            'work_title' => 'Реализованные проекты',
            'work_desc' => 'Флагманские сайты, интерактивные витрины и бренд-системы для технологичных компаний и культурных лидеров.',
            'work_all_btn' => 'Весь архив кейсов →',
            'work_view_case' => 'Открыть кейс →',
            'filter_all' => 'Все направления',
            'filter_year_all' => 'Все годы',
            'found_label' => 'проектов',
            'case_challenge' => 'Задача и контекст',
            'case_solution' => 'Архитектура и решение',
            'case_metrics' => 'Измеримый результат',
            'case_stack' => 'Стек технологий (Highload-блок)',
            'case_next' => 'Следующий кейс →',
            'case_back' => '← Все кейсы',
            'services_badge' => 'Дисциплины',
            'services_title' => 'Направления и компетенции',
            'services_desc' => 'Полный цикл от концепции и интерактивного прототипа до высоконагруженного продакшна на 1С-Битрикс D7.',
            'service_deliverables' => 'Что входит в результат',
            'service_related_cases' => 'Кейсы по этому направлению',
            'service_request_btn' => 'Запросить расчёт по услуге →',
            'pricing_badge' => 'Прозрачные форматы',
            'pricing_title_1' => 'Фиксированный объём работ',
            'pricing_title_2' => 'под темп вашего бизнеса.',
            'pricing_desc' => 'Никаких бесконечных агентских смет. Чёткие сроки, senior-команда без джуниоров и гарантия производительности.',
            'pricing_calc_eyebrow' => 'Интерактивный конфигуратор · D7 AJAX Controller',
            'pricing_calc_title' => 'Калькулятор бюджета и сроков',
            'pricing_calc_desc' => 'Выберите базовый формат и нужные модули — расчёт автоматически перенесётся в бриф.',
            'pricing_base_tier' => 'Базовый формат',
            'pricing_addons' => 'Дополнительные модули и опции',
            'pricing_estimate' => 'Ориентировочный бюджет',
            'pricing_timeline' => 'Оценка сроков',
            'pricing_to_brief' => 'Перенести расчёт в бриф →',
            'pricing_compare_title' => 'Сравнение пакетов',
            'process_badge' => 'Методология',
            'process_title' => 'От сырой идеи до готового монумента',
            'journal_badge' => 'Журнал и инсайты',
            'journal_title' => 'Инженерные заметки ателье',
            'journal_desc' => 'Разбираем архитектуру 1С-Битрикс D7, оптимизацию Core Web Vitals, WebGL и дизайн-инжиниринг.',
            'journal_all_btn' => 'Все статьи журнала →',
            'journal_read' => 'Читать статью →',
            'journal_related' => 'Другие материалы журнала',
            'studio_badge' => 'О студии Velorah',
            'studio_title' => 'Ателье цифровой инженерии',
            'studio_desc' => 'Мы берём не более трёх проектов в квартал, чтобы каждый релиз сочетал премиальную эстетику и безупречную техническую базу.',
            'studio_team_title' => 'Команда партнёров',
            'studio_awards_title' => 'Награды и признание',
            'studio_stack_title' => 'Технологический стек (из Highload-блока)',
            'contact_badge' => 'Доступность: Q1 / Q2 2027',
            'contact_cta_title' => 'Есть проект, требующий бескомпромиссного качества?',
            'contact_cta_desc' => 'Работаем напрямую с фаундерами и продуктовыми командами. Отвечаем на бриф в течение 4 часов.',
            'contact_form_title' => 'Отправить бриф на оценку',
            'contact_name' => 'Ваше имя',
            'contact_email' => 'Рабочий Email',
            'contact_company' => 'Компания / Бренд',
            'contact_package' => 'Интересующий формат',
            'contact_budget' => 'Оценочный бюджет (USD)',
            'contact_message' => 'Расскажите о задаче, сроках и целях проекта...',
            'contact_submit' => 'Отправить бриф в систему →',
            'contact_faq_title' => 'Частые вопросы',
            'breadcrumbs_home' => 'Главная',
            'footer_tagline' => 'Независимое Digital-Ателье · 1С-Битрикс D7',
            'footer_copy' => '© 2026 VELORAH STUDIO. ПОСТРОЕНО НА 1С-БИТРИКС (D7).',
            'not_found_title' => 'Страница не найдена',
            'not_found_desc' => 'Запрошенный материал перемещён или удалён. Вернитесь на главную или откройте архив кейсов.',
            'not_found_btn' => 'На главную',
            'metrics_band_awards' => 'Международных наград',
            'metrics_band_lcp' => 'Средний Lighthouse',
            'metrics_band_clients' => 'Повторных обращений',
            'metrics_band_launches' => 'Запущенных флагманов',
        ],
        'en' => [
            'lang' => 'en',
            'og_locale' => 'en_US',
            'prefix' => '/en',
            'nav_discipline' => 'Discipline',
            'nav_work' => 'Selected Work',
            'nav_studio' => 'Studio',
            'nav_pricing' => 'Engagements',
            'nav_journal' => 'Journal',
            'nav_contact' => 'Start a Project',
            'nav_all_cases' => 'View All Archives',
            'nav_all_services' => 'All Disciplines',
            'hero_badge' => 'Independent Creative Atelier · 1C-Bitrix D7',
            'hero_title_1' => 'Crafting digital monuments.',
            'hero_title_2' => 'Beyond the noise.',
            'hero_desc' => 'We architect bespoke digital flagships, tactile interactive experiences, and enterprise 1C-Bitrix D7 platforms for brands who value obsessive craft.',
            'cta_start' => 'Start a Project',
            'cta_showcase' => 'Explore Showcase',
            'ticker_label' => 'Selected collaborations & recognition',
            'showcase_badge' => 'Interactive Studio Preview',
            'showcase_title' => 'Bespoke direction for brands that refuse to look like anyone else.',
            'showcase_sub' => 'Every detail is tailored: custom physics, bespoke typography layout, sub-second Core Web Vitals, and clean D7 architecture without bloated templates.',
            'showcase_cta' => 'Commission Work',
            'chat_role' => 'Studio Director',
            'chat_status' => 'Direct Consultation Desk',
            'chat_msg_1' => 'Welcome to Velorah Atelier. We craft bespoke digital flagships and tactile brand identities. What kind of project are you planning?',
            'chat_msg_2' => 'We need a cinematic, high-performance web experience for our new architectural release.',
            'chat_msg_3' => 'Understood. We handle complete creative direction, interactive frontend, and 1C-Bitrix D7 architecture with tagged caching and technical SEO.',
            'chat_ph' => 'Type a message or inquiry...',
            'work_badge' => 'Curated Portfolio',
            'work_title' => 'Selected commissions',
            'work_desc' => 'A cross-section of flagships, interactive web experiences, and brand identities crafted for cultural innovators.',
            'work_all_btn' => 'View full archive →',
            'work_view_case' => 'View Case Study →',
            'filter_all' => 'All Disciplines',
            'filter_year_all' => 'All Years',
            'found_label' => 'projects',
            'case_challenge' => 'The Challenge',
            'case_solution' => 'Architecture & Solution',
            'case_metrics' => 'Measurable Impact',
            'case_stack' => 'Technology Stack (Highload Block)',
            'case_next' => 'Next Case Study →',
            'case_back' => '← All Commissions',
            'services_badge' => 'Disciplines',
            'services_title' => 'Capabilities & Engineering',
            'services_desc' => 'End-to-end creative direction, interactive motion, and production-grade 1C-Bitrix D7 engineering.',
            'service_deliverables' => 'Key Deliverables',
            'service_related_cases' => 'Related Commissions',
            'service_request_btn' => 'Request Scope Estimate →',
            'pricing_badge' => 'Transparent Partnerships',
            'pricing_title_1' => 'Fixed-scope engagements',
            'pricing_title_2' => 'tailored to your velocity.',
            'pricing_desc' => 'No endless agency billing cycles. Guaranteed timelines, high-velocity creative sprints, and senior-only hands-on execution.',
            'pricing_calc_eyebrow' => 'Interactive Configurator · D7 AJAX Controller',
            'pricing_calc_title' => 'Project Scope & Budget Calculator',
            'pricing_calc_desc' => 'Select your base engagement and technical modules — transfer the estimate directly into your project brief.',
            'pricing_base_tier' => 'Base Engagement',
            'pricing_addons' => 'Optional Technical Modules',
            'pricing_estimate' => 'Estimated Investment',
            'pricing_timeline' => 'Estimated Timeline',
            'pricing_to_brief' => 'Send Estimate to Brief →',
            'pricing_compare_title' => 'Engagement Comparison',
            'process_badge' => 'Methodology',
            'process_title' => 'From raw intent to finished monument',
            'journal_badge' => 'Editorial Journal',
            'journal_title' => 'Engineering & Design Notes',
            'journal_desc' => 'Deep dives into 1C-Bitrix D7 architecture, Core Web Vitals optimization, WebGL performance, and design systems.',
            'journal_all_btn' => 'Explore all articles →',
            'journal_read' => 'Read Article →',
            'journal_related' => 'More from the Journal',
            'studio_badge' => 'About Velorah',
            'studio_title' => 'Independent Digital Atelier',
            'studio_desc' => 'We partner with a maximum of three clients per quarter to guarantee uncompromised creative leadership and engineering precision.',
            'studio_team_title' => 'Senior Partners',
            'studio_awards_title' => 'Awards & Recognition',
            'studio_stack_title' => 'Core Tech Stack (from Highload Block)',
            'contact_badge' => 'Availability: Q1 / Q2 2027',
            'contact_cta_title' => 'Have a project that requires obsessive dedication?',
            'contact_cta_desc' => 'We partner directly with founders and product teams. Expect a tailored director response within 4 hours.',
            'contact_form_title' => 'Submit a Project Brief',
            'contact_name' => 'Full Name',
            'contact_email' => 'Work Email',
            'contact_company' => 'Company / Brand',
            'contact_package' => 'Engagement Model',
            'contact_budget' => 'Estimated Budget (USD)',
            'contact_message' => 'Tell us about your scope, timeline, and goals...',
            'contact_submit' => 'Submit Project Brief →',
            'contact_faq_title' => 'Frequently Asked Questions',
            'breadcrumbs_home' => 'Home',
            'footer_tagline' => 'Independent Digital Atelier & Creative Engineering',
            'footer_copy' => '© 2026 VELORAH STUDIO. POWERED BY 1C-BITRIX D7.',
            'not_found_title' => 'Page Not Found',
            'not_found_desc' => 'The requested page may have moved or no longer exists. Return to the homepage or explore selected commissions.',
            'not_found_btn' => 'Return Home',
            'metrics_band_awards' => 'Global Design Awards',
            'metrics_band_lcp' => 'Avg Lighthouse Score',
            'metrics_band_clients' => 'Client Retention',
            'metrics_band_launches' => 'Flagship Launches',
        ],
    ];

    public static function getLang(): string
    {
        if (defined('SITE_ID') && SITE_ID === 's2') {
            return 'en';
        }
        $uri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
        return (str_starts_with($uri, '/en/') || $uri === '/en') ? 'en' : 'ru';
    }

    /**
     * @return array<string, string>
     */
    public static function all(?string $lang = null): array
    {
        $code = $lang ?? self::getLang();
        return self::STRINGS[$code] ?? self::STRINGS['ru'];
    }

    public static function t(string $key, ?string $lang = null): string
    {
        $all = self::all($lang);
        return $all[$key] ?? self::STRINGS['ru'][$key] ?? $key;
    }

    /**
     * Computes equivalent RU <-> EN paths preserving the exact route.
     *
     * @return array{lang: string, ru_url: string, en_url: string}
     */
    public static function getSwitchUrls(): array
    {
        $path = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/';
        $isEn = ($path === '/en' || str_starts_with($path, '/en/'));
        if ($isEn) {
            $base = substr($path, 3);
            $ruUrl = $base === '' ? '/' : $base;
            $enUrl = $path;
        } else {
            $ruUrl = $path;
            $enUrl = $path === '/' ? '/en/' : '/en' . $path;
        }
        return [
            'lang' => $isEn ? 'en' : 'ru',
            'ru_url' => $ruUrl,
            'en_url' => $enUrl,
        ];
    }
}
