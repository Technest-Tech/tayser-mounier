<?php

namespace App\Filament\Pages;

use App\Filament\Resources\AnnouncementResource;
use App\Filament\Resources\CourseRequestResource;
use App\Filament\Resources\TrainingProgramResource;
use App\Models\Setting;
use App\Support\SiteSections;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\HtmlString;

class Settings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static string $view = 'filament.pages.settings';
    protected static ?string $navigationLabel = 'إعدادات الموقع';
    protected static ?string $title = 'إعدادات الموقع';
    protected static ?int $navigationSort = 99;

    /** Plain settings saved as-is. */
    protected const KEYS = [
        // Identity & colours
        'primary_color', 'secondary_color', 'site_logo', 'site_title', 'site_title_en',
        // Homepage hero
        'hero_eyebrow', 'hero_title', 'hero_subtitle', 'hero_button_text',
        'hero_eyebrow_en', 'hero_title_en', 'hero_subtitle_en', 'hero_button_text_en',
        'stat_courses', 'stat_lessons', 'stat_students',
        // Biography page
        'about_photo', 'about_name', 'about_headline', 'about_body',
        // Book a course page
        'book_course_intro',
        // Footer & contact
        'footer_about',
        'social_facebook', 'social_youtube', 'social_instagram', 'social_tiktok', 'social_x', 'social_telegram',
        'contact_whatsapp', 'contact_phone', 'contact_email',
    ];

    public ?array $data = [];

    public function mount(): void
    {
        $values = collect(self::KEYS)->mapWithKeys(fn ($key) => [$key => Setting::get($key)])->all();

        $defaults = [
            'primary_color'    => Setting::get('primary_color', '#4f46e5'),
            'secondary_color'  => Setting::get('secondary_color', '#f59e0b'),
            'site_title'       => Setting::get('site_title', __('messages.app_name')),
            'hero_eyebrow'     => Setting::get('hero_eyebrow', __('messages.home.eyebrow')),
            'hero_title'       => Setting::get('hero_title', __('messages.home.hero_title')),
            'hero_subtitle'    => Setting::get('hero_subtitle', __('messages.home.hero_subtitle')),
            'hero_button_text' => Setting::get('hero_button_text', __('messages.home.browse_courses')),
        ];

        // Tab visibility toggles.
        $tabs = collect(array_keys(SiteSections::SECTIONS))
            ->mapWithKeys(fn ($section) => [SiteSections::settingKey($section) => SiteSections::visible($section)])
            ->all();

        $this->form->fill(array_merge($values, $defaults, $tabs));
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('settings')
                    ->persistTabInQueryString()
                    ->tabs([
                        $this->identityTab(),
                        $this->homeTab(),
                        $this->navigationTab(),
                        $this->aboutTab(),
                        $this->bookCourseTab(),
                        $this->footerTab(),
                    ]),
            ])
            ->statePath('data');
    }

    protected function identityTab(): Forms\Components\Tabs\Tab
    {
        return Forms\Components\Tabs\Tab::make('الهوية والألوان')
            ->icon('heroicon-o-swatch')
            ->schema([
                Forms\Components\Section::make('ألوان الموقع')
                    ->description('اختر الألوان الرئيسية للموقع. تُطبَّق فوراً على جميع الصفحات.')
                    ->schema([
                        Forms\Components\ColorPicker::make('primary_color')
                            ->label('اللون الرئيسي')
                            ->helperText('يُستخدم للأزرار والروابط والعناصر التفاعلية الرئيسية.')
                            ->required(),
                        Forms\Components\ColorPicker::make('secondary_color')
                            ->label('اللون الثانوي')
                            ->helperText('يُستخدم للمميزات والشارات والعناصر المساعدة.')
                            ->required(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('هوية الموقع')
                    ->description('الشعار والاسم اللذان يظهران في أعلى الموقع وفي الفوتر.')
                    ->schema([
                        Forms\Components\FileUpload::make('site_logo')
                            ->label('شعار الموقع')
                            ->image()
                            ->disk('public')
                            ->directory('site')
                            ->imageEditor()
                            ->helperText('اتركه فارغاً لعرض الحرف الافتراضي. يُفضَّل صورة مربعة بخلفية شفافة.'),
                        Forms\Components\TextInput::make('site_title')
                            ->label('اسم الموقع')
                            ->helperText('يظهر بجوار الشعار وفي عنوان المتصفح.')
                            ->required(),
                        Forms\Components\TextInput::make('site_title_en')
                            ->label('اسم الموقع (بالإنجليزية)')
                            ->helperText('اتركه فارغاً لعرض الاسم الافتراضي للزوار الإنجليز.'),
                    ])
                    ->columns(2),
            ]);
    }

    protected function homeTab(): Forms\Components\Tabs\Tab
    {
        return Forms\Components\Tabs\Tab::make('الواجهة الرئيسية')
            ->icon('heroicon-o-home')
            ->schema([
                Forms\Components\Placeholder::make('announcements_hint')
                    ->hiddenLabel()
                    ->content(new HtmlString(
                        'عايز تنزّل حاجة جديدة في أول الصفحة (صورة، فيديو، أو نص — زي «نزل حديثاً كتاب كذا»)؟ '
                        .'ضيفها من <a href="'.AnnouncementResource::getUrl().'" class="font-bold text-primary-600 underline">إعلانات الواجهة</a>.'
                    )),

                Forms\Components\Section::make('نص الترحيب')
                    ->description('النصوص الظاهرة في أعلى الصفحة الرئيسية. الحقول الإنجليزية اختيارية — اتركها فارغة لعرض النص الافتراضي للزوار الإنجليز.')
                    ->schema([
                        Forms\Components\TextInput::make('hero_eyebrow')
                            ->label('النص التمهيدي')
                            ->required(),
                        Forms\Components\TextInput::make('hero_eyebrow_en')
                            ->label('النص التمهيدي (بالإنجليزية)'),
                        Forms\Components\TextInput::make('hero_button_text')
                            ->label('نص الزر الرئيسي')
                            ->required(),
                        Forms\Components\TextInput::make('hero_button_text_en')
                            ->label('نص الزر الرئيسي (بالإنجليزية)'),
                        Forms\Components\TextInput::make('hero_title')
                            ->label('العنوان الرئيسي')
                            ->columnSpanFull()
                            ->required(),
                        Forms\Components\TextInput::make('hero_title_en')
                            ->label('العنوان الرئيسي (بالإنجليزية)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('hero_subtitle')
                            ->label('العنوان الفرعي')
                            ->rows(3)
                            ->columnSpanFull()
                            ->required(),
                        Forms\Components\Textarea::make('hero_subtitle_en')
                            ->label('العنوان الفرعي (بالإنجليزية)')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('أرقام الإحصائيات')
                    ->description('اتركها فارغة لحساب الأرقام تلقائياً من قاعدة البيانات.')
                    ->schema([
                        Forms\Components\TextInput::make('stat_courses')
                            ->label('عدد الدورات')
                            ->numeric()
                            ->minValue(0),
                        Forms\Components\TextInput::make('stat_lessons')
                            ->label('عدد الدروس')
                            ->numeric()
                            ->minValue(0),
                        Forms\Components\TextInput::make('stat_students')
                            ->label('عدد الطلاب')
                            ->numeric()
                            ->minValue(0),
                    ])
                    ->columns(3),
            ]);
    }

    protected function navigationTab(): Forms\Components\Tabs\Tab
    {
        $hints = [
            'courses' => 'صفحة كل الدورات، وقسم «أحدث الدورات» في الرئيسية.',
            'books' => 'صفحة الكتب، وقسم «أحدث الكتب» في الرئيسية.',
            'book_course' => 'صفحة حجز الدورات للمؤسسات والمراكز والجمعيات.',
            'articles' => 'صفحة المقالات وكل مقال.',
            'about' => 'صفحة السيرة الذاتية.',
        ];

        return Forms\Components\Tabs\Tab::make('تبويبات الموقع')
            ->icon('heroicon-o-bars-3')
            ->schema([
                Forms\Components\Section::make('إظهار وإخفاء التبويبات')
                    ->description('التبويب المخفي بيختفي من القائمة والفوتر والصفحة الرئيسية، وصفحته مبتفتحش للزوار. إنت كأدمن تقدر تفتحها وتراجعها قبل ما تظهرها. «الرئيسية» ظاهرة دايماً.')
                    ->schema(collect(SiteSections::SECTIONS)->map(
                        fn ($meta, $section) => Forms\Components\Toggle::make(SiteSections::settingKey($section))
                            ->label(__($meta['label']))
                            ->helperText($hints[$section] ?? null)
                    )->values()->all())
                    ->columns(2),
            ]);
    }

    protected function aboutTab(): Forms\Components\Tabs\Tab
    {
        return Forms\Components\Tabs\Tab::make('السيرة الذاتية')
            ->icon('heroicon-o-user-circle')
            ->schema([
                Forms\Components\Section::make('صفحة السيرة الذاتية')
                    ->description('للناس اللي عايزة تعرف إنت مين. ظهّر التبويب من «تبويبات الموقع» لما تخلّصها.')
                    ->schema([
                        Forms\Components\FileUpload::make('about_photo')
                            ->label('الصورة الشخصية')
                            ->image()
                            ->disk('public')
                            ->directory('site')
                            ->imageEditor()
                            ->maxSize(5120),
                        Forms\Components\Group::make([
                            Forms\Components\TextInput::make('about_name')
                                ->label('الاسم')
                                ->helperText('اتركه فارغاً لاستخدام اسم الموقع.')
                                ->maxLength(255),
                            Forms\Components\TextInput::make('about_headline')
                                ->label('سطر تعريفي')
                                ->placeholder('مثال: مدرّب ومحاضر في …')
                                ->maxLength(255),
                        ]),
                        Forms\Components\RichEditor::make('about_body')
                            ->label('السيرة الذاتية')
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory('about')
                            ->toolbarButtons([
                                'h2', 'h3', 'bold', 'italic', 'underline',
                                'bulletList', 'orderedList', 'blockquote', 'link',
                                'attachFiles', 'undo', 'redo',
                            ])
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    protected function bookCourseTab(): Forms\Components\Tabs\Tab
    {
        return Forms\Components\Tabs\Tab::make('احجز دورتك')
            ->icon('heroicon-o-building-office-2')
            ->schema([
                Forms\Components\Placeholder::make('book_course_hint')
                    ->hiddenLabel()
                    ->content(new HtmlString(
                        'الدورات اللي بتظهر في الصفحة بتتضاف من <a href="'.TrainingProgramResource::getUrl().'" class="font-bold text-primary-600 underline">الدورات المتاحة للحجز</a>، '
                        .'والطلبات اللي بتوصل بتلاقيها في <a href="'.CourseRequestResource::getUrl().'" class="font-bold text-primary-600 underline">طلبات الحجز</a>.'
                    )),

                Forms\Components\Section::make('مقدمة الصفحة')
                    ->schema([
                        Forms\Components\Textarea::make('book_course_intro')
                            ->label('النص التعريفي')
                            ->placeholder(__('pages.book_course.default_intro'))
                            ->helperText('اتركه فارغاً لعرض النص الافتراضي الظاهر في الخانة.')
                            ->rows(4),
                    ]),
            ]);
    }

    protected function footerTab(): Forms\Components\Tabs\Tab
    {
        $social = fn (string $key, string $label, string $placeholder) => Forms\Components\TextInput::make("social_{$key}")
            ->label($label)
            ->url()
            ->placeholder($placeholder)
            ->maxLength(500);

        return Forms\Components\Tabs\Tab::make('الفوتر والتواصل')
            ->icon('heroicon-o-share')
            ->schema([
                Forms\Components\Section::make('نبذة الفوتر')
                    ->schema([
                        Forms\Components\Textarea::make('footer_about')
                            ->label('نص قصير تحت الشعار')
                            ->placeholder(__('messages.tagline'))
                            ->rows(3),
                    ]),

                Forms\Components\Section::make('صفحات التواصل الاجتماعي')
                    ->description('الصق رابط كل صفحة. الصفحات الفاضية مش هتظهر.')
                    ->schema([
                        $social('facebook', 'فيسبوك', 'https://facebook.com/…'),
                        $social('youtube', 'يوتيوب', 'https://youtube.com/@…'),
                        $social('instagram', 'إنستجرام', 'https://instagram.com/…'),
                        $social('tiktok', 'تيك توك', 'https://tiktok.com/@…'),
                        $social('x', 'إكس (تويتر)', 'https://x.com/…'),
                        $social('telegram', 'تليجرام', 'https://t.me/…'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('بيانات التواصل')
                    ->schema([
                        Forms\Components\TextInput::make('contact_whatsapp')
                            ->label('رقم واتساب')
                            ->helperText('مثال: 01012345678 أو ‎+201012345678')
                            ->tel()
                            ->maxLength(40),
                        Forms\Components\TextInput::make('contact_phone')
                            ->label('رقم الهاتف')
                            ->tel()
                            ->maxLength(40),
                        Forms\Components\TextInput::make('contact_email')
                            ->label('البريد الإلكتروني')
                            ->email()
                            ->maxLength(255),
                    ])
                    ->columns(3),
            ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach (self::KEYS as $key) {
            Setting::set($key, $data[$key] ?? null);
        }

        foreach (array_keys(SiteSections::SECTIONS) as $section) {
            $key = SiteSections::settingKey($section);
            Setting::set($key, ! empty($data[$key]) ? '1' : '0');
        }

        Notification::make()
            ->title('تم حفظ الإعدادات بنجاح')
            ->success()
            ->send();
    }
}
