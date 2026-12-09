<?php

namespace Jelle_S\AOC\AOC2026\Day06;

use Ds\Map;
use Ds\Pair;
use Ds\Queue;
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
    $corner = $graph->first();
    $edge1 = $this->getEdge($graph, $corner->key);
    $edge2 = $this->getEdge($graph, $edge1->last(), $edge1);
    $distance = ($edge1->count() + $edge2->count())/2;

    $middle = $this->getPoint($graph, $edge1->first(), $edge1->last(), $distance);
    return $middle;
  }

  protected function getEdge(Map $graph, string $corner, Set $exclude = new Set()): Set {
    $edge = new Set();
    $current = $corner;
    $edge->add($current);

    do {
      foreach ($graph->get($current) as $neighbour) {
        if (!$edge->contains($neighbour) && !$exclude->contains($neighbour) && count($graph->get($neighbour)) <= 3) {
          $current = $neighbour;
          $edge->add($current);
          break;
        }
      }
    } while (count($graph->get($current)) === 3);

    return $edge;
  }

  protected function getPoint(Map $graph, string $p1, string $p2, int $distance): string {
    return $this->getPointsAtDistance($graph, $p1, $distance)->intersect($this->getPointsAtDistance($graph, $p2, $distance))->first();
  }

  protected  function getPointsAtDistance(Map $graph, string $p, int $distance): Set {
    $visited = new Set();
    $q = new Queue();
    $q->push([$p, 1]);
    $visited->add($p);
    $matching = new Set();
    while (!$q->isEmpty()) {
      [$current, $d] = $q->pop();

      if ($d === $distance) {
        $matching->add($current);
      }

      if ($d >= $distance) {
        continue;
      }

      foreach ($graph->get($current) as $neighbour) {
        if (!$visited->contains($neighbour)) {
          $visited->add($neighbour);
          $q->push([$neighbour, $d + 1]);
        }
      }
    }

    return $matching;
  }
}
