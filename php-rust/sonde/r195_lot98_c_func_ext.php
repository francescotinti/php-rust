<?php
foreach (["strlen", "array_map", "preg_match", "json_encode", "mb_strlen", "ctype_digit", "spl_object_id", "date"] as $f) { $r = new ReflectionFunction($f); echo $f, " ", var_export($r->getExtensionName(), true), "\n"; }
function uf() {}
var_dump((new ReflectionFunction("uf"))->getExtensionName());
