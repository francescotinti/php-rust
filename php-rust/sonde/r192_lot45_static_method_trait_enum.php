<?php
trait T { static function ts() { var_dump(isset($this)); } } class U { use T; function k() { $this->ts(); self::ts(); } } (new U)->k(); enum E { case X; static function es() { var_dump(isset($this)); } function k() { $this->es(); self::es(); } } E::X->k();
