<?php
namespace Core\Solvers\AOC2015;

use Core\Solvers\Day;

class Day_04 extends Day
{
    protected function part_1()
    {
        $base = $this->input;
        for ($i = 1; $i < 1000000000; $i++) {
            $string = $base . (string) $i;
            $md5String = md5($string);
            if (substr($md5String, 0, 5) === "00000") {
                break;
            }
        }
        return "at $i we got $md5String";
    }

    protected function part_2()
    {
        $base = $this->input;
        for ($i = 1; $i < 1000000000; $i++) {
            $string = $base . (string) $i;
            $md5String = md5($string);
            if (substr($md5String, 0, 6) === "000000") {
                break;
            }
        }
        return "at $i we got $md5String";
    }
}