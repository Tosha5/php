# danil/chocolate-factory

Библиотека для шоколадной фабрики: заказ сладости, её приготовление и нарезка.

## Состав

- `ChocolateFactory` (абстрактный) — `orderSnack(string $type)` создаёт сладость через `createSnack()`, затем вызывает `prepare()` и `cut()`.
- `Snack` (абстрактный) — поля `name`, `chocolate`, `toppings`; методы `prepare()` и `cut()`.

Конкретные сладости и фабрики реализуются в проекте-потребителе.

## Установка

```bash
composer require danil/chocolate-factory
```

## Разработка

```bash
composer install
composer phpstan   # статический анализ (PHPStan)
composer cs        # проверка стиля (PHP_CodeSniffer, PSR-12)
composer cs-fix    # автоисправление стиля
```
