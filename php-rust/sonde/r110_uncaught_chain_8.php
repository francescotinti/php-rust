<?php
class E extends Exception { function __toString(): string { return "custom"; } } throw new E("x", 0, new Exception("p"));
