<?php

declare(strict_types=1);

namespace Danil\ChocolateFactory;

/**
 * Базовый класс сладости.
 */
abstract class Snack
{
    /**
     * @param string       $name     Название сладости
     * @param string       $chocolate Название шоколада
     * @param list<string> $toppings Список начинок
     */
    public function __construct(
        protected string $name,
        protected string $chocolate,
        protected array $toppings = [],
    ) {
    }

    /**
     * Выводит этапы приготовления сладости.
     */
    public function prepare(): void
    {
        echo 'Началась создание snack-а ' . $this->name . PHP_EOL;
        echo 'Добавляется шоколад ' . $this->chocolate . PHP_EOL;
        echo 'Добавлены начинок: ' . implode(', ', $this->toppings) . PHP_EOL;
    }

    /**
     * Выводит инструкцию по нарезке сладости.
     */
    public function cut(): void
    {
        echo sprintf(
            'Snack "%s" нужно резать по вертикали: %s',
            $this->name,
            $this->getCutShape(),
        ) . PHP_EOL;
    }

    /**
     * Возвращает описание формы нарезки (кусочками, кубиками, плитками и т.д.).
     */
    abstract protected function getCutShape(): string;
}
