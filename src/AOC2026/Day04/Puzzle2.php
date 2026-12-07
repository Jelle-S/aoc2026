<?php

namespace Jelle_S\AOC\AOC2026\Day04;

class Puzzle2 extends Puzzle1 {

  public function solve() {
    return $this->getRepetitionLength(str_replace("\n", '', file_get_contents($this->input)));
  }
}