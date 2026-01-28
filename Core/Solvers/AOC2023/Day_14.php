<?php
namespace Core\Solvers\AOC2023;

use Core\Helper\Mapper;
use Core\Helper\Splitter;
use Core\Solvers\Day;

class Day_14 extends Day
{

    protected function part_1()
    {
        $out = "";
        $map = Mapper::map(Splitter::splitOnLinebreak($this->input));
        // $out .= $this->printMap($map).PHP_EOL;
        $map = $this->move_sym($map, 'O', '.', 0, -1);
        // $out .= $this->printMap($map).PHP_EOL;
        $out .= "the load on north is: " . $this->calc_load($map, "O");
        return $out;
    }







    // ran the cycle thing for about 300 cycles and saw =>
    // cycles start repeating after 112 with a interval of 18 so the first time we see the loads we want is at "(1000000000-112) mod 18" which is cycle 118
    // plug that into function to run 118 cycles and calc load at that point;
    protected function part_2()
    {
        $out = "";
        $p = [];
        $map = Mapper::map(Splitter::splitOnLinebreak($this->input));
        for ($c = 1; $c <= 118; $c++) {
            $map = $this->cycleM($map);
            // $p["<br>".$this->printMap($map)][] = $c;
        }
        // $out.=print_r($p, true);
        $out .= "the load on north at 118 (which should be equivalent to spin_cycle 10000000) = " . $this->calc_load($map, "O");
        return $out;
    }



    private function printMap(array $map)
    {
        $out = "";
        foreach ($map as $row) {
            $out.= implode($row).PHP_EOL;
        }
        return $out;
    }


    private function move_sym(array $map, string $sym, string $empty, int $dx, int $dy)
    {
        foreach ($map as $y => $hor) {
            foreach ($hor as $x => $c) {
                if ($c === $sym) {
                    $px = $x;
                    $py = $y;
                    $m = true;
                    while ($m) {
                        $nx = $px + $dx;
                        $ny = $py + $dy;
                        if (isset($map[$ny][$nx])) {
                            if ($map[$ny][$nx] == $empty) {
                                $map[$ny][$nx] = $sym;
                                $map[$py][$px] = $empty;
                                $px = $nx;
                                $py = $ny;
                            } else {
                                $m = false;
                            }
                        } else {
                            $m = false;
                        }
                    }
                }
            }
        }
        return $map;
    }

    private function tiltM(array $m)
    {
        $nm = [];
        $l = count($m) - 1;
        foreach ($m as $y => $h) {
            foreach ($h as $x => $c) {
                $nm[$x][$l - $y] = $c;
            }
        }
        foreach ($nm as &$a) {
            ksort($a);
        }
        return $nm;
    }

    private function cycleM(array $m)
    {
        for ($i = 0; $i < 4; $i++) {
            $m = $this->move_sym($m, 'O', '.', 0, -1);
            $m = $this->tiltM($m);
        }
        return $m;
    }

    private function calc_load(array $m, string $sym)
    {
        $load = 0;
        $h = count($m);
        foreach ($m as $y => $row) {
            foreach ($row as $c) {
                if ($c == $sym) {
                    $load += $h - $y;
                }
            }
        }
        return $load;
    }
}