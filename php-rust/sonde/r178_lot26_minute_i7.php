<?php
interface d {
 static function B();
}
interface c {
 function b();
}
abstract class a implements d, c { static function b() {} }
