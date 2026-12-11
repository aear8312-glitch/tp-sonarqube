<?php

declare(strict_types=1);

namespace App\Tests;

use App\Classe;
use PHPUnit\Framework\TestCase;

class ClasseTest extends TestCase
{
    public function testAdditionner(): void
    {
        $classe = new Classe();
        $this->assertEquals(5, $classe->additionner(2, 3));
    }
    public function testSoustraire(): void
    {
    $classe = new Classe();
    $this->assertEquals(1, $classe->soustraire(3, 2));
    }
    public function testDiviser(): void
    {
        $classe = new Classe();
        $this->assertEquals(5, $classe->diviser(10, 2));
        $this->assertEquals(2.5, $classe->diviser(5, 2));
    }
}