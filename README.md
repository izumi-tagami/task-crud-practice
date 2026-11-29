## 概要
COACHTECH 教材 Tutorial 11-2「タスク管理APIのCRUD実装」で作成した成果物です。
TaskControllerを作成し、Postmanで動作確認をしました。

## 使用技術
- PHP 8.x
- Laravel 10.x
- REST API（CRUD）
- API Resources、FormRequest（バリデーション）
（**他に使ったものがあれば追記してください**）

## 学んだこと
- TaskControllerにCRUD操作のコードを書けるようになった。
- HTTPデータコードを正しく理解できた。
- PostmanでGET,POST,PUT,DELETEのテストを行い正しく操作できた。

## 動作確認
GET：http://localhost/api/tasks/1（200成功）
POST：http://localhost/api/tasks/（201成功）
PUT:http://localhost/api/tasks/1（200成功）、http://localhost/api/tasks/9999（422）
DELETE：http://localhost/api/tasks/1（204成功）

## 詰まったポイントと解決方法
学習した教材とは少し書き方を変える部分があった。そのまま同じように記述したがハンズオンの要件に合わないと思い、不要な箇所は削除した。
<img width="1277" height="582" alt="スクリーンショット 2026-11-29 133545" src="https://github.com/user-attachments/assets/4434b344-0ba1-4f15-99d6-1db3337fc1b1" />

