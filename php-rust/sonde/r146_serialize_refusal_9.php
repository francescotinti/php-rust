<?php
class A { protected $collection = [1]; protected $initialized = true; } $o = new class { function __serialize(): array { echo "called\n"; return []; } }; try { echo serialize($o); } catch (Exception $e) { echo $e->getMessage(), "\n"; }
