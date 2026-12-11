<?php

declare(strict_types=1);

namespace App;

class Classe
{
    public function additionner(int $a, int $b): int
    {
        return $a + $b;
    }
    public function soustraire(int $a, int $b): int
   {
    return $a - $b;
   }
   public function diviser(int $a, int $b): float
   {
    return $a / $b;
   }
}