<form action="" method="GET">
  <input type="text" name="username">
  <button type="submit">Отправить</button>
</form>
<?php
if(isset($_GET['username'])) :
  $username = trim($_GET['username']);
  if (empty($username)) :
    echo "Введите имя";
  else :
    echo "Привет, " . htmlspecialchars($username) . "!";
  endif;
endif;