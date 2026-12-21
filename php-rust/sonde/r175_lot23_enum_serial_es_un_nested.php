<?php
enum E { case A; } var_dump(unserialize('a:2:{i:0;E:3:"E:A";i:1;E:3:"E:Z";}')); var_dump(unserialize('a:2:{i:0;E:3:"X:A";i:1;i:1;}'));
