<?php

declare(strict_types=1);

namespace Danil\ChocolateFactory;

/**
 * Базовый класс шоколадной фабрики.
 */
abstract class ChocolateFactory
{
    /**
     * Оформляет заказ: создаёт сладость, готовит её и нарезает.
     */
    public function orderSnack(string $type): Snack
    {
        $snack = $this->createSnack($type);
        $snack->prepare();
        $snack->cut();

        return $snack;
    }

    /**
     * Создаёт сладость в зависимости от типа.
     */
    abstract protected function createSnack(string $type): Snack;
}
