<?php
class A { protected $collection = [1]; protected $initialized = true; } class PC { public $em; function __construct() { $this->em = new class {}; } function __serialize(): array { return ["em" => $this->em]; } } try { echo serialize(new PC), "\n"; } catch (Exception $e) { echo $e->getMessage(), "\n"; }
