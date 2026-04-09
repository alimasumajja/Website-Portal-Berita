<?php
session_start();
session_destroy();
header("Location: /portal_berita/index.php");