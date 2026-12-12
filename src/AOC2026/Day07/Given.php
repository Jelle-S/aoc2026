<?php

namespace Jelle_S\AOC\AOC2026\Day07;

interface Given {

  public function getPoint(): string;

  public function getType(): string;

  public function getData(): array;

  public function __toString(): string;

  public function equals(Given $other);

  public function reverse(): array;

  public function extractEqualPoints(Given $other): array;

  public function resolve(array $knowns): array;
}
