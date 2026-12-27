<?php
class P { private $pp = 1; protected $pq = 2; public $pr; } class T extends P { private $c = 1; } set_error_handler(function ($no, $s) { echo "[$no] $s\n"; return true; }); foreach (['O:1:"T":1:{s:1:"c";i:3;}', 'O:1:"T":1:{s:2:"pp";i:3;}', 'O:1:"T":1:{s:2:"pq";i:3;}', 'O:1:"T":1:{s:2:"pr";i:3;}', 'O:1:"P":1:{s:2:"pp";i:7;}'] as $s) { var_dump(unserialize($s)); }
