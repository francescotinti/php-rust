<?php
$v = new SensitiveParameterValue("secret"); var_dump($v); print_r($v); echo "\n"; var_dump($v->getValue());
