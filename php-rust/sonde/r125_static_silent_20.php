<?php
spl_autoload_register(function ($c) { echo "load $c\n"; }); var_dump(class_exists("Z", false)); try { var_dump(isset(Z::$x)); } catch (Error $e) { echo $e->getMessage(); }
