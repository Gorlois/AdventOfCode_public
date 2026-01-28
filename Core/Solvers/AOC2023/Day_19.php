<?php
namespace Core\Solvers\AOC2023;

use Core\Helper\Splitter;
use Core\Solvers\Day;
use Exception;
use InvalidArgumentException;

class Day_19 extends Day
{
    protected function part_1()
    {
        $out = "";
        $workflows = [];
        $parts = [];
        $sumOfAcceptedRatings = 0;
        [$rawWorkflows, $rawParts] = Splitter::splitOnEmpty($this->input, 2) + ["", ""];
        foreach (Splitter::splitOnLinebreak($rawWorkflows) as $workflow) {
            [$workflowId, $instructions] = explode("{", $workflow, 2);
            foreach (explode(",", substr($instructions, 0, -1)) as $inst) {
                $workflows[$workflowId][] = new Rule_19($inst);
            }
        }
        foreach (Splitter::splitOnLinebreak($rawParts) as $part) {
            $parts[] = new Part_19($part);
        }
        foreach ($parts as $part) {
            if ($this->send($workflows, $part)) {
                $sumOfAcceptedRatings += $part->xmas();
            }
        }
        $out .= "<br> the sum total of all ratings for accepted parts was $sumOfAcceptedRatings";
        return $out;
    }

    protected function part_2()
    {
        $out = "";
        $workflows = [];

        [$rawWorkflows, $rawParts] = Splitter::splitOnEmpty($this->input, 2) + ["", ""];
        foreach (Splitter::splitOnLinebreak($rawWorkflows) as $workflow) {
            [$workflowId, $instructions] = explode("{", $workflow, 2);
            foreach (explode(",", substr($instructions, 0, -1)) as $inst) {
                $workflows[$workflowId][] = new Rule_19($inst);
            }
        }
        $combinations = $this->recursiveSend($workflows);
        $out .= "$combinations combinations were found";
        return $out;
    }

    /**
     * Summary of send
     * @param Rule_19[][] $workflows
     * @param Part_19 $part
     * @param string $workflow
     * @return bool
     */
    private function send(array $workflows, Part_19 $part, string $workflow = "in")
    {
        if ($workflow == "A")
            return true;
        if ($workflow == "R")
            return false;

        foreach ($workflows[$workflow] as $rule) {
            if ($rule->operation() == 0) {
                return $this->send($workflows, $part, $rule->destination());
            }
            $val = match ($rule->char()) {
                "x" => $part->x(),
                "m" => $part->m(),
                "a" => $part->a(),
                "s" => $part->s(),
                default => 0,
            };
            $spaceship = $val <=> $rule->value();
            if ($spaceship === $rule->operation()) {
                return $this->send($workflows, $part, $rule->destination());
            }
        }
        return false;
    }

    /**
     * Summary of recursiveSend
     * @param Rule_19[][] $workflows
     * @param Ranges_19 $range
     * @param string $workflow
     * @return float|int
     */
    private function recursiveSend(array $workflows, Ranges_19 $range = new Ranges_19(), string $workflow = "in")
    {
        if ($workflow == "R") {
            return 0;
        }

        if ($workflow == "A") {
            $com = $range->combinations();
            return $com;
        }

        $combinations = 0;
        $currentRange = $range;

        foreach ($workflows[$workflow] as $rule) {
            if ($rule->operation() == 0) {
                $combinations += $this->recursiveSend($workflows, $currentRange, $rule->destination());
                continue;
            }
            $rangeShip = $currentRange->compareRange($rule->char(), $rule->value());
            if ($rangeShip == 0) {
                switch ($rule->operation()) {
                    case -1:
                        [$accepted, $currentRange] = $currentRange->bisect($rule->char(), $rule->operation(), $rule->value());
                        break;
                    case 1:
                        [$currentRange, $accepted] = $currentRange->bisect($rule->char(), $rule->operation(), $rule->value());
                        break;
                }
                $combinations += $this->recursiveSend($workflows, $accepted, $rule->destination());
                continue;
            }
            if ($rangeShip == $rule->operation()) {
                $combinations += $this->recursiveSend($workflows, $currentRange, $rule->destination());
                break;
            }
        }
        return $combinations;
    }





}
class Rule_19
{
    private ?string $character;
    private int $operation;
    private ?int $number;
    private string $destination;

    public function __construct(string $instruction)
    {
        if (str_contains($instruction, ":")) {
            $char = $instruction[0];
            $op = match ($instruction[1]) {
                "<" => -1,
                ">" => 1,
            };
            [$num, $dest] = explode(":", substr($instruction, 2));
            $num = (int) $num;
        } else {
            $char = null;
            $op = 0;
            $num = null;
            $dest = $instruction;
        }
        $this->character = $char;
        $this->operation = $op;
        $this->number = $num;
        $this->destination = $dest;
    }

    public function char()
    {
        return $this->character;
    }

    public function value()
    {
        return $this->number;
    }

    public function operation()
    {
        return $this->operation;
    }

    public function destination()
    {
        return $this->destination;
    }

    public function __tostring() {
        return "rule: {$this->character} {$this->operation} {$this->number} -> {$this->destination}";
    }
}

class Part_19
{
    private int $xValue;
    private int $mValue;
    private int $aValue;
    private int $sValue;

    public function __construct(string $part)
    {
        $bits = explode(",", substr($part, 1));
        foreach ($bits as $bit) {
            [$char, $val] = explode("=", $bit);
            $val = (int) $val;
            switch ($char) {
                case "x":
                    $this->xValue = $val;
                    break;
                case "m":
                    $this->mValue = $val;
                    break;
                case "a":
                    $this->aValue = $val;
                    break;
                case "s":
                    $this->sValue = $val;
                    break;
                default:
                    throw new Exception("$char is not a valid character and $val");
            }
        }
    }

    public function x()
    {
        return $this->xValue;
    }
    public function m()
    {
        return $this->mValue;
    }
    public function a()
    {
        return $this->aValue;
    }
    public function s()
    {
        return $this->sValue;
    }

    public function xmas()
    {
        return $this->x() + $this->m() + $this->a() + $this->s();
    }

    public function __tostring()
    {
        return "x={$this->x()},m={$this->m()},a={$this->a()},s={$this->s()}";
    }
}

class Ranges_19
{
    private int $x_min;
    private int $x_max;
    private int $m_min;
    private int $m_max;
    private int $a_min;
    private int $a_max;
    private int $s_min;
    private int $s_max;

    public function __construct(
        int $x_min = 1,
        int $x_max = 4000,
        int $m_min = 1,
        int $m_max = 4000,
        int $a_min = 1,
        int $a_max = 4000,
        int $s_min = 1,
        int $s_max = 4000,
    ) {
        $this->x_min = $x_min;
        $this->x_max = $x_max;
        $this->m_min = $m_min;
        $this->m_max = $m_max;
        $this->a_min = $a_min;
        $this->a_max = $a_max;
        $this->s_min = $s_min;
        $this->s_max = $s_max;
    }

    /**
     * Summary of bisect
     * @param string $type
     * @param int $comparison
     * @param int $value
     * @throws \Exception
     * @throws \InvalidArgumentException
     * @return array<mixed|Ranges_19>
     */
    public function bisect(string $type, int $comparison, int $value)
    {
        $allowedTypes = ['x' => true, 'm' => true, 'a' => true, 's' => true];
        if (!isset($allowedTypes[$type])) {
            throw new InvalidArgumentException("$type is not a valid type");
        }
        $lowMax = "{$type}_max";
        $highMin = "{$type}_min";

        if ($value < $this->$highMin || $value > $this->$lowMax) {
            throw new Exception("$value is out of bounds");
        }

        $low = clone $this;
        $high = clone $this;

        switch ($comparison) {
            case -1:
                $low->$lowMax = $value - 1;
                $high->$highMin = $value;
                break;
            case 1:
                $low->$lowMax = $value;
                $high->$highMin = $value + 1;
                break;
            default:
                throw new InvalidArgumentException("invalid comparison");
        }

        return [$low, $high];
    }

    public function compareRange(string $type, int $value): bool
    {
        $allowedTypes = ['x' => true, 'm' => true, 'a' => true, 's' => true];
        if (!isset($allowedTypes[$type])) {
            throw new InvalidArgumentException("$type is not a valid type");
        }

        $typeMin = "{$type}_min";
        $typeMax = "{$type}_max";

        if ($this->$typeMax < $value) {
            return -1;
        }
        if ($this->$typeMin > $value) {
            return 1;
        }
        return 0;
    }

    public function range(string $type)
    {
        $allowedTypes = ['x' => true, 'm' => true, 'a' => true, 's' => true];
        if (!isset($allowedTypes[$type])) {
            throw new InvalidArgumentException("$type is not a valid type");
        }

        $minProp = "{$type}_min";
        $maxProp = "{$type}_max";

        $size = $this->$maxProp - $this->$minProp + 1;
        return $size;
    }

    /**
     * Summary of combinations
     * @return float|int
     */
    public function combinations(): int|float
    {
        return $this->range("x") * $this->range("m") * $this->range("a") * $this->range("s");
    }

    public function __tostring() {
        return "x = {$this->x_min}-{$this->x_max}, m = {$this->m_min}-{$this->m_max}, a = {$this->a_min}-{$this->a_max}, s = {$this->s_min}-{$this->s_max}";
    }
}