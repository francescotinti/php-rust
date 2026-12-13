<?php
class U { function login(string $user, #[SensitiveParameter] string $pw) { throw new RuntimeException("bad"); } static function st(#[\SensitiveParameter] $k, $z = 1) { return debug_backtrace(); } }
try { (new U)->login("bob", "hunter2"); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; var_dump($e->getTrace()[0]["args"][1] instanceof SensitiveParameterValue, $e->getTrace()[0]["args"][1]->getValue(), $e->getTrace()[0]["args"][0]); }
$b = U::st("key"); var_dump($b[0]["args"][0]->getValue(), count($b[0]["args"]));
