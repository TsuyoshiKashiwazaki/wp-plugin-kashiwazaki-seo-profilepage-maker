# Kashiwazaki SEO ProfilePage Maker

![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-blue.svg)
![PHP](https://img.shields.io/badge/PHP-8.0%2B-purple.svg)
![License](https://img.shields.io/badge/License-GPL--2.0--or--later-green.svg)
![Version](https://img.shields.io/badge/version-1.0.2-blue.svg)

schema.org **ProfilePage / Person** 構造化データを完備した、SEO・E-E-A-T 強化型のプロフィールページ生成プラグインです。人物の知的資産（著作・特許・論文・取材・登壇など）を機械可読化し、Google Knowledge Graph と AI 検索（AI Overviews / Perplexity 等）の双方から認知される Authority Page を作成します。

## 動画で見る

パン教室の先生のプロフィールページを、インストールから公開まで通して作ります。勤め先と働き始めた日を入れると経歴の表ができ、イベントの案内にも同じプロフィールを載せられる様子をご覧ください。

<a href="https://youtu.be/s9O2KxF8_Is"><img src="docs/images/youtube-demo.jpg" alt="Kashiwazaki SEO ProfilePage Maker でプロフィールページを作る実演を YouTube で見る（6分15秒）" width="640"></a>

▶ [YouTubeで動画を見る（6分15秒）](https://youtu.be/s9O2KxF8_Is)

## 主な機能

- **専用プロフィール投稿タイプ**: 管理画面から氏名・肩書・経歴・実績などを 1 ページに集約して作成・管理できます。
- **構造化データ (JSON-LD) 自動出力**: ProfilePage + Person を中核に、学術論文 (ScholarlyArticle)・記事 (Article)・書籍 (Book)・特許・取材・講演・受賞・資格などを schema.org 型でマークアップします。パンくず (BreadcrumbList) は、設定でオンにすると出力します。
- **URL プレフィックスのカスタマイズ**: `/profile/` や `/member/` など、プロフィールページの URL 階層を自由に設定できます（複数プレフィックス対応）。
- **2 種類の並び順**: セクションの並びを「標準」と「動画・趣味を先に」から選べます。ショートコードごとに変えることもできます。
- **カスタムブロック**: ツール紹介などの汎用的な繰り返しコンテンツを追加できます。
- **ショートコード対応**: プロフィール本文や特定セクションをページ内に埋め込めます。動的な日付ショートコードなどとも併用可能です。
- **画像・権限の安全性**: 添付画像の検証や投稿ごとの権限チェックなど、セキュリティに配慮した実装です。

## 動作環境

- WordPress 6.0 以上
- PHP 8.0 以上

## インストール

1. 本プラグインのフォルダ `wp-plugin-kashiwazaki-seo-profilepage-maker` を `wp-content/plugins/` にアップロードします。
2. WordPress 管理画面の「プラグイン」から **Kashiwazaki SEO ProfilePage Maker** を有効化します。
3. 管理メニューに追加される **Kashiwazaki SEO ProfilePage Maker** から、最初のプロフィールを作成します。

## 更新するとき

1.0.1 以前から更新するときは、WordPress の画面で古い版を削除せずに、新しいファイルを上書きしてください。1.0.1 以前は、削除すると入力したプロフィールも消えます。

1.0.2 からは、プラグインを削除しても、入力したプロフィールと設定は残ります。いっしょに消したいときは、削除する前に **設定** タブの「プラグインを削除するとき」で選んでください。

## 使い方

1. 管理メニュー **Kashiwazaki SEO ProfilePage Maker → 新規プロフィール** で氏名・経歴・実績などを入力します。
2. **設定** タブで URL プレフィックスやセクションの並び順を調整します。
3. 公開後、生成された URL（例: `https://example.com/profile/your-slug/`）でプロフィールページを確認します。
4. 必要に応じて Google リッチリザルトテストで構造化データの出力を検証します。

画面の写真を付けたくわしい説明は、[マニュアル](https://tsuyoshikashiwazaki.github.io/wp-plugin-kashiwazaki-seo-profilepage-maker/)にあります（同じものが `docs/` にも入っています）。

## ライセンス

本プラグインは [GPL-2.0-or-later](LICENSE) の下で配布されています。

## 作者

柏崎剛 (Tsuyoshi Kashiwazaki) — <https://www.tsuyoshikashiwazaki.jp/profile/>
