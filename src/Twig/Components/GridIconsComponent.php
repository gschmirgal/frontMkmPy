<?php
// src/Twig/Components/GridIconsComponent.php
namespace App\Twig\Components;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent('grid_icons')]
class GridIconsComponent
{
    public array $data = [];
}
