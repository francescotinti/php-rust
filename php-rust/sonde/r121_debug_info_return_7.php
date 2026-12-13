<?php
class C { function __debugInfo() { return 1; } } function f() { var_dump(new C); } f();
