<?php

namespace Jelle_S\AOC\AOC2026\Day03;

use Override;

class Puzzle2 extends Puzzle1 {

  #[Override]
  protected function getSquaresFromTopLeftCorner(int $row, int $col, array $grid): array
  {
    $squares = [];
    $maxRow = count($grid) - 1;
    $maxCol = count($grid[0]) - 1;
    $maxWidth = $maxCol + $maxRow;

    for ($i = $row + 1; $i <= $maxWidth; $i++) {
      $delta = $i - $row;
      if ($col + $delta > $maxWidth) {
        break;
      }
      $squares += $this->getSquaresForWidth($row, $col, $delta, $grid);
    }

    return $squares;
  }

  protected function getSquaresForWidth(int $row, int $col, int $width, array $grid): array {
    $squares = [];
    for($i = $width; $i > 0; $i--) {
      $delta = $i;
      $offset = $width - $i;
      $corners = [
        [$row, $col],
        [$row + $delta, $col - $offset],
        [$row + $delta + $offset, $col + $delta - $offset],
        [$row + $offset, $col + $delta],
      ];

      foreach ($corners as $corner) {
        if (($grid[$corner[0]][$corner[1]] ?? '.') !== '#') {
          continue 2;
        }
      }
      $squares[$row . ',' . $col . ':' . $delta . ',' . $offset] = true;
    }
    
    return $squares;
  }
}