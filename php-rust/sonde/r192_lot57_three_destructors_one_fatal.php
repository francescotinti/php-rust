<?php
class A { static $max = 0; function __destruct() { if (self::$max-- < 0) { throw new Exception("second"); } $a = new A; throw new Exception("first"); } } try { new A; } catch (Exception $e) { echo $e->getMessage(), "<", $e->getPrevious()?->getMessage(); }
