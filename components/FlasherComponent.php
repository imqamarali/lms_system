<?php

namespace app\components;

use Flasher\Prime\Container\FlasherContainer;
use Flasher\Prime\FlasherInterface;

class FlasherComponent
{
    private $flasher;

    public function __construct()
    {
        // Correct factory initialization
        $this->flasher = FlasherContainer::create('toastr'); // or 'flasher' or any plugin alias
    }

    public function addSuccess(string $message, array $options = []): void
    {
        $this->flasher->addSuccess($message, $options);
    }

    public function addError(string $message, array $options = []): void
    {
        $this->flasher->addError($message, $options);
    }

    public function render(): string
    {
        return $this->flasher->render();
    }
}
