<?php
declare(strict_types=1);
namespace NumberFilter;

class NumberFilter {
    private array $numbers = [];
    
    public function addNumber($num): void {
        $this->numbers[] = $num;
    }
    
    public function getEven(): array {
        return array_values(array_filter($this->numbers, function($num): bool {
            return $num % 2 == 0;
        }));
    }
    
    public function getOdd(): array {
        return array_values(array_filter($this->numbers, function($num): bool {
            return $num % 2 != 0;
        }));
    }
    
    public function getGreaterThan($value): array {
        return array_values(array_filter($this->numbers, function($num) use ($value): bool {
            return $num > $value;
        }));
    }
    
    public function getAll(): array {
        return $this->numbers;
    }
    
    public function clear(): void {
        $this->numbers = [];
    }
}