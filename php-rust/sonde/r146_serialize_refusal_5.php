<?php
class A { protected $collection = [1]; protected $initialized = true; } try { echo serialize([1, [new class {}]]); } catch (Exception $e) { echo $e->getMessage(), "\n"; }
