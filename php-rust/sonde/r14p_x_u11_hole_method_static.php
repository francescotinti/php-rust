<?php
class K{static function s(int $a,int ...$r){} }
class L extends K{}
L::s(x:1,y:"q");
