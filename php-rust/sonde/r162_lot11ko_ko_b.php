<?php
spl_autoload_register(function ($c) { echo "load $c\n"; }); try { constant("Zed::K"); } catch (Error $e) { echo $e->getMessage(), "\n"; } var_dump(defined("Zed::K"), defined("A::B1"));
