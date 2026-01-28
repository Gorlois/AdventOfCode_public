<?php
namespace Core\Solvers\AOC2015;

use Core\Solvers\Day;

class Day_01 extends Day {
    protected function part_1() {
        $floorsClimbed = 0;
        $floorsDescended = 0;
        $currentFloor = 0;
        foreach (str_split($this->input) as $character) {
            if($character === "(") {
                $floorsClimbed++;
                $currentFloor++;
            } elseif ($character === ")") {
                $floorsDescended++;
                $currentFloor--;
            }
        }
        return "Santa stranded on $currentFloor ".PHP_EOL."After climbing $floorsClimbed and descending $floorsDescended";
    }

    protected function part_2() {
        $floorsClimbed = 0;
        $floorsDescended = 0;
        $currentFloor = 0;
        $answer = 0;
        foreach (str_split($this->input) as $index => $character) {
            if($character === "(") {
                $floorsClimbed++;
                $currentFloor++;
            } elseif ($character === ")") {
                $floorsDescended++;
                $currentFloor--;
            }

            if ($currentFloor === -1 || $floorsDescended > $floorsClimbed) {
                $answer = $index + 1;
                break;
            }
        }

        return "at instruction $answer santa went into the basement for the first time";
    }
}