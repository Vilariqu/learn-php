<?php
/*
vilariqu@pop-os:~/learn/php$ mkdir 01-basics
vilariqu@pop-os:~/learn/php$ cd 01-basics
vilariqu@pop-os:~/learn/php/01-basics$ touch card.php
*/

CONST SHOP_NAME = 'FUNPAY';
$item = 'Аккаунт';
$price = 2000;
$discount = 10;
$total = $price - $price * $discount / 100;
$instock = false;
$rating = 3.66;

echo "<h1>". SHOP_NAME . "</h1>";
echo "<br>";
echo "Товар: $item";
echo "<br>";
echo "Цена: " . $price . " руб";
echo "<br>";
echo "Цена со скидкой: $total руб";
echo "<br>";
echo "В наличии: " . ($instock ? "Да" : "Нет");
echo "<br>";
echo "Рейтинг: $rating";
echo "<br>";
echo "<br>";
var_dump("10" + 5);
echo "<br>";
var_dump("10" . 5);
echo "<br>";
var_dump($rating);


/*
Отвечал же уже, что php при сложении строки с числом смотрит в строку и если там только число то он парсит его как число и даёт вывод в типе переменной числа
во втором случае использовали конкотанацию строк и просто сложили 10+5 5 запарсило как строку
в третьем вот тяжелоЮ я не заню почему он вывел float(3.660000000000000142108547152020037174224853515625) , ну сам float это тип переменной который на дробное указывает


vilariqu@pop-os:~/learn/php/01-basics$ /opt/lampp/bin/php -S localhost:8000
[Mon Nov 16 04:27:44 2026] PHP 8.1.25 Development Server (http://localhost:8000) started
[Mon Nov 16 04:34:08 2026] [::1]:35708 Accepted
[Mon Nov 16 04:34:08 2026] [::1]:35708 [404]: GET / - No such file or directory
[Mon Nov 16 04:34:08 2026] [::1]:35708 Closing
переименовал в index.php
^Cvilariqu@pop-os:~/learn/php/01-basics$ /opt/lampp/bin/php -S localhost:8000
[Mon Nov 16 04:34:47 2026] PHP 8.1.25 Development Server (http://localhost:8000) started
[Mon Nov 16 04:34:53 2026] [::1]:51316 Accepted
[Mon Nov 16 04:34:53 2026] [::1]:51316 [200]: GET /
[Mon Nov 16 04:34:53 2026] [::1]:51316 Closing 

vilariqu@pop-os:~/learn/php/01-basics$ git add .
vilariqu@pop-os:~/learn/php/01-basics$ git commit -m "Этап 1: Работа с переменными"
[master eba5d76] Этап 1: Работа с переменными
 1 file changed, 54 insertions(+)
 create mode 100644 01-basics/index.php
vilariqu@pop-os:~/learn/php/01-basics$
*/


