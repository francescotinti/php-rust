<?php
class A { protected $collection = [1]; protected $initialized = true; } $o = new class extends A {}; try { echo serialize($o); } catch (Exception $e) { echo $e->getMessage(), "\n"; }
