<?php

namespace Jelle_S\AOC\AOC2026\Day06;

class Puzzle2 extends Puzzle1 {

  public function solve() {
    $result = 0;

    $h = fopen($this->input, 'r');

    while (($line = fgets($h)) !== false) {
      $line = trim($line);

    }
    fclose($h);

    // Again too tired to implement but in theory:
    // Rotate the grid untill the Manhattan distance for all three points match.
    // Then: find the Manhattan distance for the point with id 2026 to the 0,0 corner.
    // Then: for all points walking along the edge of that corner, find the Manhattan
    // distance to point with id 2026. Once distance walked along edge + distance to point
    // is greater than the Manhattan distance our coordinates are [distance_edge - 1,
    // (total_distance - (distance_edge - 1))]. To find out which is x and which is y:
    // Do the same edge walk for point with id 1 and match it to the known coordinates,
    // which will tell us what is x and what is y.

    return $result;
  }
}
