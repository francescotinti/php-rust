<?php
interface a { function b(); } interface c extends a {} class d implements c { static function b() {} } echo "x";
