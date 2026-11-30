# validation-app-practice

## 概要
COACHTECH 教材 Tutorial 9-6「バリデーション ハンズオン演習」で作成した成果物です。
LaravelのFormRequestを使用して、ユーザー登録フォームのバリデーション機能を実装しました。名前・メールアドレス・パスワードの入力内容を検証し、不正な入力に対して日本語のエラーメッセージを表示する機能を作成しました。

## 使用技術
- PHP 8.2
- Laravel 10.x
- Laravel Sail
- Docker
- MySQL
- FormRequest / バリデーションルール
- Blade
- ChatGPT（エラー発生時の補助）

## 学んだこと
- FormRequestを使用してバリデーションの処理をコントローラーから分離し、入力チェックのルールを管理する方法
- required、max、email、unique、min、confirmed などのバリデーションルールを使った入力値の検証方法
- messages() でエラーメッセージを日本語にカスタマイズし、Bladeの @error や old() を使ってエラー表示や入力値の保持を行う方法

## 動作確認
1. Dockerを起動する。
2. ターミナルでプロジェクトディレクトリに移動する。

```bash
cd ~/laravel-practice/9-6-5_hands-on/validation-app-practice
```

3. Laravel Sailを起動する。

```bash
./vendor/bin/sail up -d
```

4. ブラウザで以下のURLにアクセスする。

```text
http://localhost/register
```

5. 以下の項目を確認する。
   - 空欄で送信すると、日本語のエラーメッセージが表示される
   - 名前が50文字を超えるとエラーになる
   - メールアドレスの形式が正しくない場合や、登録済みのメールアドレスを入力した場合にエラーになる
   - パスワードが8文字未満の場合や、確認用パスワードと一致しない場合にエラーになる
   - 正しい情報を入力すると、登録完了画面が表示される

6. 動作確認が終了したら、Laravel Sailを停止する。

```bash
./vendor/bin/sail down
```
