<?php
enum E { case A; } $x = unserialize('a:2:{i:0;E:3:"E:A";i:1;R:2;}'); var_dump($x); $y = unserialize('a:2:{i:0;E:3:"E:A";i:1;r:2;}'); var_dump($y);
