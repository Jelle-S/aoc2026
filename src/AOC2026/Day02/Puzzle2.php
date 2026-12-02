<?php

namespace Jelle_S\AOC\AOC2026\Day02;

class Puzzle2 extends Puzzle1 {

  public function solve() {
      $movements = str_split(trim(file_get_contents($this->input)));

      $values = array_count_values($movements);
      $positions = array_flip(str_split('roygbv'));
      $movements = str_repeat('r', $values['r'] ?? 0)
        . str_repeat('v', $values['v'] ?? 0)
        . str_repeat('b', $values['b'] ?? 0)
        . str_repeat('g', $values['g'] ?? 0)
        . str_repeat('y', $values['y'] ?? 0)
        . str_repeat('o', $values['o'] ?? 0);

        return $this->getDistance(str_split($movements));

  }
}
