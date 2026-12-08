<?php

namespace Jelle_S\AOC\AOC2026\Day06;

use Ds\Map;
use Ds\Set;
use Jelle_S\AOC\Contracts\PuzzleInterface;

class Puzzle1 implements PuzzleInterface {

  public function __construct(protected string $input) {
  }

  public function solve() {
    $result = 0;

    $h = fopen($this->input, 'r');
    $graph = new Map();

    while (($line = fgets($h)) !== false) {
      $line = trim($line);
      if (!$line) continue;
      [$source, $dests] = explode('-', $line);
      $dests = explode(',', $dests);
      /** @var Set $neighbours */
      $neighbours = $graph->get($source, new Set());
      foreach ($dests as $dest) {
        $neighbours->add($dest);
        /** @var Set $reverse */
        $reverse = $graph->get($dest, new Set());
        $reverse->add($source);
        $graph->put($dest, $reverse);
      }
      $graph->put($source, $neighbours);
    }
    fclose($h);

    $graph->sort(fn ($v1, $v2) => count($v1) - count($v2));
    $corners = $graph->slice(0, 4);
    // Too tired to implement this now, but in theory:
    // - Get the distance between all corners (6 paths, bfs)
    // - Remove the two longest ones, they are the diagonals, but
    //   with Manhattan distance they could be the path travelling
    //   through the sides.
    // - If my logic is sound there should only be one point at
    //   distance diagonal/2 removed from 2 adjacent
    //   corners, that should be the middle. Get the adjacent corners
    //   from the edges of one of the 4 remaining paths.
    return $this->getMiddle($graph, $corners);
  }

  protected function getMiddle(Map $graph, Map $corners) {

  }
}
