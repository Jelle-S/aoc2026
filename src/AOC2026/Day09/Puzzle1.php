<?php

namespace Jelle_S\AOC\AOC2026\Day09;

use Jelle_S\AOC\Contracts\PuzzleInterface;

class Puzzle1 implements PuzzleInterface {

  public function __construct(protected string $input) {
  }

  public function solve() {
    $result = 0;

    $grid = $this->fillUnknowns(array_map('str_split', explode("\n", trim(file_get_contents($this->input)))));

    $costs = [
      '|' => 2,
      '-' => 3,
      'F' => 5,
      '7' => 7,
      'L' => 11,
      'J' => 13,
    ];

    foreach ($grid as $row => $cols) {
      foreach ($cols as $col => $item) {
        $factor = 1 + $row + (1000 * $col);
        $result += ($costs[$item] ?? 0 ) * $factor;
      }
    }

    return $result;
  }

  protected function fillUnknowns(array $grid): array {
    do {
      $changed = false;

      foreach ($grid as $row => $cols) {
        foreach ($cols as $col => $item) {
          if ($item === '.' && $newVal = $this->getValueForCell($row, $col, $grid)) {
            $grid[$row][$col] = $newVal;
            $changed = true;
          }
        }
      }
    } while ($changed);

    return $grid;
  }

  protected function getValueForCell(int $row, int $col, array $grid): string|bool {
    $neighbours = $this->getTraversableNeighbours($row, $col, $grid);

    $fixedNeighbours = array_values(array_filter($neighbours, function (Neighbour $n) use ($row, $col, $grid): bool {
      [$dr, $dc] = $n->getDeltas();
      [$nr, $nc] = [$row + $dr, $col + $dc];
      return ($grid[$nr][$nc] ?? '#') !== '.';
    }));

    if (count($neighbours) === 2 || count($fixedNeighbours)) {
      return match (count($neighbours) === 2 ? $neighbours : $fixedNeighbours) {
        [Neighbour::TOP, Neighbour::RIGHT] => 'L',
        [Neighbour::RIGHT, Neighbour::BOTTOM] => 'F',
        [Neighbour::BOTTOM, Neighbour::LEFT] => '7',
        [Neighbour::TOP, Neighbour::LEFT] => 'J',
        [Neighbour::TOP, Neighbour::BOTTOM] => '|',
        [Neighbour::RIGHT, Neighbour::LEFT] => '-',
        default => false,
      };
    }

    return false;
  }

  /**
   * @return array<Neighbour>
   */
  protected function getTraversableNeighbours(int $row, int $col, array $grid): array {
    if ($grid[$row][$col] === '#') {
      return [];
    }
    return array_values(array_filter(
      [
        Neighbour::TOP,
        Neighbour::RIGHT,
        Neighbour::BOTTOM,
        Neighbour::LEFT,
      ],
      function (Neighbour $n) use ($row, $col, $grid): bool {
        [$dr, $dc] = $n->getDeltas();
        [$nr, $nc] = [$row + $dr, $col + $dc];
        $item = $grid[$nr][$nc] ?? '#';
        $current = $grid[$row][$col];

        return match($n) {
          Neighbour::TOP => str_contains('7F|.', $item) && str_contains('LJ|.', $current),
          Neighbour::RIGHT => str_contains('7J-.', $item) && str_contains('LF-.', $current),
          Neighbour::BOTTOM => str_contains('LJ|.', $item) && str_contains('7F|.', $current),
          Neighbour::LEFT => str_contains('LF-.', $item) && str_contains('7J-.', $current),
        };
      }
    ));
  }

  protected function printGrid(array $grid) {
    print implode("\n", array_map(fn ($v) => implode('', $v), $grid)) . "\n";
  }
}
