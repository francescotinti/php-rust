<?php
class A { protected $collection = [1]; protected $initialized = true; } class PC { public $em; public $c = 2; function __construct() { $this->em = new class {}; } function __serialize(): array { return ["c" => $this->c]; } } echo serialize(new PC), "\n";
