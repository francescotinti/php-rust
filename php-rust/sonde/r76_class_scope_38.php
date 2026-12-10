<?php
class Pc { function f() { return function () { return parent::class; }; } }
echo "Done\n";
