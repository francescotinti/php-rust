<?php
class W { public $a = 1; }
foreach (['i:1;xx', 'a:1:{i:0;i:1;}trail', '', 'N;N;', 'b:1;b:0;', 's:3:"abc";;', 'd:0.5; ', 'O:8:"stdClass":1:{s:1:"a";i:1;}x', 'O:1:"W":1:{s:1:"a";i:2;}zz', 'a:2:{i:0;i:1;i:1;i:2;}' . "\n", 'i:1;' . "\0", 'i:5;', 'a:0:{}', 's:0:"";', 'i:1; i:2;'] as $s) { echo json_encode($s), ' => '; var_dump(unserialize($s)); }
var_dump(@unserialize('i:1;xx'), error_get_last()['message'] ?? null); var_dump(unserialize('i:1;xx', ['allowed_classes' => false]), unserialize(false), unserialize(null));
set_error_handler(function($n, $m) { echo "H: $m\n"; return true; }); var_dump(unserialize('b:1;tail'), unserialize('garbage') === false);
