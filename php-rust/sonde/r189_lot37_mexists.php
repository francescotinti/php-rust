<?php
class P{ private function pp(){} private static function ps(){} protected function pr(){} function pub(){} } class Ch extends P{} var_dump(method_exists("Ch","pp"), method_exists(new Ch,"pp"), method_exists("Ch","pr"), method_exists("Ch","ps"), method_exists("P","pp"), method_exists("Ch","pub"), method_exists("Ch","nope"));
