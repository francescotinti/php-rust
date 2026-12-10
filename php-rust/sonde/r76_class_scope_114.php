<?php
function outer() { class InnerK { function f() { return self::class; } } return (new InnerK)->f(); } echo outer();
echo "Done\n";
