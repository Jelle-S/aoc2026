<?php

namespace Jelle_S\AOC\AOC2026\Day07;

class GivenFactory {

  public static function create(
    string $point,
    string $given,
  ): ?Given
  {
    $matches = [];
    if (preg_match('/is at (\d+),(\d+)/', $given, $matches)) {
      return new At($point, [$matches[1], $matches[2]]);
    }

    if (preg_match('/is ((\+|\-)(\d+)),((\+|\-)(\d+)) from ([A-Z]+)/', $given, $matches)) {
      return new From($point,[$matches[1],$matches[4],$matches[7]]);
    }

    if (preg_match('/is between ([A-Z]+) and ([A-Z]+)/', $given, $matches)) {
      return new Between($point, [$matches[1], $matches[2]]);
    }

    if (preg_match('/is the mirrored point of ([A-Z]+) through ([A-Z]+)/', $given, $matches)) {
      return new Mirrored($point, [$matches[1], $matches[2]]);
    }

    return null;
  }
}
