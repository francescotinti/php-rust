<?php
class D { #[\Deprecated("conv")] function __destruct(){ echo "dtor\n"; } } $d=new D; $d=null; echo "mid\n"; set_error_handler(function($n,$s){ throw new ErrorException($s); }); try { $d=new D; $d=null; } catch (Exception $e) { echo "Caught: ", $e->getMessage(), "\n"; } function scope(){ $d=new D; } try { scope(); } catch (Exception $e) { echo "C: ", $e->getMessage(), "\n"; } echo "fin";
