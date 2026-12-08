<?php

namespace Jelle_S\AOC\AOC2026\Day05;

use Ds\Set;

class Puzzle2 extends Puzzle1 {

    public function solve() {
      $result = 0;

      $h = fopen($this->input, 'r');

      while (($line = fgets($h)) !== false) {
        $line = trim($line);
        break;
      }
      fclose($h);

      $buttons = $this->mapCallbacks(explode(' ', $line));

      $seen = new Set();
      $this->pressButtons($buttons, 0, $seen);

      return array_sum($seen->toArray());
    }

    protected function pressButtons(array $buttons, int $current, Set &$seen): void {
        if ($seen->contains($current)) {
            return;
        }
        $seen->add($current);

        foreach ($buttons as $callback) {
            $new = $callback($current);
            if (strlen((string) $new) <= 4) {
                $this->pressButtons($buttons, $new, $seen);
            }
        }
    }
}
