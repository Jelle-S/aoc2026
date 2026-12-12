<?php

namespace Jelle_S\AOC\AOC2026\Day07;

use Jelle_S\AOC\Contracts\PuzzleInterface;

class Puzzle1 implements PuzzleInterface {

  public function __construct(protected string $input) {
  }

  public function solve() {
    $result = 0;

    $matches = [];
    preg_match_all('/([A-Z]+)\s(.*)/', trim(file_get_contents($this->input)), $matches);
    $givens = array_combine($matches[1], $matches[2]);

    $result = implode(',', $this->resolve('SHOVEL', $givens));

    return $result;
  }

  protected function resolve(string $item, array &$givens) {
    if (is_array($givens[$item])) {
      return $givens[$item];
    }
    $matches = [];
    if (preg_match('/is at (\d+),(\d+)/', $givens[$item], $matches)) {
      $givens[$item] =  array_map('intval', [$matches[1], $matches[2]]);
      return $givens[$item];
    }

    if (preg_match('/is ((\+|\-)(\d+)),((\+|\-)(\d+)) from ([A-Z]+)/', $givens[$item], $matches)) {
      [$dx, $dy] = array_map('intval', [$matches[1], $matches[4]]);
      [$x, $y] = $this->resolve($matches[7], $givens);

      $givens[$item] = [$x + $dx, $y + $dy];
      return $givens[$item];
    }

    if (preg_match('/is between ([A-Z]+) and ([A-Z]+)/', $givens[$item], $matches)) {

      [$x1, $y1] = $this->resolve($matches[1], $givens);
      [$x2, $y2] = $this->resolve($matches[2], $givens);

      $givens[$item] = [min($x1, $x2) + (abs($x1 - $x2) / 2), min($y1, $y2) + (abs($y1 - $y2) / 2)];
      return $givens[$item];
    }

    throw new \InvalidArgumentException("No matching instructions for $item: " . print_r($givens, true));
  }
}
