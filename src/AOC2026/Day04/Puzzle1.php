<?php

namespace Jelle_S\AOC\AOC2026\Day04;

use Jelle_S\AOC\Contracts\PuzzleInterface;

class Puzzle1 implements PuzzleInterface {

  public function __construct(protected string $input) {
  }

  public function solve() {
    $result = 0;

    $h = fopen($this->input, 'r');

    while (($line = fgets($h)) !== false) {
      $line = trim($line);
      $result += $this->getRepetitionLength($line);
    }
    fclose($h);

    return $result;
  }

  protected function getRepetitionLength(string $line): int {
    $parts = array_filter(str_split($line), fn ($v) => $v !== '?');
    if (!$parts || count(array_unique($parts)) === 1) {
      return 1;
    }

    for ($i = 2; $i <= strlen($line); $i++) {
      $repetition = [];
      for ($j = 0; $j <= strlen($line); $j++) {
        if (!isset($parts[$j])) {
          continue;
        }
        $r = $j % $i;
        if (isset($repetition[$r]) && $repetition[$r] !== $parts[$j]) {
          continue 2;
        }
        $repetition[$r] = $parts[$j];
      }
      return $i;
    }

    return strlen($line);
  }
}