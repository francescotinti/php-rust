<?php
$g = fn() => static::x; try { $g(); } catch (Error $e) { echo $e->getMessage(),"\n"; } try { new static; } catch (Error $e) { echo $e->getMessage(),"\n"; } try { self::x(); } catch (Error $e) { echo $e->getMessage(),"\n"; } try { echo static::class; } catch (Error $e) { echo $e->getMessage(); }
