<?php
$f = new Fiber(function () {}); var_dump($f, (array)$f, get_object_vars($f)); print_r($f); var_export($f); echo json_encode($f); var_dump(count((new ReflectionObject($f))->getProperties()));
