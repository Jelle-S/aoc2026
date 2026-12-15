<?php

namespace Jelle_S\AOC\AOC2026\Day09;

enum Neighbour {
  case TOP;
  case RIGHT;
  case BOTTOM;
  case LEFT;

  public function getDeltas(): array {
    return match($this) {
      Neighbour::TOP => [-1, 0],
      Neighbour::RIGHT => [0, 1],
      Neighbour::BOTTOM => [1, 0],
      Neighbour::LEFT => [0, -1],
    };
  }
}
