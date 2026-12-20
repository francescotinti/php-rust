<?php
class A { public function __construct(public int $v) {} } class B extends A { public function __construct(public string $v) {} } echo "x";
