<?php
$f = fopen("php://memory", "r"); var_dump(get_resource_id($f) === (int) $f, is_int(get_resource_id($f))); try { get_resource_id(1); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }
