<?php
interface d {
 function B();
}
interface c {
 function b();
}
abstract class a implements d, c { }
interface e extends d, c {}
echo "ok";
