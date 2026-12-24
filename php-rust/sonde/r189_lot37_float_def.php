<?php
function f(int|float $a=1, float|string $b=1, float|bool $e=-2, string|float|array $h=+3, ?float $n=4, float|null|string $z=null){ var_dump($a,$b,$e,$h,$n,$z); } f(); $g=function(float|string $x=7){ return $x; }; var_dump($g(), (new ReflectionFunction("f"))->getParameters()[1]->getDefaultValue());
