<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests\ContactRequest;

use App\Models\Contact;

class ContactController extends Controller
{
   // 入力ページ表示
    public function index()
    {
        return view('index'); // resources/views/index.blade.php を表示
    }

    // 確認ページ表示
    public function confirm(ContactRequest $request)
    {
        $contact = $request->all();
        // 3つのパーツを結合して 'tel' というキーを作る
        $contact['tel'] = $request->tel1 . $request->tel2 . $request->tel3;
        return view('confirm', compact('contact'));
    }

    // 保存処理 ＆ サンクスページ表示
    public function store(Request $request)
    {
        // 保存用のデータを整理
        $contact = $request->all();
        Contact::create($contact);
        return view('thanks');
    }

}
