<?php

namespace Jelle_S\AOC\AOC2026\Day07;

use SplPriorityQueue;

class Puzzle2 extends Puzzle1 {

  public function solve() {
    $result = 0;

    $target = 'SHOVEL';

    $h = fopen($this->input, 'r');
    $matches = [];
    $givens = [];
    while (($line = fgets($h)) !== false) {
      $line = trim($line);
      if (!$line) continue;
      preg_match('/([A-Z]+)\s(.*)/', $line, $matches);
      $given = GivenFactory::create($matches[1], $matches[2]);
      $givens[] = $given;
      if ($reverse = $given->reverse()) {
        $givens = [...$givens, ...$reverse];
      }
    }
    fclose($h);


    $givens = $this->mergeEquals($givens, $target);
    $result = implode(',', $this->find($target, $givens));

    return $result;
  }

  protected function mergeEquals(array $givens, string $target) {
    return $givens;
  }

  protected function find(string $target, array $givens) {
  }
}
