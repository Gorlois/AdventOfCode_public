<?php

namespace Core\Solvers\AOC2023;

use Core\Solvers\Day;

class Day_17 extends Day {
    protected function part_1() {
        $out = "";
        [$map, $V] = $this->parseInp();
        $h = count($map);
        $w = count($map[0]);
        foreach ($V as $v) {
            $N[$v] = $this->createNeighbours($v, $map, 1, 3);
        }

        $d_hs = $this->dijkstra($V, $N, "0,0,h");
        $d_vs = $this->dijkstra($V, $N, "0,0,v");

        $e = ($w-1).",".($h-1);
        $e_1 = "$e,h";
        $e_2 = "$e,v";

        $p = [$d_hs[$e_1], $d_hs[$e_2], $d_vs[$e_1], $d_vs[$e_2]];
        $out.= "the lowest heat loss was ".min($p)." units of heat lost";
        return $out;
    }

    protected function part_2() {
        $out = "";
        [$map, $V] = $this->parseInp();
        $h = count($map);
        $w = count($map[0]);
        foreach ($V as $v) {
            $N[$v] = $this->createNeighbours($v, $map, 4, 10);
        }

        $d_hs = $this->dijkstra($V, $N, "0,0,h");
        $d_vs = $this->dijkstra($V, $N, "0,0,v");

        $e = ($w-1).",".($h-1);
        $e_1 = "$e,h";
        $e_2 = "$e,v";

        $p = [$d_hs[$e_1], $d_hs[$e_2], $d_vs[$e_1], $d_vs[$e_2]];
        $out.= "the lowest heat loss was ".min($p)." units of heat lost";
        return $out;
    }

    private function parseInp() {
        $V = [];
        $map = [];
        foreach (explode("\r\n", $this->input) as $y => $row) {
            foreach (str_split($row) as $x => $c) {
                $map[$y][$x] = $c;
                $V[] = "$x,$y,h";
                $V[] = "$x,$y,v";
            }
        }    
        return [$map, $V];
    }

    private function print_m($m) {
        $out = "";
        foreach ($m as $r) {
            $out.=implode($r)."<br>";
        }
        return $out;
    }
    
    private function createNeighbours($v, $map, $r_lb, $r_hb) {
        $N = [];
        [$x,$y,$a] = explode(",", $v);

        $ac_p = 0;
        $ac_n = 0;
        $h = $a == "h" ? true : false;

        for ($i = 1; $i <= $r_hb; $i++) {
            if ($h) {
                if (isset($map[$y+$i][$x])) {
                    $ac_p += $map[$y+$i][$x];
                    if ($i >= $r_lb) {
                        $N["$x,".($y+$i).",v"] = $ac_p;
                    }                    
                }
                if (isset($map[$y-$i][$x])) {
                    $ac_n += $map[$y-$i][$x];
                    if ($i >= $r_lb) {
                        $N["$x,".($y-$i).",v"] = $ac_n;
                    }     
                    
                }
            } else {
                if (isset($map[$y][$x+$i])) {
                    $ac_p += $map[$y][$x+$i];
                    if ($i >= $r_lb) {
                        $N[($x+$i).",$y,h"] = $ac_p;
                    }
                }
                if (isset($map[$y][$x-$i])) {
                    $ac_n += $map[$y][$x-$i];
                    if ($i >= $r_lb) {
                        $N[($x-$i).",$y,h"] = $ac_n;
                    }     
                    
                }
            }
        }

        return $N;
    }

    private function dijkstra($V, $N, $start) {
        foreach ($V as $v) {
            $dist[$v] = INF;
        }

        $dist[$start] = 0;
        $Q[$start] = 0;

        while(!empty($Q)) {
            $u = array_keys($Q, min($Q))[0];
            unset($Q[$u]);

            foreach($N[$u] as $n => $c) {
                $alt = $dist[$u] + $c;
                if ($alt < $dist[$n]) {
                    $dist[$n] = $alt;
                    $Q[$n] = $alt;
                }
            }
        }
        return $dist;
    }
}