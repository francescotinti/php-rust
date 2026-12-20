<?php
enum E{case X;} enum F: int{case Y=1;} class A{function m(): UnitEnum{return E::X;} function n(): BackedEnum{return F::Y;} function o(): UnitEnum{return F::Y;}} class B extends A{function m(): E{return E::X;} function n(): F{return F::Y;} function o(): F{return F::Y;}} echo "ok";
