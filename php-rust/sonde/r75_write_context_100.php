<?php
class P3 { function f() { return parent::class; } } (new P3)->f();
echo "Done\n";
