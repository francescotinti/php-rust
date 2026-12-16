<?php
class A { protected $collection = [1]; protected $initialized = true; } final class PC { private $em; public $c = 1; function __construct() { $this->em = new class {}; } function __sleep(): array { return ["c"]; } } echo serialize(new PC), "\n";
