<?php

function redirect($url)
    {
?>
        <script type="text/javascript">
            document.location.href="<?php echo $url; ?>";
        </script>
<?php
    die;
    }

function db_connect($db)
    {
      $db_username = "webUser";
      $db_pw = "kCiNE9gJns(1O_nq";
      $host = "localhost";
      $dblink = new mysqli($host,$db_username,$db_pw,$db); // connect to database
      return $dblink;
    }
?>