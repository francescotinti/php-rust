<?php
spl_autoload_register(function ($c) { echo "load $c\n"; }); try { array_map("Lazy::m", [1]); } catch (TypeError $e) { echo $e->getMessage(); }
