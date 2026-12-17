<?php
namespace N; interface I {} echo 1; try { eval('namespace N; class A { use I; }'); } catch (\Error $e) { echo $e->getMessage(), "\n"; } class B { use \stdClass; }
