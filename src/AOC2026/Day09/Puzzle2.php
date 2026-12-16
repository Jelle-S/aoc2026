<?php

namespace Jelle_S\AOC\AOC2026\Day09;

class Puzzle2 extends Puzzle1 {

  public function solve() {
    $result = 0;

    $grid = $this->fillUnknowns(array_map('str_split', explode("\n", trim(file_get_contents($this->input)))));

    $path = $this->longestCycle($grid)->toArray();
    $length = count($path);

    for ($i = 0; $i < $length; $i++) {
      [$row, $col] = $path[$i];
      if ($grid[$row][$col] === '.') {
        $prev = $i - 1;
        $prev = $prev < 0 ? $length - 1 : $prev;
        $next = $i + 1;
        $next = $next >= $length ? 0 : $next;
        $pd = [$path[$prev][0] - $row, $path[$prev][1] - $col];
        $nd = [$path[$next][0] - $row, $path[$next][1] - $col];

        $neighbourKeys = $this->deltasAsString([$pd, $nd]);

        switch ($neighbourKeys) {
          case $this->deltasAsString([Neighbour::TOP->getDeltas(), Neighbour::RIGHT->getDeltas()]):
            $grid[$row][$col] = 'L';
            break;
          case $this->deltasAsString([Neighbour::RIGHT->getDeltas(), Neighbour::BOTTOM->getDeltas()]):
            $grid[$row][$col] = 'F';
            break;
          case $this->deltasAsString([Neighbour::BOTTOM->getDeltas(), Neighbour::LEFT->getDeltas()]):
            $grid[$row][$col] = '7';
            break;
          case $this->deltasAsString([Neighbour::TOP->getDeltas(), Neighbour::LEFT->getDeltas()]):
            $grid[$row][$col] = 'J';
            break;
          case $this->deltasAsString([Neighbour::TOP->getDeltas(), Neighbour::BOTTOM->getDeltas()]):
            $grid[$row][$col] = '|';
            break;
          case $this->deltasAsString([Neighbour::RIGHT->getDeltas(), Neighbour::LEFT->getDeltas()]):
            $grid[$row][$col] = '-';
            break;
        }
      }
    }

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

  protected function longestCycle($grid): \Ds\Set {
    $longest = new \Ds\Set();
    $gridlen = strlen(str_replace('#', '', implode('', array_map(fn ($v) => implode('', $v), $grid))));
    foreach ($grid as $row => $cols) {
      foreach ($cols as $col => $item) {
        if ($item === '#') {
          continue;
        }
        $visited = new \Ds\Set([[$row, $col]]);
        $this->dfs($grid, [$row, $col], [$row, $col], $visited, $longest, $gridlen);
        // Since a full closed loop should contain all non-# cells, it can start anywhere, so
        // we can stop at the first found loop.
        return $longest;
      }
    }

    return $longest;
  }

  protected function dfs($grid, $start, $current, \Ds\Set &$visited, \Ds\Set &$longest, int $max) {
    [$row, $col] = $current;
    foreach ($this->getTraversableNeighbours($row, $col, $grid) as $neighbour) {
      [$dr, $dc] = $neighbour->getDeltas();
      [$nr, $nc] = [$row + $dr, $col + $dc];

      // We're trying to find a closed loop, loops can start from anywhere, so a loop
      // with length N would be found N times. Therefore, only find the loop once by
      // it's left top most item as start position.
      if ($nr < $start[0] || ($nr === $start[0] && $nc < $start[1])) {
        continue;
      }

      if ([$nr, $nc] === $start) {
        if ($visited->count() === $max) {
          $longest = $visited->copy();
          return;
        }
        continue;
      }

      if (!$visited->contains([$nr, $nc])) {
        $visited->add([$nr, $nc]);

        $this->dfs($grid, $start, [$nr, $nc], $visited, $longest, $max);
        if ($longest->count() === $max) {
          return;
        }
        $visited->remove([$nr, $nc]);
      }
    }
  }

  protected function deltasAsString(array $deltas): string {
    $strings = array_map(fn ($v) => implode(',', $v), $deltas);
    sort($strings);
    return implode('|', $strings);
  }
}
