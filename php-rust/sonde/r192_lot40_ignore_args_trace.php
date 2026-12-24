<?php
ini_set("zend.exception_ignore_args","1"); function f($a){ throw new Exception("x"); } try { f(1); } catch (Exception $e) { echo $e->getTraceAsString(),"\n"; var_dump(isset($e->getTrace()[0]["args"])); } var_dump(ini_get("zend.exception_ignore_args")); ini_restore("zend.exception_ignore_args"); try { f(1); } catch (Exception $e) { echo $e->getTraceAsString(); }
