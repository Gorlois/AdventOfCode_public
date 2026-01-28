<?php
namespace Core\Solvers\AOC2015;

use Core\Helper\Splitter;
use Core\Solvers\Day;

class Day_02 extends Day {
    protected function part_1() {
        $sumOfWrappingPaper = 0;
        foreach (Splitter::splitOnLinebreak($this->input) as $line) {
            [$l, $w, $h] = array_map('intval', explode("x", $line));
            $slack = INF;
            $size = 0;
            foreach ([['l', 'w'], ['w', 'h'], ['h', 'l']] as [$side_1, $side_2]) {
                $area = $$side_1 * $$side_2;
                $size += $area * 2;
                if ($slack > $area) {
                    $slack = $area;
                }
            }
            $sumOfWrappingPaper+= $size + $slack;
        }
        return "we need $sumOfWrappingPaper square feet of wrapping paper";
    }

    protected function part_2() {
        $sumOfRibbon = 0;
        foreach (Splitter::splitOnLinebreak($this->input) as $line) {
            $dimensions = array_map('intval', explode('x', $line));
            $shorter = INF;
            $shortest = INF;
            $volume = 1;
            foreach ($dimensions as $dimension) {
                $volume *= $dimension;
                if ($dimension < $shortest) {
                    $shorter = $shortest;
                    $shortest = $dimension;
                } elseif ($dimension < $shorter) {
                    $shorter = $dimension;
                }
            }
            $ribbon = $volume + 2 * ($shortest+$shorter);
            $sumOfRibbon+=$ribbon;
        }
        return "we need $sumOfRibbon feet of ribbon";
    }
}