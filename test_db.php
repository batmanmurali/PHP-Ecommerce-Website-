<?php

require_once "config/db.php";

echo "<h1>ShopEase Database Test</h1>";

if ($conn) {

    echo "<p style='color:green; font-size:20px;'>
            ✅ Database Connected Successfully
          </p>";

} else {

    echo "<p style='color:red; font-size:20px;'>
            ❌ Database Connection Failed
          </p>";

}

?>