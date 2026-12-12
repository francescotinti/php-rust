<?php
$v = new SensitiveParameterValue([1,2]); try { $v->value = 2; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { var_dump($v->value); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } var_dump(json_encode($v), $v instanceof Stringable);
