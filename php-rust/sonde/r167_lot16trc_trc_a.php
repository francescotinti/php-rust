<?php
enum Foo { case Bar; } enum B:int { case X=1; } function f(...$a){ echo (new Exception)->getTraceAsString(),"\n"; } f(Foo::Bar, B::X, new stdClass);
