<?php
class A { protected $collection = [1]; protected $initialized = true; } class In { public $em; public $k = 1; function __construct() { $this->em = new class {}; } function __sleep(): array { return ["k"]; } } class Out { public $in; function __construct() { $this->in = new In; } } echo serialize(new Out), "\n"; echo serialize([new In, new In]), "\n";
