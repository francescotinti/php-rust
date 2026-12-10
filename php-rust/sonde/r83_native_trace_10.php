<?php
try { (new ReflectionClass("Nope")); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; }
