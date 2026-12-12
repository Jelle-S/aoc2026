<?php

namespace Jelle_S\AOC\AOC2026\Day07;

class Between implements Given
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
    return 'between';
  }

  public function getData(): array {
    return $this->data;
  }

  public function __toString(): string {
    return $this->point . '=' . $this->getType() . '|' . implode(',', $this->data);
  }

  public function equals(Given $other) {
    if (!$other instanceof Between) {
      return false;
    }

    return $this->getData() === $other->getData()
     || ($this->getPoint() === $other->getPoint() && count(array_intersect($this->getData(), $other->getData())) > 0);
  }

  public function reverse(): array  {
    return [
      new Mirrored($this->getData()[1], [$this->getData()[0], $this->getPoint()]),
      new Mirrored($this->getData()[0], [$this->getData()[1], $this->getPoint()]),
    ];
  }

  public function extractEqualPoints(Given $other): array {
    if (!$this->equals($other) || ($this->getData() === $other->getData() && $this->getPoint() === $other->getPoint())) {
      return [];
    }

    if ($this->getData() === $other->getData()) {
      return [$this->getPoint(), $other->getPoint()];
    }

    return array_diff(array_merge($this->getData(), $other->getData()), array_intersect($this->getData(), $other->getData()));
  }

  public function resolve(array $knowns): array {
    [$a, $b] = $this->getData();

    [$x1, $y1] = $knowns[$a];
    [$x2, $y2] = $knowns[$b];

    return [min($x1, $x2) + (abs($x1 - $x2) / 2), min($y1, $y2) + (abs($y1 - $y2) / 2)];
  }


}
