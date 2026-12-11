# Travel Insurance Price API

## Эндпоинт

`POST /api/v1/travel-insurance/price`

Тело запроса (`application/json`):

```json
{
  "insuranceSum": 30000,
  "startDate": "2025-10-01",
  "endDate": "2025-10-03",
  "currency": "EUR"
}
```

| Поле         | Тип    | Описание                                          |
| ------------ | ------ | ------------------------------------------------- |
| insuranceSum | int    | Страховая сумма. Сейчас 30000 или 50000.           |
| startDate    | string | Дата начала поездки, `Y-m-d`, включительно.        |
| endDate      | string | Дата окончания поездки, `Y-m-d`, включительно.     |
| currency     | string | Код валюты из трёх букв. Сейчас `EUR` или `USD`.    |

Ответ (`application/json`):

```json
{
  "totalCostInCurrency": 1.8,
  "totalCostInRubles": 144.0,
  "tripDays": 3,
  "dayCoefficient": 0.6,
  "currencyRate": 80.0,
  "insuranceSum": 30000
}
```

Денежные суммы округляются до двух знаков, курс валюты — до четырёх.

Ошибки имеют единый формат JSON. Некорректные входные данные возвращают
статус 4xx, а сбой получения курса валют — статус 5xx:

```json
{ "error": "Insurance sum 10000 is not supported." }
```

## Формула расчёта

```
стоимость в валюте = коэффициент дня * количество дней
стоимость в рублях = стоимость в валюте * курс валюты
```

Коэффициент дня зависит от страховой суммы (30000 -> 0.6, 50000 -> 0.8, настраивается в services.yaml).
Количество дней считается включительно, поэтому поездка на один день
допустима (дата начала равна дате окончания). Курс валюты — курс ЦБ РФ
на текущий день.

## Документация (Swagger)

Сгенерированная OpenAPI-документация доступна в Swagger UI:

- `GET /api/doc` — интерактивный Swagger UI
- `GET /api/doc.json` — спецификация в формате JSON


## Зависимости

| Пакет | Зачем |
| --- | --- |
| `symfony/validator` | Описывает ограничения DTO запроса на границе HTTP. |
| `symfony/serializer` | Преобразует JSON-тело в DTO через `#[MapRequestPayload]`. |
| `symfony/property-access`, `symfony/property-info`, `symfony/type-info` | Нужны сериализатору, чтобы создавать типизированные DTO из JSON. |
| `symfony/http-client` | Получает курс ЦБ; его `MockHttpClient` используется в тестах провайдера. |
| `symfony/clock` | `ClockInterface` делает «сегодняшний день» подменяемым и тестируемым. |
| `nelmio/api-doc-bundle` | Генерирует OpenAPI-документацию и Swagger UI для просмотра методов. |
| `symfony/twig-bundle`, `symfony/asset` | Рендерят Swagger UI и отдают его статические ресурсы. |
| `friendsofphp/php-cs-fixer` | Автоматически следит за PSR-12 и `declare(strict_types=1)`. |
| `phpstan/phpstan`, `phpstan/phpstan-symfony` | Статический анализ на высоком уровне, с учётом контейнера. |
| `phpunit/phpunit`, `symfony/test-pack` | Юнит- и функциональные тесты. |


## Дополнительно
Так же была добвлена простая форма на Twig для проверки корректности работоспособнисти. Форма открывается на главной после запуска проекта. 
