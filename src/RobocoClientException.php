<?php 

declare(strict_types=1);

namespace RobocoPHPClient;

class RobocoClientException extends \Exception
{

    public function __construct(string $message = "", int $code = 0)
    {
        return parent::__construct($message, $code);
    }

}