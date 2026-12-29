<?php

declare(strict_types=1);

namespace App\Infrastructure\Trait\Command;

use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

trait ConfigureCommand
{
    /**
     * ConfigureCommand your CLI Application
     */
    public function configure(): void
    {
        ### Set methods
        $this->setAliases($this->getAliases());
        $this->setDescription($this->getDescription());
        $this->setHelp(static::$help);
        $this->setHidden($this->isHidden());
        $this->setName($this->getName());
        $this->setProcessTitle(static::$title);
    }
}
