<?php
class A { protected $collection = [1]; protected $initialized = true; } try { echo serialize(new class {}); } catch (Exception $e) { echo $e->getMessage(), "\n"; }
