<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact Form - Confirm</title>
  <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/confirm.css') }}" />
</head>

<body>
  <header class="header">
    <div class="header__inner">
      <a class="header__logo" href="/">
        FashionablyLate
      </a>
    </div>
  </header>

  <main>
    <div class="confirm__content">
      <div class="confirm__heading">
        <h2>Confirm</h2>
      </div>
      <form class="form" action="/thanks" method="post">
        @csrf
        <div class="confirm-table">
          <table class="confirm-table__inner">
            <tr class="confirm-table__row">
              <th class="confirm-table__header">お名前</th>
              <td class="confirm-table__text">
                <span>{{ $contact['last_name'] }}&nbsp;{{ $contact['first_name'] }}</span>
                <input type="hidden" name="last_name" value="{{ $contact['last_name'] }}" />
                <input type="hidden" name="first_name" value="{{ $contact['first_name'] }}" />
              </td>
            </tr>
            <tr class="confirm-table__row">
              <th class="confirm-table__header">性別</th>
              <td class="confirm-table__text">
                <span>
                  @if($contact['gender'] == '1') 男性
                  @elseif($contact['gender'] == '2') 女性
                  @else その他
                  @endif
                </span>
                <input type="hidden" name="gender" value="{{ $contact['gender'] }}" />
              </td>
            </tr>
            <tr class="confirm-table__row">
              <th class="confirm-table__header">メールアドレス</th>
              <td class="confirm-table__text">
                <span>{{ $contact['email'] }}</span>
                <input type="hidden" name="email" value="{{ $contact['email'] }}" />
              </td>
            </tr>
            <tr class="confirm-table__row">
              <th class="confirm-table__header">電話番号</th>
              <td class="confirm-table__text">
                <span>{{ $contact['tel'] }}</span>
                <input type="hidden" name="tel" value="{{ $contact['tel'] }}" />
              </td>
            </tr>
            <tr class="confirm-table__row">
              <th class="confirm-table__header">住所</th>
              <td class="confirm-table__text">
                <span>{{ $contact['address'] }}</span>
                <input type="hidden" name="address" value="{{ $contact['address'] }}" />
              </td>
            </tr>
            <tr class="confirm-table__row">
              <th class="confirm-table__header">建物名</th>
              <td class="confirm-table__text">
                <span>{{ $contact['building'] }}</span>
                <input type="hidden" name="building" value="{{ $contact['building'] }}" />
              </td>
            </tr>
            <tr class="confirm-table__row">
              <th class="confirm-table__header">お問い合わせの種類</th>
              <td class="confirm-table__text">
                <span>
                  @php
                    $categories = [
                      '1' => '商品のお届けについて',
                      '2' => '商品の交換について',
                      '3' => '商品トラブル',
                      '4' => 'ショップへのお問い合わせ',
                      '5' => 'その他'
                    ];
                  @endphp
                  {{ $categories[$contact['category_id']] ?? '' }}
                </span>
                <input type="hidden" name="category_id" value="{{ $contact['category_id'] ?? '' }}" />
              </td>
            </tr>
            <tr class="confirm-table__row">
              <th class="confirm-table__header">お問い合わせ内容</th>
              <td class="confirm-table__text">
                <span>{{ $contact['detail'] }}</span>
                <input type="hidden" name="detail" value="{{ $contact['detail'] }}" />
              </td>
            </tr>
          </table>
        </div>
        <div class="form__button">
          <button class="form__button-submit" type="submit">送信</button>
          <button class="form__button-back" type="button" onclick="history.back()">修正</button>
        </div>
      </form>
    </div>
  </main>
</body>

</html>