<?php

namespace Jelle_S\AOC\AOC2026\Day01;

use Jelle_S\AOC\Contracts\PuzzleInterface;

class Puzzle1 implements PuzzleInterface {

  public function __construct(protected string $input) {
  }

  public function solve() {
    $result = 0;

    $ids = array_count_values(array_map('intval', explode("\n", file_get_contents($this->input))));

    arsort($ids);

    return array_product(array_keys(array_slice($ids, 0, 3, true)));
  }
}
