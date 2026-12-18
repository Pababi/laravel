<?php

namespace App\UseCase\Math;

class Handler
{
    public function __invoke(int $a, int $b, int $c, string $name, string $surname): string
    {

        return $this->quadraticEquation($a, $b, $c, $name, $surname);

    }

    private function quadraticEquation(int $a, int $b, int $c, string $name, string $surname): string
    {
        $d = $b * $b - 4 * $a * $c;
        $result = "Ваша фамилия - " . $surname . "<br>" .
            "Ваше имя - " . $name . "<br>" .
            "a= " . $a . "<br>" .
            "b= " . $b . "<br>" .
            "c= " . $c . "<br>" .
            "d= " . $d . "<br>";


        if ($d < 0) {
            return $result . "D меньше 0<br>Действительных корней нет<br>";
        }

        if ($d == 0) {
            $x = -$b / (2 * $a);
            return $result . "D равно 0<br>x = " . $x . "<br>";
        }

        $sqrtD = sqrt($d);
        $x1 = (-$b + $sqrtD) / (2 * $a);
        $x2 = (-$b - $sqrtD) / (2 * $a);
        return $result . "D больше 0<br>x1 = $x1<br>x2 = $x2<br>";
    }

}
