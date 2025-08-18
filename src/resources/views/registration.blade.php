<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>mogitate</title>
  <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/registration.css') }}"/>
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
    <div class="products_registration">
      <div class="products_heading">
        <h2 class="products-registration">商品登録</h2>
      </div>
      <div class="form__group">
        <div class="form__group-content">
          <div class="form__input--text">
            <label for="name">商品名</label>
            <span class="badge">必須</span>
            <input type="text_name" name="products__name" placeholder="商品名を入力"/>
          </div>
        <div class="form__group">
        <div class="form__group-content">
          <div class="form__input--text">
            <label for="name">値段</label>
            <span class="badge">必須</span>
            <input type="text_price" name="price" placeholder="値段を入力"/>
          </div>
        <div class="form__group">
        <div class="form__group-content">
          <div class="form__input--image">
            <label for="name">商品画像</label>
            <span class="badge">必須</span>
            <input type="file" name="image"/>
          </div>
        <div class="form__group">
        <div class="form__group-content">
          <div class="form__input--box">
            <label for="name">季節</label>
            <span class="badge">必須</span>
            <label for="multi"><font color="red">複数選択可</font></label>
            <input type="checkbox" name="season" value="春"/>春
            <input type="checkbox" name="season" value="夏"/>夏
            <input type="checkbox" name="season" value="秋"/>秋
            <input type="checkbox" name="season" value="冬"/>冬
          </div>
        <div class="form__group">
        <div class="form__group-content">
          <div class="form__input--textarea">
            <label for="name">商品説明</label>
            <span class="badge">必須</span>
            <input type="textarea" name="explanation" placeholder="商品の説明を入力"/>
        <div class="form__button">
          <button type="button" onclick="history.back()">戻る</button>
        </div>
      <form class="registration-button" action="/products" method="post">
      @csrf
        <div class="submit__button">
          <input type="submit" value="登録">
        </div>
      </form>
  </main>
</body>
</html>