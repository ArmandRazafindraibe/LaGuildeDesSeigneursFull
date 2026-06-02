<?php

namespace App\Twig\Components;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use App\Entity\Character;

#[AsTwigComponent]
class CharacterCard
{
    public Character $character;
    public bool $showActions = true;
}
