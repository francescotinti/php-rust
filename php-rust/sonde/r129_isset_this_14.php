<?php
function gen() { yield isset($this); } foreach (gen() as $v) var_dump($v); class A { function g() { yield isset($this); yield empty($this); } } foreach ((new A)->g() as $v) var_dump($v);
