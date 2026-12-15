=== Cleaner for UpdraftPlus ===
Contributors: michelechesi
Tags: updraftplus, backup, cleanup, maintenance
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.13.7
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

古い UpdraftPlus バックアップを、ローカルとリモートストレージ(Google Drive、S3、Dropbox など)の両方から自動的に削除します。

== Description ==

UpdraftPlus は、自動の中間バックアップ(「更新前の自動バックアップ」)を自分では削除しません。時間がたつと保持枠を使い切り、通常バックアップを押し出してしまいます。Cleaner for UpdraftPlus は次をクリーンアップします:

* **更新前バックアップ** – 最新の N 件を除くすべて
* **通常バックアップ** – 任意。最新の N 件を除くすべて
* **最低経過日数** – 任意: セットは、X 日より古い場合にのみ削除されます
* **階層型保持** – 通常バックアップ向けの任意設定: 各日、週、月、年の最新バックアップを保持し、階層ごとの件数を調整可能
* **ローカルとリモートの両方**(Google Drive、Dropbox、S3、FTP、OneDrive など)

安全にテストできるシミュレーションモードを備えています。安全のため、設定を一度保存するまでプラグインは何も行いません。設定は **設定 → Cleaner for UpdraftPlus** にあります。

独立したプラグインです。UpdraftPlus または Team Updraft とは無関係であり、承認も受けていません。「UpdraftPlus」はそれぞれの所有者の商標です。

== Installation ==

1. [GitHub リポジトリ](https://github.com/Michele64/updraftplus-cleaner/releases)から最新の ZIP をダウンロードします
2. **プラグイン → 新規追加 → プラグインのアップロード** からアップロードするか、`wp-content/plugins/` に展開します
3. プラグインを有効化します – 設定ページにリダイレクトされます
4. 設定を確認して **保存** を一度クリックします。そのときに初めて自動クリーンアップが有効になります

更新は GitHub リポジトリから自動的に取得されます。別途の更新サーバーは不要です。

== Changelog ==

= 2.13.7 =
* スペイン語、ポルトガル語(ブラジル)、オランダ語、ポーランド語、日本語、中国語(簡体字)の翻訳を追加しました。

= 2.13.6 =
* 英語がソース言語になりました(ドイツ語、デンマーク語、イタリア語、フランス語は翻訳)。アップデートチェッカーを 6.x にアップグレードし、「詳細を表示」ポップアップは同じ言語へのフォールバックにも対応しました(例: de_AT ではドイツ語のテキストを表示)。

= 2.13.5 =
* アップデートチェッカーは、管理画面、cron、WP-CLI でのみ読み込まれるようになりました。フロントエンドでは 1 リクエストあたり約 20 個の PHP ファイルを節約できます。

= 2.13.4 =
* 設定ページ: フォームの幅が広がり、階層型保持の行が折り返されなくなりました。狭い画面ではフォームと概要が縦に並びます。

= 2.13.3 =
* 階層型保持: 選択フィールドに「0」の代わりに「オフ」と表示されるようになりました。

以前のバージョンの詳しい履歴は、プラグインのコード(定数 UDPC_CHANGELOG)と [GitHub のコミット履歴](https://github.com/Michele64/updraftplus-cleaner/commits/main)にあります。
