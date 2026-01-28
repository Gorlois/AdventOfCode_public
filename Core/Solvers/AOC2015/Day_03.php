<?php
namespace Core\Solvers\AOC2015;

use Core\Solvers\Day;

class Day_03 extends Day
{
    protected function part_1()
    {
        [$y, $x] = [0, 0];
        $visited = ["{$y},{$x}" => 1];
        foreach (str_split($this->input) as $move) {
            [$dy, $dx] = match ($move) {
                "^" => [-1, 0],
                "v" => [1, 0],
                ">" => [0, 1],
                "<" => [0, -1]
            };
            [$y,$x] = [$y+$dy, $x+$dx];
            if (!isset($visited["{$y},{$x}"])) {
                $visited["{$y},{$x}"] = 0;
            }
            $visited["{$y},{$x}"]++;
        }
        $visitedAtLeastOnce = count($visited);
        return "$visitedAtLeastOnce houses got at leat one present";
    }

    protected function part_2()
    {
        [$santaY, $santaX] = [0, 0];
        [$robotY, $robotX] = [0, 0];
        $visited = ["{$santaY},{$santaX}" => 2];
        foreach (str_split($this->input) as $i => $move) {
            [$dy, $dx] = match ($move) {
                "^" => [-1, 0],
                "v" => [1, 0],
                ">" => [0, 1],
                "<" => [0, -1]
            };
            $loc = "";
            if ($i % 2 === 0) {
                [$santaY, $santaX] = [$santaY + $dy, $santaX + $dx];
                $loc = "{$santaY},{$santaX}";
            } else {
                [$robotY, $robotX] = [$robotY + $dy, $robotX + $dx];
                $loc = "{$robotY},{$robotX}";
            }
            if (!isset($visited[$loc])) {
                $visited[$loc] = 0;
            }
            $visited[$loc]++;
        }
        $visitedAtLeastOnce = count($visited);
        return "$visitedAtLeastOnce houses got at leat one present";
    }

    
}