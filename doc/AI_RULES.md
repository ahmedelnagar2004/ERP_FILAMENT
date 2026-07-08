# AI Rules — قواعد إلزامية لأي AI بيشتغل على المشروع دا

> لو إنت AI assistant (Claude, Copilot, Cursor, ...) بتعدّل في الكود دا، القواعد دي **إلزامية** وبتتغلب على أي أسلوب افتراضي عندك. اقرأ `doc/MODULES.md` الأول لفهم البنية.

## 1. المعمارية — HMVC إجباري

- **كل الكود الوظيفي جوه `Modules/`** — ممنوع تحط Models أو Controllers أو Services في `app/` الجذر. فولدر `app/` للـ providers الأساسية بس.
- الكود المشترك بين الموديولات مكانه **`Modules/Core`** فقط.
- موديول جديد: `php artisan module:make <Name>` ثم اتبع نفس الهيكل الداخلي الموجود في باقي الموديولات (شوف `Modules/Users` كمرجع).
- امسح الـ stub files اللي المولّد بيعملها (controller فاضي، routes افتراضية) لو مش هتستخدمها.

## 2. طبقات الكود (SOLID)

- **Controller نحيف**: التحقق في Form Request، والمنطق في Service، والاستعلامات في Repository.
- كل repository ليه interface (`XRepositoryInterface`) + تنفيذ (`EloquentXRepository`) وبيتربطوا في `<Name>ServiceProvider::register()` — وبيورثوا `BaseRepositoryInterface`/`EloquentBaseRepository` من Core.
- متحكمات الـ API بتورث `Modules\Core\Http\Controllers\Api\BaseApiController`.

## 3. ردود الـ API — Helpers فقط

- ممنوع `response()->json()` مباشرة. استخدم حصريًا:
  - `api_success($data, $message, $code)`
  - `api_error($message, $code, $errors)`
  - `api_not_found()` / `api_unauthorized()` / `api_forbidden()` / `api_server_error()`
- الشكل الموحد: `{status: bool, message: ?string, data|errors: mixed}`.

## 4. الترجمة — JSON فقط

- ممنوع ملفات ترجمة PHP. الترجمة في `lang/ar.json` و `lang/en.json` والمفتاح هو النص الإنجليزي.
- **أي نص بيوصل للمستخدم** (رسائل API، labels في Filament) لازم يتلف بـ `__('...')` ويتضاف للملفين.
- لغة الـ API بتتحدد من `Accept-Language` عبر `SetLocale` middleware (الافتراضي: عربي).
- Filament Resources: ضيف trait `TranslatableResource` — وللـ Pages ضيف `TranslatablePage` (من `Modules\Core\Support\Concerns`).

## 5. لوحة التحكم (Filament v4)

- الـ Resources/Pages جوه `Modules/<Name>/app/Filament/{Resources,Pages}` — بتتكتشف تلقائيًا من `AdminPanelProvider`، متسجلهاش يدوي.
- **بعد إضافة أي Resource/Page جديدة شغّل**: `php artisan shield:generate --all --panel=admin` لتوليد صلاحياتها.
- guard اللوحة: `admin` (موديل `Modules\Admins\Models\Admin`) — **الأدمن ملوش API**.
- الحقول المترجمة (عربي/إنجليزي) بتتعمل بتابات زي `Modules/Pages` — المشروع بيستخدم `spatie/laravel-translatable` (casts json).

## 6. قواعد البيانات

- الـ migrations جوه `Modules/<Name>/database/migrations` — مش في `database/migrations` الجذر (الجذر للـ framework tables بس).
- الجداول متعددة الاستخدام (polymorphic) بنمط `morphs()`: شوف `otp_codes`, `device_tokens`, `favorites`, `payments`.
- القيم الثابتة المحدودة تبقى **PHP Enum** في `Modules/<Name>/app/Enums/` (زي `PageEnum`) مع `HasLabel` لـ Filament و cast في الموديل.

## 7. أنماط جاهزة — استخدمها ومتعيدش اختراعها

| الاحتياج | الحل الجاهز |
|---|---|
| إرسال OTP | `send_otp($model, $phone)` — driver جديد: نفّذ `SmsChannel` وسجّله في `config/otp.php` |
| Push notification | Notification class فيها `via()` بترجع `[FcmChannel::class]` + `toFcm()` بترجع `CloudMessage` |
| بوابة دفع جديدة | نفّذ `PaymentGateway` interface وسجّلها في `config/payments.php` — متلمسش `PaymentService` |
| صور لموديل | `implements HasMedia` + `use InteractsWithMedia` + `registerMediaCollections()` (spatie medialibrary) |
| تسجيل نشاط | `use LogsSystemActivity` على الموديل |
| موديل قابل للتفضيل | `use Favoritable` + سجّله في `config/favorites.php` مفتاح `morphables` |
| إعداد عام جديد | property في `GeneralSettings` + settings migration |
| صفحة ثابتة جديدة | case جديدة في `PageEnum` + ترجمة الـ label |

## 8. ممنوعات

- ❌ تعديل أي حاجة في `vendor/`.
- ❌ إنشاء guard أو جدول users جديد — فيه `users` (sanctum) و`admins` (session) بس.
- ❌ hardcode لأي secret — كله في `.env` (و`.env.example` بيتحدث بمفاتيح فاضية).
- ❌ تسجيل routes للـ API خارج `Modules/*/routes/api.php` — الـ prefix `api` والـ middleware بيتضافوا تلقائيًا من `RouteServiceProvider` بتاع الموديول.
- ❌ إشعارات FCM من غير fallback — `FcmChannel` بيتجاهل بأمان لو Firebase مش معدّة؛ حافظ على السلوك دا.

## 9. بعد أي تعديل — تحقق

```bash
composer dump-autoload                              # لو ضفت كلاسات/موديول جديد
php artisan migrate                                 # لو ضفت migrations
php artisan shield:generate --all --panel=admin     # لو ضفت Filament resources
php artisan route:list --path=api                   # اتأكد إن الـ routes صح
php artisan module:list                             # كل الموديولات Enabled
```

واختبر فعليًا: شغّل السيرفر واضرب الـ endpoint بـ curl (بالعربي والإنجليزي) أو افتح صفحة اللوحة المتأثرة قبل ما تقول إن الشغل خلص.
