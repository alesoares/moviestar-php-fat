<?php

  ob_start();
  session_start();

  $BASE_URL = "http://" . $_SERVER["HTTP_HOST"] . rtrim(dirname($_SERVER["REQUEST_URI"]), '/\\') . "/";
