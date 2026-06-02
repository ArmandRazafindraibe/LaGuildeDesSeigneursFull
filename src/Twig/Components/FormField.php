<?php

namespace App\Twig\Components;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent('FormField')]
class FormField
{
    public string $label;
    public string $name;
    public string $type = 'text';
    public ?string $value = null;
    public bool $required = false;
}
