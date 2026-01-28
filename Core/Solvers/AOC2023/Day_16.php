<?php
namespace Core\Solvers\AOC2023;

use Core\Solvers\Day;

class Day_16 extends Day {
    protected function part_1() {
        $out = "";
        $map = $this->parseInp();
        $e = $this->analyzeStart($map, "0,-1,d");
        $out.= "there currently are $e tiles energised";
        return $out;
    }

// gonna brute force part 2 by creating an array of all possible starting positions;
    protected function part_2() {
        $out = "";
        
        $map = $this->parseInp();
        $h = count($map);
        $w = count($map[0]);      

        // create an array of all starting
        $starts = [];

        foreach (range(0, max($h, $w)) as $i) {
            if ($i < $h) {
                $starts[] = "$i,-1,d";
                $starts[] = "$i,$w,a";
            }
            if ($i < $w) {
                $starts[] = "-1,$i,s";
                $starts[] = "$h,$i,w";
            }
        }
        
        // find max e
        $m_e = 0;
        foreach ($starts as $s) {
            $e = $this->analyzeStart($map, $s);
            $m_e = $m_e < $e ? $e : $m_e;
        }

        $out .= "the maximum amount of energized tiles was $m_e";        
        return $out;
    }

    private function parseInp() {
        $m = [];
        foreach (explode("\r\n", $this->input) as $y => $row) {
            foreach (str_split($row) as $x => $c) {
                $m[$y][$x] = $c;
            }
        }
        return $m;
    }
    
    private function analyzeStart($map, $start) {
        $e = 0;

        $path = []; // initialize path as an empty array
        $S[] = $start; // initialize stack with start

        while (!empty($S)) {
            // while stack isnt empty pop an element from stack
            $c = array_pop($S);
            // check if its already in the path if so skip
            if (!isset($path[$c])) {

                [$cy, $cx, $cd] = explode(",", $c);
                // set the step in the path
                if (isset($map[$cy][$cx])) {
                    $path[$c] = 1;
                }
                
                // alter next coordinates $ny,$nx according to the direction $cd
                $ny = $cy; 
                $nx = $cx;
                switch ($cd) {
                    case "a":
                        $nx--;
                        break;
                    case "w":
                        $ny--;
                        break;
                    case "d":
                        $nx++;
                        break;
                    case "s":
                        $ny++;
                        break;
                    default:
                        break;
                }
                
                // see if the next tile actually exists
                if (isset($map[$ny][$nx])) {
                    // if so alter your next direction according to what is on the tile and add the tile to the stack
                    switch ($map[$ny][$nx]) {
                        case "\\":
                            $nd = match($cd) {
                                "a" => "w",
                                "w" => "a",
                                "d" => "s",
                                "s" => "d"
                            };
                            $S[] = "$ny,$nx,$nd";
                            break;
                        case "/":
                            $nd = match($cd) {
                                "a" => "s",
                                "w" => "d",
                                "d" => "w",
                                "s" => "a"
                            };
                            $S[] = "$ny,$nx,$nd";
                            break;
                        case "|" :
                            if ($cd == "a" || $cd == "d") {
                                $S[] = "$ny,$nx,w";
                                $S[] = "$ny,$nx,s";
                            } else {
                                $S[] = "$ny,$nx,$cd";
                            }
                            break;
                        case "-" :
                            if ($cd == "w" || $cd == "s") {
                                $S[] = "$ny,$nx,a";
                                $S[] = "$ny,$nx,d";
                            } else {
                                $S[] = "$ny,$nx,$cd";
                            }
                            break;
                        default:
                            $S[] = "$ny,$nx,$cd";
                    }
                }
                
            }
        }

        // analize the path array and craft a new array of visited nodes that disregards multiple beams on the same node (frin different directions)
        $vis = [];
        foreach ($path as $cd =>$_) {
            [$y,$x] = explode(",", $cd);
            $vis["$y,$x"] = 0;
        }

        $e = count($vis);
        return $e;
    }

}