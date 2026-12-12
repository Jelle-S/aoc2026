<?php

namespace Jelle_S\AOC\AOC2026\Day07;

class Mirrored implements Given
{
  public function __construct(
    protected string $point,
    protected array $data
  ) {
  }

  public function getPoint(): string {
    return $this->point;
  }

  public function getType(): string {
    return 'mirrored';
  }

  public function getData(): array {
    return $this->data;
  }

  public function __toString(): string {
    return $this->point . '=' . $this->getType() . '|' . implode(',', $this->data);
  }


  public function equals(Given $other) {
    if (!$other instanceof Mirrored) {
      return false;
    }

    return $this->getData() === $other->getData() && $this->getPoint() === $other->getPoint();
  }

  public function reverse(): array {
    return [];
  }

  public function extractEqualPoints(Given $other): array
  {
    return [];
  }

  public function resolve(array $knowns): array {
    [$a, $b] = $this->getData();
    [$x1, $y1] = $knowns[$a];
    [$x2, $y2] = $knowns[$b];
    $dx = abs($x1 - $x2);
    $dy = abs($y1 - $y2);
    return [
      $x1 > $x2 ? $x1 - (2  * $dx) : $x1 + (2 * $dx),
      $y1 > $y2 ? $y1 - (2  * $dy) : $y1 + (2 * $dy),
    ];
  }

}
