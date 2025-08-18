<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>mogitate</title>
  <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/products.css') }}"/>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playwrite+CA:wght@100..400&display=swap" rel="stylesheet">
</head>

<body>
  <body class="body_form">
  <header class="header">
    <div class="header__inner">
      <a class="header__logo" href="/">
        mogitate
      </a>
    </div>
  </header>

  <main>
    <div class="products_list">
      <div class="products_heading">
        <h2 class="products-list">商品一覧</h2>
      </div>
    </div>
      <form class="form">
        <form action="" method="POST">
          <input  class="textbox" type="text" name=“textbox” placeholder="商品名で検索">
          <input class="search_button" type="submit" name="search" value="検索">
        </form>
    <div class="price_order">
      <div class="price_heading">
        <h3 class="price__order">価格順で表示</h3>
    </div>
    <form class="select_form">
      <form action="detail.html" method="get">
      <style>
        select:invalid { color: #e7e7e7ff; }
        select option { color: black; }
        select option:first-child { color: #e7e7e7ff; }
      </style>
        <select class="select_price" name="select" required>
          <option value="">価格で並べ替え</option>
          <option value="高い順に表示">高い順に表示</option>
          <option value="低い順に表示">低い順に表示</option>
        </select>
      </form>
    <div class="form__button">
      <button class="form__button-submit" type="submit"><a href="{{ route('registration') }}">+商品を追加</a></button>
      </form>
    </div>
  </main>
</body>
</html>