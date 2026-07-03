# ТЗ для Blade-шаблонов

**Задача:** Накатить HTML-каркас Blade-шаблонов. CSS и JS не нужны — этим займётся второй фронтендер. Формы должны отправлять данные, кнопки вести по ссылкам, таблицы показывать переданные переменные.

---

## Общие правила для всех форм

- Каждый `<form>` → `@csrf`
- PUT/PATCH/DELETE → `@method('PUT')` / `@method('DELETE')`
- Значения полей → `value="{{ old('field') }}"`, ошибки валидации → `$errors->get('field')`
- Flash-сообщения → `session('success')` / `session('error')`
- URL только через `route('name')`, без хардкода
- Роли: `auth()->user()->role === 'ROLE_ADMIN'`

---

## 1. Логин

**Файл:** `auth.login` (уже есть, проверить)

**Форма:** POST `{{ route('login') }}`
- `name="email"` type email — поле входа (аутентификация по email)
- `name="password"` type password
- `name="remember"` checkbox — запомнить меня
- Ссылка `{{ route('password.request') }}` — забыли пароль

Регистрация отключена. `/register` — 404. Юзеров создаёт только админ через `/main/users/create`.

---

## 2. Дашборд

**Файл:** `dashboard` (заменить заглушку)

Показать ссылки:
- Для user → `{{ route('client.index') }}`
- Для admin → `{{ route('requests.index') }}`

---

## 3. Client (пользователь)

### 3.1. `client.index` — Мои заявки

**Переменные:** `$addresses`, `$requests`

- Кнопка «Новая заявка» → `{{ route('client.create') }}`
- Таблица: ID, Адрес, Дата, Время, Вид работы, Статус, Создана
- Данные из `$requests`. Если `$addresses` пуст — текст «Нет доступных адресов»

### 3.2. `client.create` — Форма заявки (user)

**Файл:** `client.create.index`
**Переменные:** `$addresses`

**Форма:** POST `{{ route('client.store') }}`

| label | name | Тип |
|-------|------|------|
| Адрес | `address_id` | select — options из `$addresses` |
| Парадная | `entrance` | input number |
| Дата | `date` | input date |
| Время | `time` | select — 09:00..17:00 |
| ФИО | `employee_name` | input text |
| Вид работы | `work_type` | select — опции: `cleaning`, `repair`, `installation`, `new_construction`, `subscriber_connection` |
| Аварийная | `is_emergency` | checkbox value=1 |
| № проекта | `project_number` | input text |
| Квартира | `apartment` | input text |

---

## 4. Admin (`/main/...`)

### 4.1. `request.index` — Все заявки

**Переменные:** `$companyRequests`

- Кнопка «Новая заявка» → `{{ route('requests.create') }}`
- Таблица: ID, Компания, Адрес, Парадная, Дата, Время, ФИО, Вид работы, Статус
- Кнопка «Редактировать» → `{{ route('requests.edit', $r) }}`
- Кнопка «Удалить» → форма DELETE `{{ route('requests.destroy', $r) }}`
- Выпадашка смены статуса (если статус `new`): `completed`, `cancelled` — форма PATCH с полем `status`
- `{{ $companyRequests->links() }}` — пагинация

### 4.2. `request.create` — Создание заявки (admin)

**Переменные:** `$companies`, `$addresses`

**Форма:** POST `{{ route('requests.store') }}`
Поля как в client.create + поле:

| label | name | Тип |
|-------|------|------|
| Компания | `company_id` | select из `$companies` |

### 4.3. `request.edit` — Редактирование заявки

**Переменные:** `$companyRequest`

**Форма:** POST `{{ route('requests.update', $companyRequest) }}` + `@method('PUT')`
Поля те же, значения: `value="{{ old('field', $companyRequest->field) }}"`

### 4.4. `request.show` — Просмотр заявки

**Переменные:** `$companyRequest`
Просто вывести поля.

---

## 5. Адреса (`/main/addresses`)

### 5.1. `address.index`

**Переменные:** `$companyAddresses`

- Таблица: ID, Адрес, Компания, Создан
- «Добавить адрес» → `{{ route('addresses.create') }}`
- «Редактировать» → `{{ route('addresses.edit', $a) }}`
- «Удалить» → DELETE `{{ route('addresses.destroy', $a) }}`
- `{{ $companyAddresses->links() }}`

### 5.2. `address.create`

**Переменные:** `$companies`

**Форма:** POST `{{ route('addresses.store') }}`
- `company_id` — select из `$companies`
- `address` — input text

### 5.3. `address.edit`

**Переменные:** `$companyAddress`, `$companies`

**Форма:** POST `{{ route('addresses.update', $companyAddress) }}` + `@method('PUT')`
- `company_id` — select, предвыбран. `company_id` теперь nullable — адрес можно оставить без компании
- `address` — text, предзаполнен

### 5.4. `address.import` — Импорт адресов из Excel

**Форма:** POST `{{ route('addresses.import') }}`, `enctype="multipart/form-data"`
- `file` — input file, только `.xlsx` / `.xls`

После импорта — редирект на `addresses.index` с flash:
- `session('success')` — 'Address import successfully.'
- `session('added')` — количество добавленных адресов
- `session('skipped')` — количество пропущенных (дубликатов)

Показать результат: «Импортировано: X, Пропущено (дубликаты): Y»

---

## 6. Пользователи (`/main/users`) — только админ

### 6.1. `users.index`

**Переменные:** `$User`

- Таблица: ID, Логин, Email, Роль
- «Создать» → `{{ route('users.create') }}`
- «Редактировать» → `{{ route('users.edit', $u) }}`
- «Удалить» → DELETE `{{ route('users.destroy', $u) }}`
- `{{ $User->links() }}`

### 6.2. `users.create`

**Форма:** POST `{{ route('users.store') }}`
- `login` — text
- `email` — email
- `password` — password
- `role` — select: `ROLE_USER`, `ROLE_ADMIN`

### 6.3. `users.edit`

**Форма:** POST `{{ route('users.update', $user) }}` + `@method('PUT')`
- `login`, `email`, `password` (оставить пустым — не менять), `role`

---

## 7. Регистрация

**Файл:** `auth.register` (существует, но не используется)
Регистрация отключена. Роут `/register` недоступен. Файл можно не трогать.

---

## 8. Профиль (уже есть)

**Файл:** `profile.edit`
- Смена логина/email
- Смена пароля
- Удаление аккаунта

Всё уже реализовано Breeze, трогать не надо.

---

## Приоритеты файлов

| Приоритет | Файлы |
|-----------|-------|
| CRITICAL | `dashboard`, `client/index`, `client/create/index` |
| HIGH | `request/index`, `request/create`, `request/edit` |
| MEDIUM | `address/index`, `address/create`, `address/edit`, `address/import` |
| LOW | `users/index`, `users/create`, `users/edit` |
