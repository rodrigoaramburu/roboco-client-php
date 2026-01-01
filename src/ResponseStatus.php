<?php 

declare(strict_types=1);

namespace RobocoPHPClient;

enum ResponseStatus: string
{
    case SUCCESS = 'SUCCESS';
    case ERROR   = 'ERROR';
}