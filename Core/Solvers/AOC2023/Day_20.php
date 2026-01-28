<?php
namespace Core\Solvers\AOC2023;

use Core\Helper\Math;
use Core\Helper\Splitter;
use Core\Solvers\Day;

class Day_20 extends Day
{
    protected function part_1()
    {
        // first pass over input creates all modules
        $modules = [];
        $con_mods = [];
        foreach (Splitter::splitOnLinebreak($this->input) as $line) {
            [$namebit, $destbit] = explode(" -> ", $line, 2);
            $type = $namebit[0];
            $name = substr($namebit, 1);
            $destinations = explode(', ', $destbit);

            if ($type === "b") {
                $name = "{$type}{$name}";
            }

            $modules[$name] = match ($type) {
                "&" => new Mod_20_Conjunction($name, $destinations),
                "%" => new Mod_20_FlipFLop($name, $destinations),
                "b" => new Mod_20_Broadcaster($destinations),
                default => throw new \ErrorException("type {$type} was not recognized"),
            };
            if ($type === "&") {
                $con_mods[$name] = true;
            }
        }
        foreach ($modules as $module) {
            $testpulses = $module->send([]);
            foreach ($testpulses as $testpulse) {
                if (isset($con_mods[$testpulse->destination()])) {
                    $modules[$testpulse->destination()]->addToMemory($testpulse->origin());
                }
            }
        }

        $output = "";
        $pulses = [];
        $low = 0;
        $high = 0;
        for ($i = 1; $i <= 1000; $i++) {
            $output .= "button press {$i} gave pulses : " . PHP_EOL;
            $pulses[] = new Pulse_20("button", "broadcaster");
            while ($pulses) {
                $currentPulse = array_shift($pulses);
                if ($currentPulse->strength()) {
                    $high++;
                } else {
                    $low++;
                }
                $output .= $currentPulse . PHP_EOL;
                if (isset($modules[$currentPulse->destination()])) {
                    $pulses = $modules[$currentPulse->destination()]->receive($currentPulse, $pulses);
                }
            }
            $output .= PHP_EOL;
        }



        return $output . PHP_EOL . "with $high high pulses and $low low pulses";
        // return print_r($modules, true);
        // return implode(PHP_EOL, $modules);
    }

    protected function part_2()
    {
        // first pass over input creates all modules
        $modules = [];
        $con_mods = [];
        foreach (Splitter::splitOnLinebreak($this->input) as $line) {
            [$namebit, $destbit] = explode(" -> ", $line, 2);
            $type = $namebit[0];
            $name = substr($namebit, 1);
            $destinations = explode(', ', $destbit);

            if ($type === "b") {
                $name = "{$type}{$name}";
            }

            $modules[$name] = match ($type) {
                "&" => new Mod_20_Conjunction($name, $destinations),
                "%" => new Mod_20_FlipFLop($name, $destinations),
                "b" => new Mod_20_Broadcaster($destinations),
                default => throw new \ErrorException("type {$type} was not recognized"),
            };
            if ($type === "&") {
                $con_mods[$name] = true;
            }
        }

        foreach ($modules as $module) {
            $testpulses = $module->send([]);
            foreach ($testpulses as $testpulse) {
                if (isset($con_mods[$testpulse->destination()])) {
                    $modules[$testpulse->destination()]->addToMemory($testpulse->origin());
                }
            }
        }

        $output = "in 5000 presses we found" . PHP_EOL;
        $pulses = [];
        for ($i = 1; $i <= 5000; $i++) {
            $pulses[] = new Pulse_20("button", "broadcaster");
            while ($pulses) {
                $currentPulse = array_shift($pulses);
                if ($currentPulse->origin() === "nx" && $currentPulse->strength()) {
                    $output .= "at $i button presses we found this $currentPulse" . PHP_EOL;
                }
                if ($currentPulse->origin() === "sp" && $currentPulse->strength()) {
                    $output .= "at $i button presses we found this $currentPulse" . PHP_EOL;
                }
                if ($currentPulse->origin() === "cc" && $currentPulse->strength()) {
                    $output .= "at $i button presses we found this $currentPulse" . PHP_EOL;
                }
                if ($currentPulse->origin() === "jq" && $currentPulse->strength()) {
                    $output .= "at $i button presses we found this $currentPulse" . PHP_EOL;
                }
                if (isset($modules[$currentPulse->destination()])) {
                    $pulses = $modules[$currentPulse->destination()]->receive($currentPulse, $pulses);
                }
            }
        }

        // found values by experimentation!!
        $LCM = Math::leastCommonMultiple(
            3911,
            Math::leastCommonMultiple(
                4001,
                Math::leastCommonMultiple(
                    4013,
                    3851
                )
            )
        );

        $output.=PHP_EOL."so the LCM of the various values found = $LCM";

        return $output;
    }

    // from 3911 jq pulses high to dd every 3911 presses
    // from 4001 cc pulses high to dd every 4001 presses
    // from 4013 sp pulses high to dd every 4013 presses
    // from 3851 nx pulses high to dd every 3851 presses

}

class Pulse_20
{
    private string $origin;
    private string $destination;
    private bool $strength;

    public function __construct(string $origin, string $destination, bool $strength = false)
    {
        $this->origin = $origin;
        $this->destination = $destination;
        $this->strength = $strength;
    }

    /**
     * Returns strength of pulse instance
     * @return bool // false is low, true is high
     */
    public function strength(): bool
    {
        return $this->strength;
    }

    public function origin(): string
    {
        return $this->origin;
    }

    /**
     * Returns destination of pulse instance
     * @return string
     */
    public function destination(): string
    {
        return $this->destination;
    }

    public function __tostring(): string
    {
        $strength = $this->strength ? ' -high-> ' : ' -low-> ';
        return "{$this->origin}{$strength}{$this->destination}";
    }
}

class Mod_20_Broadcaster
{
    private string $name;
    private array $destinations;

    public function __construct(array $destinations)
    {
        $this->name = 'broadcaster';
        $this->destinations = $destinations;
    }

    public function __tostring()
    {
        return "{$this->name} -> " . implode(", ", $this->destinations);
    }

    public function receive(Pulse_20 $pulse, array $queue)
    {
        return $this->send($queue, $pulse->strength());
    }
    public function send(array $queue, $strength = false)
    {
        foreach ($this->destinations as $destination) {
            $queue[] = new Pulse_20($this->name, $destination, $strength);
        }
        return $queue;
    }
}

class Mod_20_FlipFLop
{
    private string $name;
    private bool $state;
    private array $destinations;

    public function __construct(string $name, array $destinations)
    {
        $this->name = $name;
        $this->state = false;
        $this->destinations = $destinations;
    }

    public function __tostring()
    {
        return "%{$this->name} -> " . implode(", ", $this->destinations) . " with state: " . ($this->state ? "on" : "off");
    }

    /**
     * Summary of receive
     * @param \Core\Solvers\AOC2023\Pulse_20 $pulse
     * @param array<Pulse_20> $queue
     */
    public function receive(Pulse_20 $pulse, array $queue)
    {
        if (!$pulse->strength()) {
            $this->state = !$this->state;
            $queue = $this->send($queue);
        }
        return $queue;
    }

    /**
     * Summary of send
     * @param array<string> $destinations
     * @param array<Pulse_20> $queue
     */
    public function send($queue)
    {
        foreach ($this->destinations as $destination) {
            $queue[] = new Pulse_20($this->name, $destination, $this->state);
        }
        return $queue;
    }
}

class Mod_20_Conjunction
{
    private string $name;
    private array $memory;
    private array $destinations;

    public function __construct(string $name, array $destinations)
    {
        $this->name = $name;
        $this->memory = [];
        $this->destinations = $destinations;
    }

    public function __tostring()
    {
        return "&{$this->name} -> " .
            implode(", ", $this->destinations) .
            " with memory: " .
            implode(", ", array_keys($this->memory));
    }

    public function addToMemory(string $source)
    {
        $this->memory[$source] = false;
    }

    public function receive(Pulse_20 $pulse, array $queue): array
    {
        $this->memory[$pulse->origin()] = $pulse->strength();
        foreach ($this->memory as $memory) {
            if (!$memory) {
                return $this->send($queue, true);
            }
        }
        return $this->send($queue, false);
    }


    /**
     * Summary of send
     * @param array<Pulse_20> $queue
     * @param bool $strength
     * @return array
     */
    public function send(array $queue, bool $strength = false)
    {
        foreach ($this->destinations as $destination) {
            $queue[] = new Pulse_20($this->name, $destination, $strength);
        }
        return $queue;
    }
}