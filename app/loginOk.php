 <?php
if (session_status()===PHP_SESSION_NONE){ session_start(); }
echo !empty($_SESSION['user']['name'])
  ? 'ようこそ、'.htmlspecialchars($_SESSION['user']['name'], ENT_QUOTES,'UTF-8').'様'
  : 'ようこそ、ゲスト様';

            