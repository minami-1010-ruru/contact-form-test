<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    {{-- CSSファイルの読み込み --}}
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <div class="header">
        <div class="header-left"></div>
        <h1>FashionablyLate</h1>
        <div class="header-right">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">logout</button>
        </form>
        </div>
        </div>
    </div>

    <div class="content">
        <h2>Admin</h2>

        {{-- 検索フォーム --}}
        <form class="search-form" action="/search" method="GET">
            <input type="text" name="keyword" placeholder="名前やメールアドレスを入力してください" value="{{ request('keyword') }}">
            <select name="gender">
                <option value="">性別</option>
                <option value="1" {{ request('gender') == '1' ? 'selected' : '' }}>男性</option>
                <option value="2" {{ request('gender') == '2' ? 'selected' : '' }}>女性</option>
                <option value="3" {{ request('gender') == '3' ? 'selected' : '' }}>その他</option>
            </select>
            <select name="category_id">
                <option value="">お問い合わせの種類</option>
                @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->content }}
                </option>
                @endforeach
            </select>
            <input type="date" name="date" value="{{ request('date') }}">
            <button type="submit" class="search-btn">検索</button>
            <a href="/reset" class="reset-btn">リセット</a>
        </form>

        <div class="admin-tools">
            <a href="{{ url('/export?' . http_build_query(request()->query())) }}" class="export-btn">エクスポート</a>
            <div class="pagination">
                {{ $contacts->links() }}
            </div>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>お名前</th>
                    <th>性別</th>
                    <th>メールアドレス</th>
                    <th>お問い合わせの種類</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($contacts as $contact)
                <tr>
                    <td>{{ $contact->last_name }} {{ $contact->first_name }}</td>
                    <td>
                        @if($contact->gender == 1) 男性
                        @elseif($contact->gender == 2) 女性
                        @else その他
                        @endif
                    </td>
                    <td>{{ $contact->email }}</td>
                    <td>{{ $contact->category->content }}</td>
                    <td>
                        <button class="detail-btn" onclick='openModal(@json($contact))'>詳細</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- モーダル --}}
    <div id="modal" class="modal-layer">
        <div class="modal-content">
            <button type="button" class="modal-close" onclick="closeModal()">×</button>
            <table class="modal-table">
                <tr><th>お名前</th><td id="modal-name"></td></tr>
                <tr><th>性別</th><td id="modal-gender"></td></tr>
                <tr><th>メールアドレス</th><td id="modal-email"></td></tr>
                <tr><th>電話番号</th><td id="modal-tel"></td></tr>
                <tr><th>住所</th><td id="modal-address"></td></tr>
                <tr><th>建物名</th><td id="modal-building"></td></tr>
                <tr><th>お問い合わせの種類</th><td id="modal-category"></td></tr>
                <tr><th>お問い合わせ内容</th><td id="modal-detail"></td></tr>
            </table>
            
            <form action="/delete" method="POST">
                @csrf
                <input type="hidden" name="id" id="modal-id">
                <button type="submit" class="delete-btn">削除</button>
            </form>
        </div>
    </div>

    <script>
        function openModal(contact) {
            document.getElementById('modal-name').innerText = contact.last_name + ' ' + contact.first_name;
            document.getElementById('modal-email').innerText = contact.email;
            document.getElementById('modal-tel').innerText = contact.tel;
            document.getElementById('modal-address').innerText = contact.address;
            document.getElementById('modal-building').innerText = contact.building || '';
            document.getElementById('modal-category').innerText = contact.category.content;
            document.getElementById('modal-detail').innerText = contact.detail;
            document.getElementById('modal-id').value = contact.id;
            
            let genderText = (contact.gender == 1) ? '男性' : (contact.gender == 2 ? '女性' : 'その他');
            document.getElementById('modal-gender').innerText = genderText;

            document.getElementById('modal').classList.add('is-open');
        }

        function closeModal() {
            document.getElementById('modal').classList.remove('is-open');
        }
    </script>
</body>
</html>