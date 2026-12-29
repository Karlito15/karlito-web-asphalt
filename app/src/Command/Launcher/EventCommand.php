<?php

declare(strict_types=1);

namespace App\Command\Launcher;

use Symfony\Component\Console\Attribute\AsCommand;

#[AsCommand(
    name: 'asphalt:launcher:event',
    description: '',
    hidden: false,
    help: ''
)]
class EventCommand
{
}
