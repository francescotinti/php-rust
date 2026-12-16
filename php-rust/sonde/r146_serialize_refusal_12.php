<?php
class A { protected $collection = [1]; protected $initialized = true; } class PC { public $f; public $c = 1; function __construct() { $this->f = function () {}; } function __sleep(): array { return ["c"]; } } echo serialize(new PC), "\n";
