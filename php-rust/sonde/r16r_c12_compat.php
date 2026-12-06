<?php
class A{static function s($a=1,$b){return "A";}} class B extends A{static function s($a=1,$b=2,...$r){return "B".$a.$b;}} echo B::s(),"\n";
echo "#1 declared\n";
