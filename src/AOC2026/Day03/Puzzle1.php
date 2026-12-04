<?php

namespace Jelle_S\AOC\AOC2026\Day03;

use Jelle_S\AOC\Contracts\PuzzleInterface;

class Puzzle1 implements PuzzleInterface {

  public function __construct(protected string $input, protected array $grid = []) {
  }

  public function solve() {
    $result = 0;

    $h = fopen($this->input, 'r');
    $grid = $this->grid;

    while (($line = fgets($h)) !== false) {
      $line = trim($line);
      $grid[] = str_split($line);
    }
    fclose($h);

    $squares = $this->getSquares($grid);
    $result = count($squares);

    return $result;
  }

  protected function getSquares(array $grid): array {
    $squares = [];
    foreach ($grid as $row => $cols) {
      foreach ($cols as $col => $item) {
        if ($item !== '#') {
          continue;
        }
        $squares += $this->getSquaresFromTopLeftCorner($row, $col, $grid);
      }
    }

    return $squares;
  }

  protected function getSquaresFromTopLeftCorner(int $row, int $col, array $grid) : array {
    $squares = [];
    $maxRow = count($grid) - 1;
    $maxCol = count($grid[0]) - 1;

    for ($i = $row + 1; $i <= $maxRow; $i++) {
      $delta = $i - $row;
      if ($col + $delta > $maxCol) {
        break;
      }
      $corners = [
        [$row, $col],
        [$row + $delta, $col],
        [$row + $delta, $col + $delta],
        [$row, $col + $delta],
      ];
      foreach ($corners as $corner) {
        if ($grid[$corner[0]][$corner[1]] !== '#') {
          continue 2;
        }
      }
      $squares[$row . ',' . $col . ':' . $delta] = true;
    }

    return $squares;
  }
}