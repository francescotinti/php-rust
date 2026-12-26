<?php
class My extends ArrayObject { public $p = 1; protected $q = 2; } $m = new My(["a" => 1]); var_dump($m); print_r($m); var_dump(count((array) $m), json_encode($m), serialize($m) === serialize(unserialize(serialize($m))));
