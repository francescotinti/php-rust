<?php
class A { protected $collection = [1]; protected $initialized = true; } $o = new stdClass; $o->x = new class {}; try { echo serialize($o); } catch (Exception $e) { echo $e->getMessage(), "\n"; }
