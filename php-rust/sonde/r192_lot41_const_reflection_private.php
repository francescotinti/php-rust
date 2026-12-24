<?php
class A { private const P = 1; protected const Q = 2; } $r = new ReflectionClass('A'); var_dump($r->getConstant('P'), $r->getConstants());
