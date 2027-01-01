<?php
class T{public $v{get=>1;}public $a;} var_dump(unserialize('O:1:"T":2:{s:1:"a";i:1;s:1:"v";i:2;}'));var_dump(unserialize('a:1:{i:0;O:1:"T":1:{s:1:"v";i:2;}}'));
