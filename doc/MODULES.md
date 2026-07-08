# توثيق الموديولات — Base Code

مشروع Laravel 13 بمعمارية HMVC عبر `nwidart/laravel-modules`. كل الكود الوظيفي جوه `Modules/`، ولوحة التحكم Filament v4 على `/admin`، والـ API على `/api/v1/*`.

## بيانات الدخول الافتراضية (بعد `migrate:fresh --seed`)

| الحساب | البريد | كلمة السر |
|---|---|---|
| سوبر أدمن (اللوحة) | `admin@example.com` | `password` |
| مستخدم تجريبي (API) | `test@example.com` | `password` |

## البنية العامة

```
Modules/
  Core/                <- البنية المشتركة (helpers, OTP, FCM, media, base classes)
  Admins/              <- المشرفين + Filament panel provider
  Users/               <- المستخدمين + Auth API
  ActivityLogs/        <- سجل النشاطات
  AdminNotifications/  <- إشعارات لوحة التحكم
  UserNotifications/   <- إشعارات المستخدمين + FCM tokens
  Favorites/           <- المفضلات (polymorphic)
  Payments/            <- الدفع (driver pattern + Moyasar)
  Pages/               <- الصفحات الثابتة بالمفتاح (PageEnum)
  Settings/            <- إعدادات عامة (spatie/laravel-settings)
```

كل موديول بنفس الهيكل الداخلي:

```
Modules/<Name>/
  app/Models/
  app/Enums/                       (لو فيه)
  app/Repositories/                Interface + Eloquent implementation
  app/Services/                    منطق الأعمال
  app/Http/Controllers/Api/        متحكمات الـ API (بتورث BaseApiController)
  app/Http/Requests/               Form Requests للتحقق
  app/Http/Resources/              JSON Resources
  app/Filament/Resources|Pages/    شاشات لوحة التحكم (بتتكتشف تلقائيًا)
  app/Providers/<Name>ServiceProvider.php   (ربط الـ interfaces بالتنفيذ)
  database/migrations|seeders|factories/
  routes/api.php                   بتتسجل تلقائيًا تحت /api + middleware api
  routes/web.php
```

---

## 1) Core — البنية المشتركة

مفيش عنده HTTP خاص بيه؛ هو الأساس اللي كل الموديولات بتعتمد عليه.

| المكوّن | المسار | الوظيفة |
|---|---|---|
| `api_success/api_error/api_not_found/api_unauthorized/api_forbidden/api_server_error` | `app/Support/Helpers/api.php` | توحيد شكل رد الـ API: `{status, message, data/errors}` — مسجلة في composer autoload files |
| `send_otp($model, $to)` / `verify_otp($model, $code)` | `app/Support/Helpers/otp.php` | إرسال/تأكيد OTP لأي موديل عنده `HasOtpCodes` |
| `OtpService` / `OtpManager` | `app/Support/Otp/` | التوليد والتخزين والإرسال عبر driver قابل للتبديل (`config/otp.php`, `OTP_DRIVER=log` افتراضيًا) — أضف SMS gateway بتنفيذ `SmsChannel` interface وتسجيله في الـ config |
| `OtpCode` model + جدول `otp_codes` | `app/Models/OtpCode.php` | polymorphic (`otpable`) — بيشتغل مع User أو Admin أو أي موديل |
| `DeviceToken` model + جدول `device_tokens` | `app/Models/DeviceToken.php` | توكينات FCM — polymorphic (`tokenable`) + uuid |
| `FcmChannel` | `app/Notifications/Channels/FcmChannel.php` | قناة إشعارات Firebase: بتقرأ توكينات الجهاز، بتبعت multicast، بتمسح التوكينات الفاسدة، وبتتجاهل بأمان لو الـ credentials مش موجودة |
| `BaseApiController` | `app/Http/Controllers/Api/BaseApiController.php` | الأب لكل متحكمات الـ API |
| `BaseRepositoryInterface` / `EloquentBaseRepository` | `app/Repositories/` | عمليات CRUD الأساسية — كل repository بيورثهم |
| `SetLocale` middleware | `app/Http/Middleware/SetLocale.php` | بيقرأ `Accept-Language` (ar/en) ويظبط لغة التطبيق — مسجل على كل api routes في `bootstrap/app.php`. **الافتراضي عربي** (أول عنصر في القائمة) |
| Concerns | `app/Support/Concerns/` | `HasOtpCodes`, `HasDeviceTokens`, `LogsSystemActivity`, `TranslatableResource`, `TranslatablePage` |
| جدول `notifications` | migration | جدول إشعارات Laravel المشترك (Admin + User) |
| جدول `media` | migration | جدول spatie/laravel-medialibrary |

### الترجمة
- الترجمة **JSON فقط**: `lang/ar.json` و `lang/en.json` — المفتاح هو النص الإنجليزي (أو مفتاح مختصر زي `AboutUs`).
- `TranslatableResource` (للـ Filament Resources) و`TranslatablePage` (للـ Pages): ضيف الـ trait وحط النصوص في ملفات اللغة — بيترجم الاسم المفرد/الجمع/عنوان القائمة/الجروب.
- زرار تغيير اللغة في اللوحة عبر `bezhansalleh/filament-language-switch` (معدّ في `AdminPanelProvider::boot`).

---

## 2) Admins — المشرفين

- موديل `Admin` (جدول `admins` منفصل عن users) — guard اسمه `admin`، وهو مستخدم لوحة Filament (`FilamentUser`).
- `AdminPanelProvider` (`app/Providers/Filament/AdminPanelProvider.php`) — مسجّل في `bootstrap/providers.php`:
  - panel id/path: `admin`
  - بيكتشف الـ Resources والـ Pages من **كل** الموديولات تلقائيًا (`Modules/*/app/Filament/{Resources,Pages}`)
  - Database notifications مفعّلة (أيقونة الجرس)
  - Shield plugin + Language switch
- **مفيش API للأدمن** — إدارته كلها من اللوحة.
- `AdminResource` في اللوحة لإدارة المشرفين وأدوارهم.

## 3) Users — المستخدمين

- موديل `User` — Sanctum tokens + أدوار Spatie (guard `sanctum`) + OTP + device tokens + media (avatar).
- جدول `users` فيه `phone` و`phone_verified_at` لرمز التأكيد.
- `AuthService` (register/attempt/verifyPhone) + `UserRepositoryInterface`.

| Endpoint | الوصف |
|---|---|
| `POST /api/v1/register` | تسجيل (بيرجع token + بيبعت OTP لو فيه phone) |
| `POST /api/v1/login` | دخول |
| `POST /api/v1/logout` 🔒 | خروج (بيمسح التوكن الحالي) |
| `GET /api/v1/me` 🔒 | بيانات المستخدم |
| `POST /api/v1/me/avatar` 🔒 | رفع صورة شخصية (spatie media، collection: `avatar`) |
| `POST /api/v1/users/{user}/verify-phone` | تأكيد رمز OTP |

## 4) الأدوار والصلاحيات

- `spatie/laravel-permission` v7 + `bezhansalleh/filament-shield` v4.
- **مفيش موديول منفصل** — Shield بيولّد صفحة إدارة الأدوار في اللوحة على `/admin/shield/roles`.
- الصلاحيات بتتولد من كل Filament resource/page بالأمر: `php artisan shield:generate --all --panel=admin` — **شغّله بعد إضافة أي resource جديد**.
- دور `super_admin` بيتخطى كل الصلاحيات (Gate::before) — بيتسند للأدمن الأول في الـ seeder.

## 5) ActivityLogs — سجل النشاطات

- `spatie/laravel-activitylog` v5 — جدول `activity_log`.
- Trait `LogsSystemActivity` (من Core): ضيفه لأي موديل فتتسجل كل تغييرات الـ fillable تلقائيًا (create/update/delete) — مطبّق على Admin وUser وPayment وPage.
- تسجيل الدخول/الخروج/المحاولات الفاشلة بتتسجل عبر listener على أحداث Auth (log name: `auth`).
- عرض read-only في اللوحة: **System > Activity Log**.

## 6) AdminNotifications / UserNotifications

- **جدولين منفصلين**: `user_notifications` (موديل `UserNotification`) و `admin_notifications` (موديل `AdminNotification`) — كل موديل Admin/User عامل override لعلاقة `notifications()` على جدوله.
- **العنوان والنص ثنائيي اللغة**: أعمدة `title` و`body` من نوع json فيهم `{ar, en}` (spatie/laravel-translatable على موديلات الإشعارات) + عمود `data` json إضافي.
- الكتابة عبر قناة `BilingualDatabaseChannel` (في Core) — كلاس الإشعار بينفذ `toBilingualDatabase()`.
- `SystemAlertNotification` (أدمن): بيخزن كمان snapshot بصيغة Filament في `data` عشان يظهر في جرس اللوحة.
- `GenericNotification` (مستخدم): title/body بيقبلوا string أو `['ar' =>, 'en' =>]`.
- **صفحة إرسال من اللوحة** (System > Send Notification): عنوان ونص بالعربي والإنجليزي + إرسال لمستخدم محدد أو كل المستخدمين (database + FCM push).

| Endpoint | الوصف |
|---|---|
| `GET /api/v1/notifications` 🔒 | قائمة إشعارات المستخدم — بترجع باللغة حسب `Accept-Language` |
| `POST /api/v1/notifications/{id}/read` 🔒 | تحديد كمقروء |
| `POST /api/v1/device-tokens` 🔒 | تسجيل FCM token (`token`, `device_type`: android/ios/web) |
| `DELETE /api/v1/device-tokens/{token}` 🔒 | إلغاء تسجيل |

- الاستخدام: `$user->notify(new GenericNotification(['ar' => 'مرحبا', 'en' => 'Welcome'], ['ar' => '...', 'en' => '...'], ['screen' => 'home']))`.
- Firebase credentials: حط ملف service account في `storage/app/firebase/service-account.json` (env: `FIREBASE_CREDENTIALS`).

## 7) Favorites — المفضلات

- جدول `favorites`: `user_id` + `favoriteable` (polymorphic) + unique constraint.
- **لازم تسجل الموديلات القابلة للتفضيل** في `Modules/Favorites/config/config.php` مفتاح `morphables` (مثال: `'product' => Product::class`).
- Trait `Favoritable` للموديل المستهدف.

| Endpoint | الوصف |
|---|---|
| `GET /api/v1/favorites` 🔒 | قائمة مفضلات المستخدم |
| `POST /api/v1/favorites/toggle` 🔒 | إضافة/إزالة (`type` من الـ morphables + `id`) |

## 8) Payments — الدفع

- جدول `payments`: `payable` (polymorphic) + gateway/status/amount/currency (افتراضي SAR)/transaction_id/payment_url/meta.
- **Driver pattern**: `PaymentGateway` interface → `charge(Payment $payment, array $options): string`.
- الدرايفرات في `config('payments.gateways')`: `log` (تجريبي)، `manual`، **`moyasar`** (مفعّل عبر `PAYMENT_GATEWAY=moyasar` + `MOYASAR_SECRET_KEY` في `.env`).
- الاستخدام: `app(PaymentService::class)->charge($order, 10000, 'SAR', options: ['source' => [...]])` — المبلغ بأصغر وحدة (هللة/قرش).
- `GET /api/v1/payments` 🔒 + عرض read-only في اللوحة (System > Payments).
- لإضافة بوابة جديدة: نفّذ `PaymentGateway` وسجّلها في `config/payments.php` — من غير تعديل أي كود تاني.

## 9) Pages — الصفحات الثابتة

- جدول `pages`: `key` (unique, من **`PageEnum`**) + `title`/`content` مترجمين (`spatie/laravel-translatable`) + `is_active`.
- `PageEnum` (`app/Enums/PageEnum.php`): about-us, privacy-policy, terms-and-conditions, faq, contact-us — **لإضافة صفحة جديدة ضيف case في الـ enum** وترجمة الـ label في ملفات اللغة.
- في اللوحة (**Content > Pages**): فورم واحد لكل الصفحات — المفتاح select من الـ enum، والعنوان/المحتوى بتابات عربي/إنجليزي (RichEditor).
- الـ API بيرجع الترجمة حسب `Accept-Language` تلقائيًا:

| Endpoint | الوصف |
|---|---|
| `GET /api/v1/pages` | كل الصفحات المفعّلة |
| `GET /api/v1/pages/{key}` | صفحة بالمفتاح (404 لو مش موجودة/متعطلة) |

- Seeder بيزرع الصفحات الافتراضية من الـ enum.

## 10) Settings — الإعدادات

- `spatie/laravel-settings` — كلاس `GeneralSettings` (group: `general`): `site_name`, `site_logo`, `maintenance_mode`.
- صفحة في اللوحة (**System > General Settings**) بشعار FileUpload (disk: public).
- القراءة في أي حتة: `app(GeneralSettings::class)->site_name`.
- إضافة إعداد جديد: ضيف property في الكلاس + settings migration في `Modules/Settings/database/settings/` (`php artisan make:settings-migration ...`).

---

## البنية التحتية

| العنصر | الإعداد |
|---|---|
| **Octane** | RoadRunner (`OCTANE_SERVER=roadrunner`, ملف `.rr.yaml`) — شغّل بـ `php artisan octane:start` |
| **Redis** | cache + queue + session (`predis`) — لازم Redis/Memurai شغال على 6379 |
| **Media** | `spatie/laravel-medialibrary` — `storage:link` مطلوب |
| **Sanctum** | API tokens — جدول `personal_access_tokens` في موديول Users |

## أوامر مهمة

```bash
php artisan module:make <Name>              # موديول جديد
php artisan module:list                     # القائمة
php artisan migrate --seed                  # الجداول + البيانات الافتراضية
php artisan shield:generate --all --panel=admin   # توليد الصلاحيات بعد أي resource جديد
php artisan module:seed Pages               # زرع الصفحات
php artisan octane:start --server=roadrunner
```
