<?php

namespace Jelle_S\AOC\AOC2026\Day07;

class From implements Given
{
  public function __construct(
    protected string $point,
    protected array $data
  ) {
    [$dx, $dy] = array_map('intval', [$data[0], $data[1]]);
    $this->data = [$dx, $dy, $data[2]];
  }

  public function getPoint(): string {
    return $this->point;
  }
  public function getType(): string {
    return 'from';
  }

  public function getData(): array {
    return $this->data;
  }

  public function __toString(): string {
    return $this->point . '=' . $this->getType() . '|' . implode(',', $this->data);
  }


  public function equals(Given $other) {
    if (!$other instanceof From) {
      return false;
    }

    return ($this->getPoint() === $other->getPoint() || $this->getData()[2] === $other->getData()[2])
      && $this->getData()[0] === $other->getData()[0] && $this->getData()[1] === $other->getData()[1];
  }

  public function reverse(): array {
    return [
      new From($this->getData()[2], [-$this->getData()[0], -$this->getData()[1], $this->getPoint()]),
    ];
  }

  public function extractEqualPoints(Given $other): array {
    if (!$this->equals($other)) {
      return [];
    }

    return $this->getPoint() === $other->getPoint() ? [$this->getData()[2], $other->getData()[2]] : [$this->getPoint(), $other->getPoint()];
  }

  public function resolve(array $knowns): array {
    [$dx, $dy, $point] = $this->getData();
    [$x, $y] = $knowns[$point];

    return [$x + $dx, $y + $dy];
  }



}
