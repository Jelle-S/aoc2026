<?php

namespace Jelle_S\AOC\AOC2026\Day02;

use Jelle_S\AOC\Contracts\PuzzleInterface;

class Puzzle1 implements PuzzleInterface {

  public function __construct(protected string $input) {
  }

  public function solve() {
    return $this->getDistance(str_split(trim(file_get_contents($this->input))));

  }

  protected function getDistance(array $movements): int {
      $result = 0;
      $positions = array_flip(str_split('roygbv'));

      $current = $positions['r'];

      foreach($movements as $m) {
        $delta = $positions[$m] - $current;
        $result += $delta > 0 ? $delta : (6 + $delta);
        $current = $positions[$m];
      }

      return $result;

  }
}
