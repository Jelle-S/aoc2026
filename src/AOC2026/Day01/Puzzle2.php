<?php

namespace Jelle_S\AOC\AOC2026\Day01;

class Puzzle2 extends Puzzle1 {

    public function solve() {
      $result = 0;

      $ids = array_count_values(array_map('intval', explode("\n", trim(file_get_contents($this->input)))));

      asort($ids);

      return array_product(array_keys(array_slice($ids, 0, 3, true)));
    }
}
