<?php
try { serialize([1, [new SensitiveParameterValue("x")]]); } catch (Exception $e) { echo get_class($e), ": ", $e->getMessage(), "\n", $e->getTraceAsString(), "\n"; }
