<?php
function leak(#[SensitiveParameter] $pw) { throw new Exception("uncaught"); } leak("topsecret");
