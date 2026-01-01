<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Category;

class AdminController extends Controller
{
    //
    public function index()
    {
        // 1. お問い合わせデータを取得（まずは全件、後で検索ロジックを追加）
        $contacts = Contact::with('category')->paginate(7);

        // 2. 検索フォームの「お問い合わせの種類」に出すためのデータを取得
        $categories = Category::all();

        // 3. データを admin.blade.php へ渡す
        return view('admin', compact('contacts', 'categories'));
    }

    // 検索ボタンを押したときの処理（FN022）
    public function search(Request $request)
    {
        // 1. カテゴリー選択肢を再取得
        $categories = Category::all();

        // 2. 検索の土台（クエリビルダ）を作成
        $query = Contact::query();

        // 3. 【名前・メール】検索 (FN022)
        if ($request->filled('keyword')) {
            $query->where(function($q) use ($request) {
                $q->where('last_name', 'like', '%' . $request->keyword . '%')
                ->orWhere('first_name', 'like', '%' . $request->keyword . '%')
                ->orWhere('email', 'like', '%' . $request->keyword . '%');
            });
        }
        // 4. 【性別】検索
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        // 5. 【お問い合わせの種類】検索
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // 6. 【日付】検索
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        // 7. 検索結果を7件ずつ取得（重要：appendsを付けることでページ移動しても検索条件が消えません）
        $contacts = $query->with('category')->paginate(7)->appends($request->all());

        return view('admin', compact('contacts', 'categories'));
    }

    public function destroy(Request $request)
    {
        // フォームから送られてきたIDでデータを検索して削除
        Contact::find($request->id)->delete();
        // 管理画面にリダイレクト（戻る）
        return redirect('/admin');
    }

    public function export(Request $request)
    {
        // 1. 検索条件を再現してデータを取得（ページネーションはせず、全件取得）
        $query = Contact::query();
        if ($request->filled('keyword')) {
            $query->where(function($q) use ($request) {
                $q->where('last_name', 'like', '%' . $request->keyword . '%')
                ->orWhere('first_name', 'like', '%' . $request->keyword . '%')
                ->orWhere('email', 'like', '%' . $request->keyword . '%');
                });
            }
        if ($request->filled('gender')) { $query->where('gender', $request->gender); }
        if ($request->filled('category_id')) { $query->where('category_id', $request->category_id); }
        if ($request->filled('date')) { $query->whereDate('created_at', $request->date); }

        $contacts = $query->with('category')->get();
        // 2. CSVのファイル名とヘッダー作成
        $csvHeader = ['お名前', '性別', 'メールアドレス', 'お問い合わせの種類', 'お問い合わせ内容'];
        $csvData = [];

        foreach ($contacts as $contact) {
            $gender = ($contact->gender == 1) ? '男性' : ($contact->gender == 2 ? '女性' : 'その他');
            $csvData[] = [
                $contact->last_name . $contact->first_name,
                $gender,
                $contact->email,
                $contact->category->content,
                $contact->detail,
                ];
            }
            // 3. CSVファイルを生成してレスポンスとして返す
            $response = new \Symfony\Component\HttpFoundation\StreamedResponse(function() use ($csvHeader, $csvData) {
                $handle = fopen('php://output', 'w');
                fputcsv($handle, $csvHeader);
                foreach ($csvData as $row) {
                    fputcsv($handle, $row);
                }
                fclose($handle);
                }, 200, [
                    'Content-Type' => 'text/csv',
                    'Content-Disposition' => 'attachment; filename="contacts_' . date('YmdHis') . '.csv"',
                    ]);
                    return $response;
                


    }
}
