<?php
class C { static function a() {} static function b() {} function c() {} function d() {} private function e() {} }
echo new ReflectionClass('C');
interface J {} interface K extends J {}
echo strtok((string)new ReflectionClass('K'), "\n"), "\n";
