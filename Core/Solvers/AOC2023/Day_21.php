<?php
namespace Core\Solvers\AOC2023;


use Core\Helper\Splitter;
use Core\Solvers\Day;

class Day_21 extends Day {
    protected function part_1() {
        /**
         * plan:
         * parse input into a map with map[y][x] = char
         * find location of S and put in seperate array as "y,x"
         * for i < 64 
         *  while queue {
         *   cur = unset queue
         *   check each direction
         *   nq[] = new steps
         *   }
         *  queue = uniquevalues nq;
         * 
         * answer = count queue;
         */
        $map = [];
        $queue = [];
        foreach (Splitter::splitOnLinebreak($this->input) as $y => $line) {
            foreach (str_split($line) as $x => $tile) {
                $map[$y][$x] = $tile != "#";
                if ($tile === "S") {
                    $queue[] = "{$y},{$x}";
                }
            }
        }

        for ($i = 0; $i < 64; $i++) {
            $newQueue = [];
            while ($queue) {
                [$curY, $curX] = explode(",", array_shift($queue));
                foreach ([[1, 0], [-1, 0], [0, 1], [0, -1]] as [$dY, $dX]) {
                    [$ny, $nx] = [$curY+$dY, $curX+$dX];
                    if (isset($map[$ny][$nx]) && $map[$ny][$nx]) {
                        $newQueue[] = "{$ny},{$nx}";
                    }
                }
            }
            $queue = array_unique($newQueue);
        }

        $finalGardens = count($queue);
        return "does $finalGardens seem correct?";
    }

    protected function part_2() {
        // so the horizontal and vertical axis starting from S are both empty
        return "pain";
    }

}