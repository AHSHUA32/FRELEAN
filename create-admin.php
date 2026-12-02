<?php
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require 'config.php';$email=getenv('ADMIN_EMAIL');$password=getenv('ADMIN_PASSWORD');if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password?:'')<12)exit("Set ADMIN_EMAIL and ADMIN_PASSWORD (12+ characters).\n");if(q('SELECT id FROM users WHERE email=?',[$email])->fetch())exit("Account already exists; unchanged.\n");q('INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)',['System Administrator',$email,password_hash($password,PASSWORD_DEFAULT),'admin']);echo "Admin created.\n";
