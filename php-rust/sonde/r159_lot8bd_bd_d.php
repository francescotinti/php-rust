<?php
spl_autoload_register(function($n) { echo "load $n\n"; if ($n === "Lz") { eval("class Lz { private \$p = 8; }"); } }); $g = function() { return $this->p; }; var_dump((new ReflectionFunction($g->bindTo(null, "Lz") ?? $g))->getClosureScopeClass()?->name); var_dump($g->bindTo(null, "Missing"));
