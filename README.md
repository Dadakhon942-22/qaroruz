# Qaror Qabul Qilish Tizimi

**Ijro hokimiyati organlarida qaror qabul qilishning mahalliy va xorijiy holatini solishtiruvchi ko'p-mezonli algoritm va axborot tizimi**

---

## Tizim haqida

Bu tizim O'zbekiston ijro hokimiyati organlarida qaror qabul qilish jarayonini tahlil qilish va mahalliy/xorijiy holatlar bilan solishtirish uchun mo'ljallangan. Laravel 11 asosida qurilgan.

### Asosiy imkoniyatlar

| Modul | Tavsif |
|-------|---------|
| **AHP (Analitik Ierarxiya Jarayoni)** | Juft solishtirish matritsasi, izchillik koeffitsienti hisobi |
| **TOPSIS** | Ideal yechimga yaqinlik koeffitsienti hisoblash |
| **AHP + TOPSIS kombinatsiyasi** | AHP og'irliklari bilan TOPSIS reyting |
| **Mezonlar boshqaruvi** | 6 ta asosiy mezon: samaradorlik, shaffoflik, ishtirok, javobgarlik, qonuniylik, tezkorlik |
| **Muqobillar (holatlar)** | Mahalliy (local) va xorijiy (foreign) holatlarni kiritish va baholash |
| **Solishtirma tahlil** | Radar diagramma, ustunli diagramma, gap tahlil jadvali |
| **Workflow** | Qoralama → Jarayonda → Ekspert ko'rib chiqmoqda → Tasdiqlangan/Rad etilgan |
| **3 til** | O'zbek, Rus, Ingliz |
| **3 rol** | Admin, Ekspert, Ko'ruvchi |
| **Hisobotlar** | PDF va Excel eksport |

---

## O'rnatish

### Talablar
- PHP >= 8.2
- Composer
- MySQL 8.0+
- Node.js (optional, for assets)

### 1. Loyihani klonlash
```bash
git clone https://github.com/sizning-repo/qaror-tizimi.git
cd qaror-tizimi
```

### 2. Dependencies o'rnatish
```bash
composer install
```

### 3. Environment sozlash
```bash
cp .env.example .env
php artisan key:generate
```

`.env` faylda ma'lumotlar bazasini sozlang:
```env
APP_NAME="Qaror Tizimi"
APP_LOCALE=uz
APP_FALLBACK_LOCALE=uz

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=qaror_tizimi
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Ma'lumotlar bazasini yaratish
```bash
mysql -u root -p -e "CREATE DATABASE qaror_tizimi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 5. Migratsiya va seeder
```bash
php artisan migrate --seed
```

### 6. Storage link
```bash
php artisan storage:link
```

### 7. Serverni ishga tushirish
```bash
php artisan serve
```

Brauzerda oching: `http://localhost:8000`

---

## Demo foydalanuvchilar

| Rol | Email | Parol |
|-----|-------|-------|
| Admin | admin@qaror.uz | password |
| Ekspert | expert@qaror.uz | password |
| Ko'ruvchi | viewer@qaror.uz | password |

---

## Middleware ro'yxatga olish (bootstrap/app.php)

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'role'       => \App\Http\Middleware\RoleMiddleware::class,
        'set.locale' => \App\Http\Middleware\SetLocale::class,
    ]);
})
```

---

## Foydalanish yo'riqnomasi

### 1-qadam: Mezonlarni sozlash
- `Mezonlar` bo'limiga o'ting
- Har bir mezon uchun nom (3 tilda), kategoriya va tur (benefit/cost) kiriting

### 2-qadam: Muqobillarni qo'shish
- `Muqobillar` bo'limiga o'ting
- Mahalliy va xorijiy holatlarni kiriting
- Har bir mezon bo'yicha 0-10 ball bering

### 3-qadam: Qaror sessiyasi yaratish
- `Qarorlar` → `Yangi qo'shish`
- Metod tanlang (AHP / TOPSIS / Kombinlashgan)
- Taqqoslash uchun muqobillarni tanlang

### 4-qadam: AHP matritsasini to'ldirish
- Juft solishtirish matritsasini to'ldiring (Saati shkalasi: 1-9)
- `AHP hisoblash` tugmasini bosing
- Izchillik koeffitsienti CR < 0.10 bo'lishi kerak

### 5-qadam: TOPSIS hisoblash
- `TOPSIS hisoblash` tugmasini bosing
- Reyting natijalari avtomatik hisoblanadi

### 6-qadam: Tasdiqlash
- Admin `Ekspert ko'rib chiqmoqda` holatidagi sessiyalarni tasdiqlashi mumkin
- Tasdiqlangandan so'ng PDF/Excel hisoboti yuklab olish mumkin

---

## Loyiha tuzilishi

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── CoreControllers.php          # Auth, Dashboard, Locale
│   │   ├── CriteriaAlternativeControllers.php
│   │   ├── DecisionSessionController.php
│   │   └── ReportUserControllers.php
│   └── Middleware/
│       ├── RoleMiddleware.php
│       └── SetLocale.php
├── Models/
│   ├── User.php
│   ├── Criteria.php
│   ├── Alternative.php
│   ├── AlternativeScore.php
│   ├── DecisionSession.php
│   ├── WorkflowLog.php
│   └── (SessionAlternative pivot)
└── Services/
    ├── AhpService.php        # AHP algoritmi
    ├── TopsisService.php     # TOPSIS algoritmi
    └── ComparisonService.php # Taqqoslash hisobotlari

database/
├── migrations/               # 3 ta asosiy migration
└── seeders/DatabaseSeeder.php

resources/
├── views/
│   ├── layouts/app.blade.php
│   ├── auth/login.blade.php
│   ├── dashboard/index.blade.php
│   └── decisions/show.blade.php
└── lang/
    ├── uz/messages.php
    ├── ru/messages.php
    └── en/messages.php
```

---

## AHP Saati shkalasi

| Qiymat | Ma'no |
|--------|-------|
| 1 | Teng ahamiyatli |
| 3 | Biroz ustun |
| 5 | Aniq ustun |
| 7 | Juda ustun |
| 9 | Mutlaqo ustun |
| 2,4,6,8 | Oraliq qiymatlar |

**Izchillik koeffitsienti (CR):** CR < 0.10 bo'lsa matritsa izchil hisoblanadi.

---

## Texnologiyalar

- **Backend:** PHP 8.2, Laravel 11
- **Frontend:** Bootstrap 5, Chart.js 4, Bootstrap Icons, Alpine.js
- **Ma'lumotlar bazasi:** MySQL 8
- **Algoritmlar:** AHP (Saati, 1980), TOPSIS (Hwang & Yoon, 1981)
- **Eksport:** barryvdh/laravel-dompdf, maatwebsite/excel

---

## Litsenziya

MIT License — O'quv va ilmiy maqsadlarda foydalanish uchun erkin.
