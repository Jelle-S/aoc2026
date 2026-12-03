<?php

namespace Jelle_S\AOC\AOC2026\Day03;

use Jelle_S\AOC\Contracts\PuzzleInterface;

class Puzzle1 implements PuzzleInterface {

  public function __construct(protected string $input) {
  }

  public function solve() {
    $result = 0;

    $h = fopen($this->input, 'r');
    $grid = [];

    while (($line = fgets($h)) !== false) {
      $line = trim($line);
      $grid[] = str_split($line);
    }
    fclose($h);

    $result = count($this->getSquares($grid));

    return $result;
  }

  protected function getSquares(array $grid) {
    $squares = [];
    foreach ($grid as $row => $cols) {
      foreach ($cols as $col => $item) {
        if ($item !== '#') {
          continue;
        }
        $squares += $this->getSquaresFromTopLeftCorner($row, $col, $grid);
      }
    }
  }

  protected function getSquaresFromTopLeftCorner($row, $col, $grid) : array {
    $squares = [];
    $maxRow = count($grid);
    $maxCol = count($grid[0]);

    // I'm gonna stop here because I'm not gonna write the rest of this code on my phone!
    // I've gotten this far tho!

    return $squares;
  }
}