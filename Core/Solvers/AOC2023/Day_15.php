<?php
namespace Core\Solvers\AOC2023;

use Core\Solvers\Day;

class Day_15 extends Day {
    protected function part_1() {
        $input = $this->parseInput($this->input);
        $sumOfHashes = 0;
        foreach ($input as $string) {
            $sumOfHashes+=$this->hashInput($string);
        }
        return "the sum of all hashed parts of the initialisation sequence = $sumOfHashes";
    }

    protected function part_2() {
        $output = "";
        for ($i = 0; $i <=255; $i++) {
            $boxes[$i] = [];
        }

        $input = $this->parseInput($this->input);

        foreach ($input as $s) {
            if (substr($s, -1) == "-") {
                $ss = substr($s, 0, -1);
                $ls = 0;
            } else {
                [$ss, $ls] = explode("=", $s, 2);
            }
            $h = $this->hashInput($ss);
            if ($ls == 0) {
                unset($boxes[$h][$ss]);
            } else {
                $boxes[$h][$ss] = $ls;
            }
        }

        $t = 0;
        foreach ($boxes as $n => $box) {
            $slot = 1;
            foreach ($box as $ls) {
                $t+= ($n + 1) * $slot * $ls;
                $slot++;
            }
        }

        $output.="the sum of all focusing power = $t";
        return $output;
    }

    private function parseInput($input) {
        $input = str_replace("\r\n", "", $input);
        $output = explode(",", $input);
        return $output;
    }

    private function hashInput(string $input) {
        $output = 0;
        foreach (str_split($input) as $c) {
            $output += ord($c);
            $output *= 17;
            $output %= 256;
        }
        return $output;
    }
}