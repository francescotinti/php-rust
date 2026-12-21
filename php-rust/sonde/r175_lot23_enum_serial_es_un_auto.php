<?php
spl_autoload_register(function($c) { echo "load $c\n"; if ($c === "Lz") { eval("enum Lz { case A; }"); } }); var_dump(unserialize('E:4:"Lz:A";'));
