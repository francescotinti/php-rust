<?php
class E extends Exception { function __toString(): string { return "custom"; } } throw new Exception("x", 0, new E("p"));
