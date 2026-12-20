<?php
abstract class A{abstract function __construct(int $a);} class B extends A{function __construct(int|string $a, $b = 1){}} echo "ok";
