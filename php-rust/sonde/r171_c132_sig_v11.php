<?php
class A{function __construct(int $a){}} class B extends A{function __construct(string $a, $b){}} class C extends B{function __construct(){}} echo "ok";
