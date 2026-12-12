<?php
$v = new SensitiveParameterValue("s"); $c = clone $v; var_dump($c->getValue(), $c == $v, $c === $v);
