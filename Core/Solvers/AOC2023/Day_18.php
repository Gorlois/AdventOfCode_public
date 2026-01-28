<?php
namespace Core\Solvers\AOC2023;

use Core\Helper\Splitter;
use Core\Solvers\Day;

class Day_18 extends Day {
    protected function part_1() {
        $input = Splitter::splitOnLinebreak($this->input);
        $map = $this->parse($input);
        // to avoid negative values 
        [$sy, $sx] = count($input) < 20 ? [1,1] : [1,230];
        

        $map = $this->floodFill($map, $sx, $sy);
        $lava_c = 0;
        foreach ($map as $row) {
            foreach ($row as $l) {
                if ($l != ".") {
                    $lava_c++;
                }
            }
        }
        return $this->print_m($map)."<br> the counted volume of lava was $lava_c";
    }

    protected function part_2() {
        [$x, $y] = [1, 1];
        [$cx, $cy] = [$x, $y];
        $circ = 0;
        $a2 = 0;
        foreach (Splitter::splitOnLinebreak($this->input) as $inp) {
            $r = explode(" ", $inp);
            $c = array_pop($r);
            $d = substr($c, -2, 1);
            $l = hexdec(substr($c, 2, -2));
            $circ+=$l;
            [$nx, $ny] = [$cx, $cy];
            $nx += match($d) {
                "0" => $l,
                "2" => -$l,
                default => 0
            };
            $ny += match($d) {
                "1" => $l,
                "3" => -$l,
                default => 0
            };
            $a2+=$cx*$ny-$nx*$cy;
            [$cx, $cy] = [$nx, $ny];
        }
        $a = (abs($a2) ) / 2;
        // so interior + border will be the area + border / 2 + 1 according to pick's theorem
            // a = i + b/2 - 1 => i + b/2 = a + 1 => i + b = a + b/2 + 1
        $lava = $a + $circ / 2 + 1;
        return "the interior + border = $lava";
    }


    private function parse(array $lines) {
        $cx = 0;
        $cy = 0;
        $map = [];
        $min_x = 0;
        $max_x = 0;
        $min_y = 0;
        $max_y = 0;
        foreach ($lines as $line) {
            [$direction, $length, $colour] = explode(" ", $line);
            $colour = substr($colour, 1, -1);
            for ($i = 0; $i < $length; $i++) {
                $cx+= match($direction) {
                    "R" => 1,
                    "L" => -1,
                    default => 0
                };
                $cy+= match($direction) {
                    "D" => 1,
                    "U" => -1,
                    default => 0
                };
                $map[$cy][$cx] = ["#", $colour];
                $min_x = $cx < $min_x ? $cx : $min_x;
                $max_x = $cx > $max_x ? $cx : $max_x;
                $min_y = $cy < $min_y ? $cy : $min_y;
                $max_y = $cy > $max_y ? $cy : $max_y;
            }
        }
        // echo "y goes from $min_y to $max_y for a length of ".($max_y - $min_y).", x goes from $min_x to $max_x for a length of ".($max_x - $min_x);
        $nmap = [];
        for ($y = 0; $y < $max_y + 1 - $min_y; $y++) {
            for ($x = 0; $x < $max_x + 1 - $min_x; $x++) {
                $nmap[$y][$x] = $map[$y+$min_y][$x+$min_x] ?? ".";
            }
        }
        return $nmap;
    }

    private function floodfill($map, $sx, $sy) {
        $S[] = [$sy, $sx];
        while (!empty($S)) {
            [$ny, $nx] = array_pop($S);
            $map[$ny][$nx] = ["#", "black"];
            if (isset($map[$ny-1][$nx]) && $map[$ny-1][$nx][0] != "#") {
                $S[] = [$ny-1, $nx];
            }
            if (isset($map[$ny+1][$nx]) && $map[$ny+1][$nx][0] != "#") {
                $S[] = [$ny+1, $nx];
            }
            if (isset($map[$ny][$nx-1]) && $map[$ny][$nx-1][0] != "#") {
                $S[] = [$ny, $nx-1];
            }
            if (isset($map[$ny][$nx+1]) && $map[$ny][$nx+1][0] != "#") {
                $S[] = [$ny, $nx+1];
            }
        }
        return $map;
        
    }

    private function print_m($m){
        $out = "";
        foreach ($m as $r) {
            foreach ($r as $c) {
                if ($c[0] == ".") {
                    $out.=".";
                } else {
                    $out.="<span style='color: $c[1];'>$c[0]</span>";
                }
            }
            $out.=PHP_EOL;
        }
        return $out;
    }

}