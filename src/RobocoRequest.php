<?php

declare(strict_types=1);

namespace RobocoPHPClient;

class RobocoRequest
{
    private string $command;
    private string $value = "";



    public function __construct(string $command, string $value = "")
    {
        $this->command = $command;
        $this->value = $value;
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
            'command' => $this->command(),
            'value' => $this->value()
        ]);
    }
    
}