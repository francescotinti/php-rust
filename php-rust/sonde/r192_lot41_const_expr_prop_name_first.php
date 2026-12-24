<?php
class A { public $prop = 42; } class Printer { function __construct() { echo "Printer\n"; } } const A_prop = (new A)->{new Printer ? 'printer' : null};
