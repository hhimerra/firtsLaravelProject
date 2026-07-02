# TODO

### Две модели на одну таблицу (User + CompanyUser)
→ Удали `app/Models/CompanyUser.php`. В контроллерах `User/*` замени все `CompanyUser` на `User`. `User` не трогай — он используется для списка компаний в других местах.

### User/StoreRequest валидирует не ту таблицу
→ Открой `app/Http/Requests/User/StoreRequest.php`, замени `unique:users` на `unique:company_users`.

### Request/EditController — параметр $request конфликтует с Request
→ Переименуй `CompanyRequest $request` → `$companyRequest` и `compact('request')` → `compact('companyRequest')`.

### User/CreateController ничего не создаёт
→ Либо допиши `view('users.create')`, либо удали контроллер и маршрут, если форма не нужна.

### Регистрация пишет name вместо login
→ В `RegisteredUserController` замени `name` на `login` в валидации, в `User::create()` и в шаблоне регистрации.

### Client роуты с большой буквы
→ В `routes/client.php` замени `'Client'` на `'client'`.

### app/actions/StoreAddressController.php — пустой файл
→ `rm app/actions/StoreAddressController.php` (и папку, если пустая).

### Status-контроллеры — пустые заглушки
→ `rm -r app/Http/Controllers/Status/`

### logger middleware подключен дважды
→ В `routes/user.php`, `address.php`, `requests.php` убери `logger::class` из middleware-группы — он уже глобально висит в `bootstrap/app.php`.

### EnsureTokenIsValid — мёртвая заглушка
→ `rm app/Http/Middleware/EnsureTokenIsValid.php`

### CompanyRequest каст 'time'
→ В `app/Models/CompanyRequest.php` удали `'time' => 'time'` из массива `$casts`.

### Address — путаница address/Address (регистр)
→ В `app/Models/CompanyAddress.php` замени `'Address'` на `'address'`. В миграции переименуй столбец `Address` → `address` (через `renameColumn` или новую миграцию).

### .env с паролем
→ Проверь что `.env` в `.gitignore`. В `.env.example` убери реальный пароль. Если закоммитил — `git rm --cached .env`.
