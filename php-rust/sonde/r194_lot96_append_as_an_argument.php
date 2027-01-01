<?php
class X{ function r(&$t){ $t="ok"; } function v($t){} static function s($t){} function run(){ $a=[]; $this->r($a[]); try{ $this->v($a[]); }catch(Error $e){ echo $e->getMessage(),"\n"; } var_dump($a); } } (new X)->run();
