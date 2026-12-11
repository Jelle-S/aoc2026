<?php

namespace Jelle_S\AOC\AOC2026\Day06;

use Ds\Map;
use Ds\Queue;
use Ds\Set;

class Puzzle2 extends Puzzle1 {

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

    $known = new Map();
    $known->put('1', [47, 30]);
    $known->put('2', [29, 59]);
    $known->put('3', [56, 35]);

    $originCoords = false;

    foreach ($graph->keys()->slice(0, 4) as $origin) {
      $edge1 = $this->getEdge($graph, $origin);
      $edge2 = $this->getEdge($graph, $origin, $edge1);
      if ($originCoords = $this->matchesGrid($graph, $known, $edge1)) {
        $xaxis = $edge1;
        break;
      }
      if ($originCoords = $this->matchesGrid($graph, $known, $edge2)) {
        $xaxis = $edge2;
        break;
      }
    }

    $distance = $this->getDistance($graph, $origin, 2026);

    // Reuse the logic from matchesGrid to get the coordinates for 2026.
    $distanceFromOrigin = $this->getDistance($graph, $origin, 2026);
    $distanceFromLast = $this->getDistance($graph, $xaxis->last(), 2026);
    $yOffset = ($distanceFromOrigin + $distanceFromLast - ($xaxis->count() - 1)) / 2;
    $xOffset = $distanceFromOrigin - $yOffset;
    $result = implode(',', [$originCoords[0] + $xOffset, $originCoords[1] + $yOffset]);

    return $result;
  }

  protected function matchesGrid(Map $graph, Map $points, Set $xaxis): bool|array {
    $origin = $xaxis->first();
    $last = $xaxis->last();
    $xLength = $xaxis->count() - 1;
    $originCoords = false;

    // Work out the horizontal and vertical distance from each known point to the origin.
    // If we know that, we can calculate the coordinates of the origin. I wrongly assumed
    // before the origin is _always_ [0, 0], but it doesn't need to be :facepalm:.
    // The distance walking from one edge of the x-axis to the other edge should be smaller
    // than the distance from one edge to the known point, plus the distance from the known
    // point to the other edge. That "diversion" through the known point is the vertical
    // distance we'd have to walk. Divide it by 2 to know the vertical distance (y coordinate)
    // because you'd have to walk it twice (once up, once down).
    foreach ($points as $id => [$x, $y]) {
      $distanceFromOrigin = $this->getDistance($graph, $origin, $id);
      $distanceFromLast = $this->getDistance($graph, $last, $id);
      $yOffset = ($distanceFromOrigin + $distanceFromLast - $xLength) / 2;
      $xOffset = $distanceFromOrigin - $yOffset;
      $impliedCoords = [$x - $xOffset, $y - $yOffset];
      if (!$originCoords) {
        $originCoords = $impliedCoords;
      }
      if ($impliedCoords !== $originCoords) {
        return false;
      }
    }

    return $originCoords;
  }

  protected function getDistance(Map $graph, string $p1, string $p2): int {
    $visited = new Set();
    $q = new Queue();
    $q->push([$p1, 0]);
    $visited->add($p1);

    while (!$q->isEmpty()) {
      [$current, $d] = $q->pop();

      if ($current === $p2) {
        return $d;
      }

      foreach ($graph->get($current) as $neighbour) {
        if (!$visited->contains($neighbour)) {
          $visited->add($neighbour);
          $q->push([$neighbour, $d + 1]);
        }
      }
    }

    // ?
    return 0;
  }
}
