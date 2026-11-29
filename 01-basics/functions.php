<?php

function discount($price, $percent) {
  if (!is_numeric($price) || !is_numeric($percent)) :
    return "Ошибка в значениях";
  endif;
  return $price - $price * $percent / 100;
}

$total = discount(1000, 10);
echo $total . "<br>";
$total = discount(2000, 25);
echo $total . "<br>";

function formatPrice($sum, $currency = "руб.") {
  if (!is_numeric($sum)) :
    return "Ошибка в значениях";
  endif;
  return $sum . " " . $currency;
}
$res = formatPrice(discount(1000, 10));
echo $res . "<br>";
$res = formatPrice(discount(1000, 10), "$");
echo $res . "<br>";
$res = formatPrice(discount("adsdsa", 10));
echo $res . "<br>";
$res = formatPrice("abs");
echo $res . "<br>";

// Насчёт порядка выполнения, я думаю сначала выпонлняется вложенная функция как аргумент, потом выполняется исходная берёт аргумент уже из выполненной функции

$products = [
  ['name' => 'keyboard', 'price' => 1000, 'in_stock' => false],
  ['name' => 'mouse', 'price' => 2000, 'in_stock' => true],
  ['name' => 'microphone', 'price' => 3500, 'in_stock' => false],
  ['name' => 'monitor', 'price' => 700, 'in_stock' => true]    
];

function totalPrice($products) {
  $total_price = 0;
  for ($i = 0; $i < count($products); $i++) :
    $total_price += $products[$i]['price'];
  endfor;
  return $total_price;  
}

function mostExpensive($products) {
  $max_price = $products[0];
  foreach ($products as $product) :
    if ($product['price'] > $max_price['price'] ) :
      $max_price = $product;
    endif;
  endforeach;
  return $max_price;
}

$total_price = formatPrice(totalPrice($products));
echo "Сумма:  " . $total_price;
echo "<br>";  
$max_price = mostExpensive($products);
echo "Самый дорогой: " . $max_price['name'];




