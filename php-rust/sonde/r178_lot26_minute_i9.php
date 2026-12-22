<?php
interface base { function b(); }
interface d extends base {}
interface c extends base {}
class a implements d, c { function b() {} }
echo "ok";
