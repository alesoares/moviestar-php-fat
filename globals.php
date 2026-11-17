<?php
  session_start();

  $BASE_URL = "http://" . $_SERVER["SERVER_NAME"] . ":" . $_SERVER["SERVER_PORT"] . rtrim(dirname($_SERVER["REQUEST_URI"]), '/\\') . "/";
