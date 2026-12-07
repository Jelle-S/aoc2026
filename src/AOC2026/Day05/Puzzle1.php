<?php

namespace Jelle_S\AOC\AOC2026\Day05;

use Jelle_S\AOC\Contracts\PuzzleInterface;

class Puzzle1 implements PuzzleInterface {

  public function __construct(protected string $input) {
  }

  public function solve() {
    $result = 0;

    $h = fopen($this->input, 'r');

    while (($line = fgets($h)) !== false) {
      $line = trim($line);
      break;
    }
    fclose($h);

    $buttons = $this->mapCallbacks(explode(' ', $line));

    $combinations = $this->getCombinations(array_keys($buttons), 3);
    $results = array_map(function ($combination) use ($buttons) {
      $r = 0;
      foreach ($combination as $button) {
        $r = $buttons[$button]($r);
      }

      return $r;
    }, $combinations);

    $result = array_sum(array_unique($results));

    return $result;
  }

  protected function mapCallbacks(array $buttons): array {
    $callbacks = [];
    foreach ($buttons as $button) {
      $callbacks[$button] = $this->getCallback($button);
    }

    return $callbacks;
  }

  protected function getCallback(string $button): callable {
    $matches = [];
    switch ($button) {
      case preg_match('/^\[(\d+)\]$/', $button, $matches) === 1:
        $number = (int) $matches[1];
        return function(int $value) use ($number) { return (int)((string)$value . (string)$number); };
      
      case preg_match('/^\[\*(\d+)\]$/', $button, $matches) === 1:
        $number = (int) $matches[1];
        return function(int $value) use ($number) { return $value * $number; };

      case preg_match('/^\[\/(\d+)\]$/', $button, $matches) === 1:
        $number = (int) $matches[1];
        return function(int $value) use ($number) { return (int) floor($value / $number); };

      case preg_match('/^\[(\d+)->(\d+)\]$/', $button, $matches) === 1:
        $needle = (string) $matches[1];
        $replace = (string) $matches[2];
        return function(int $value) use ($needle, $replace) { return (int) str_replace($needle, $replace, (string) $value); };

      case '[oct]':
        return 'decoct';

      case '[bksp]':
        return function ($value) { return (int) substr((string) $value, 0, -1); };
    }

    return fn ($v) => $v;
  }

  protected function getCombinations(array $items, int $length): array {
    $results = [];
    $current = [[]];
    for ($i = 0; $i < $length; $i++) {
      $next = [];
      foreach ($current as $prefix) {
        foreach ($items as $item) {
          $next[] = [...$prefix, $item];
        }
      }
      $current = $next;
      array_push($results, ...$current);
    }
    return $results;
  }
}