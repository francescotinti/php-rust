<?php
spl_autoload_register(function ($c) { echo "load $c\n"; if ($c === "Late") { eval("interface Late {}"); } }); class A { use Late; }
