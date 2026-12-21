<?php
namespace {
function f() {}
}
namespace Ns {
function f() {}
}
namespace {
use function Ns\f;
echo "ok";
}
