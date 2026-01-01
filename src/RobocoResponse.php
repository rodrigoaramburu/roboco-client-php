<?php 

declare(strict_types=1);

namespace RobocoPHPClient;

class RobocoResponse
{
    private ResponseStatus $status;
    private string $code;
    private string $message;

    public function __construct(ResponseStatus $status, string $code = "", string $message = "")
    {
        $this->status = $status;
        $this->code = $code;
        $this->message = $message;
    }

    public function status(): ResponseStatus
    {
        return $this->status;
    }
    public function code(): string
    {
        return $this->code;
    }
    public function message(): string
    {
        return $this->message;
    }
    
}