<?php
if ($_SERVER[HTTP_HOST] != 'localhost') {
    $db['db'] = "globused_wordpress_8";
    $db['user'] = "user";
    $db['pwd'] =  "password";
    $db['server']= "server";
}   else    {
    $db['user'] = "user";
    $db['pwd'] =  "password";
    $db['server']= "localhost";
    $db['db'] = "learn";
}
?>
