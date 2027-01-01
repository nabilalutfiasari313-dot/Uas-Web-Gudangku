<?php
$_SESSION = [];
session_destroy();
go('auth/login');
