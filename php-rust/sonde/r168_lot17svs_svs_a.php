<?php
try { serialize(new SensitiveParameterValue(1)); } catch (Exception $e) { echo get_class($e), ": ", $e->getMessage(), "\n", $e->getTraceAsString(), "\n"; }
