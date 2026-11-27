  <?php
  $products = [
    ['name' => 'keyboard', 'price' => 1000, 'in_stock' => false],
    ['name' => 'mouse', 'price' => 2000, 'in_stock' => true],
    ['name' => 'microphone', 'price' => 3500, 'in_stock' => false],
    ['name' => 'monitor', 'price' => 700, 'in_stock' => true]    
  ];
  // echo "<pre>";
  // print_r($products);
  // echo "</pre>";
  echo "<br><br>";
  echo "<ul>";
  foreach ($products as $product) :
    echo "<li>" . $product['name'] . " - " . $product['price'] . " руб." . ($product['in_stock'] ? "" : " Нет в наличии") . "</li>";
  endforeach;
  echo "</ul>";

  echo "<br><br>";
  for ($i = 0; $i < count($products); $i++) :
    echo ($i+1) . ". " . $products[$i]['name'] . "<br>";
  endfor;
  $total_price = 0;
  $max_price = $products[0];
  echo "<br><br>";
  for ($i = 0; $i < count($products); $i++) :
    $total_price += $products[$i]['price'];
  endfor;
  foreach ($products as $product) :
    if ($product['price'] > $max_price['price']) {
        $max_price = $product;
    }
  endforeach;
  echo "Цена за все товары: $total_price руб.";
  echo "<br><br>";
  echo "Самый дорогой: " . $max_price['name'] . " (" . $max_price['price'] . " руб.)" ;
  echo "<br><br>";
  $i = 5;
  while ($i > 0) :
    echo $i . "<br>";
    $i--;
  endwhile;