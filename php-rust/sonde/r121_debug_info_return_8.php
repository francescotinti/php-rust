<?php
class C { function __debugInfo() { return 1; } } $s = print_r(new C, true); echo "after";
