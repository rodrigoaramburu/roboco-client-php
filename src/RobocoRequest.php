<?php

declare(strict_types=1);

namespace RobocoPHPClient;

class RobocoRequest
{

    private Target $target;
    private string $command;
    private string $value = "";



    public function __construct(Target $target, string $command, string $value = "")
    {
        $this->target = $target;
        $this->command = $command;
        $this->value = $value;
    }

    public function target(): Target
    {
        return $this->target;
    }

    public function command(): string
    {
        return $this->command;
    }

    public function value(): string
    {
        return $this->value;
    }

    public function toJson(): string
    {
        return json_encode([
            'target' => $this->target()->name,
            'command' => $this->command(),
            'value' => $this->value()
        ]);
    }
    
}