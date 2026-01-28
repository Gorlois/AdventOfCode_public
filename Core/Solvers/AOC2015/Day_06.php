<?php
namespace Core\Solvers\AOC2015;

use Core\Helper\Splitter;
use Core\Solvers\Day;

class Day_06 extends Day
{
    protected function part_1()
    {
        $map = [];
        for ($yIndex = 0; $yIndex <= 999; $yIndex++) {
            for ($xIndex = 0; $xIndex <= 999; $xIndex++) {
                $map[$yIndex][$xIndex] = false;
            }
        }

        foreach (Splitter::splitOnLinebreak($this->input) as $line) {
            $matches = [];
            preg_match(
                "/^(?'type'turn on|toggle|turn off)\s+(?'y1'\d+),(?'x1'\d+)\s+through\s+(?'y2'\d+),(?'x2'\d+)$/",
                $line,
                $matches
            );
            switch ($matches['type']) {
                case "turn on":
                    for ($y = (int) $matches['y1']; $y <= (int) $matches['y2']; $y++) {
                        for ($x = (int) $matches['x1']; $x <= (int) $matches['x2']; $x++) {
                            $map[$y][$x] = true;
                        }
                    }
                    break;
                case "toggle":
                    for ($y = (int) $matches['y1']; $y <= (int) $matches['y2']; $y++) {
                        for ($x = (int) $matches['x1']; $x <= (int) $matches['x2']; $x++) {
                            $map[$y][$x] = !$map[$y][$x];
                        }
                    }
                    break;
                case "turn off":
                    for ($y = (int) $matches['y1']; $y <= (int) $matches['y2']; $y++) {
                        for ($x = (int) $matches['x1']; $x <= (int) $matches['x2']; $x++) {
                            $map[$y][$x] = false;
                        }
                    }
                    break;
            }
        }

        $lightsOn = 0;
        foreach ($map as $row) {
            foreach ($row as $light) {
                if ($light) {
                    $lightsOn++;
                }
            }
        }


        return "there where $lightsOn lights on";
    }

}