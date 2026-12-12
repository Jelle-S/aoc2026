<?php

namespace Jelle_S\AOC\AOC2026\Day07;

class At implements Given
{
  public function __construct(
    protected string $point,
    protected array $data
  ) {
    $this->data = array_map('intval', $data);
  }

  public function getPoint(): string {
    return $this->point;
  }
  public function getType(): string {
    return 'at';
  }

  public function getData(): array {
    return $this->data;
  }

  public function __toString(): string {
    return $this->point . '=' . $this->getType() . '|' . implode(',', $this->data);
  }


  public function equals(Given $other) {
    if (!$other instanceof At) {
      return false;
    }

    return $this->getData() === $other->getData();
  }

  public function reverse(): array  {
    return [];
  }

  public function extractEqualPoints(Given $other): array {
    if (!$this->equals($other)) {
      return [];
    }

    if ($this->getPoint() !== $other->getPoint()) {
      return [$this->getPoint(), $other->getPoint()];
    }
  }

  public function resolve(array $knowns): array {
    return $this->getData();
  }
}
