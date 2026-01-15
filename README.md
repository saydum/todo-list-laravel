# To-Do List API (Laravel)

## Стек технологий
- PHP 8.4+
- Laravel
- SQLite
- REST API
- PHP Enum
- FormRequest Validation

## Установка проекта
```bash
git clone <repo>
cd <repo>

composer install
cp .env.example .env

php artisa key:generate

php artisan migrate

composer run dev
```

## REST API (Запросы можно выполнить из файла ./request.http)
---
Получить список задач: **GET** `/tasks`
```
GET http://127.0.0.1:8000/api/tasks
```
---
Получить одну задачу: **GET** `/tasks/{id}`
```
GET http://127.0.0.1:8000/api/tasks/1
```
---
Создать задачу: **POST** `/tasks`
```
POST http://127.0.0.1:8000/api/tasks
```
```json
{
  "title": "Новая задача",
  "description": "Описание задачи",
  "status": "pending"
}
```
---

Обновить задачу: **PUT** `/tasks/{id}`
```
PUT http://127.0.0.1:8000/api/tasks/1
```
```json
{
    "title": "Обновлённая задача",
    "description": "Новое описание",
    "status": "processing"
}
```
---

Удалить задачу: **DELETE** `/tasks/{id}`
```
DELETE http://127.0.0.1:8000/api/tasks/1
```




