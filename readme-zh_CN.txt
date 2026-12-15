=== Cleaner for UpdraftPlus ===
Contributors: michelechesi
Tags: updraftplus, backup, cleanup, maintenance
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.13.7
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

自动删除本地以及远程存储(Google Drive、S3、Dropbox 等)上已过期的 UpdraftPlus 备份。

== Description ==

UpdraftPlus 不会自行删除其自动中间备份(“更新前自动备份”)。随着时间推移,它们会占满保留名额,挤掉常规备份。Cleaner for UpdraftPlus 会清理:

* **更新前备份** – 除最新的 N 个以外的全部
* **常规备份** – 可选,除最新的 N 个以外的全部
* **最短保留天数** – 可选:备份集只有在同时超过 X 天时才会被删除
* **分层保留** – 可选,用于常规备份:保留每天、每周、每月和每年的最新备份,每个层级的数量可调
* **本地和远程**(Google Drive、Dropbox、S3、FTP、OneDrive 等)

内置模拟模式,可安全测试。出于安全考虑,在设置至少保存一次之前,插件不会执行任何操作。设置位于 **设置 → Cleaner for UpdraftPlus**。

独立插件——与 UpdraftPlus 或 Team Updraft 无关联,也未获其认可。“UpdraftPlus”是其各自所有者的商标。

== Installation ==

1. 从 [GitHub 仓库](https://github.com/Michele64/updraftplus-cleaner/releases)下载最新的 ZIP 文件
2. 通过 **插件 → 安装插件 → 上传插件** 上传,或解压到 `wp-content/plugins/`
3. 启用插件——它会重定向到设置页面
4. 检查设置并点击一次 **保存**;只有这样才会启用自动清理

更新会自动从 GitHub 仓库获取,无需单独的更新服务器。

== Changelog ==

= 2.13.7 =
* 新增翻译:西班牙语、葡萄牙语(巴西)、荷兰语、波兰语、日语和简体中文。

= 2.13.6 =
* 英语现为源语言(德语、丹麦语、意大利语和法语为翻译);更新检查器升级到 6.x,“查看详情”弹窗现在也会回退到相同语言(例如 de_AT 显示德语文本)。

= 2.13.5 =
* 更新检查器现在仅在后台、cron 和 WP-CLI 中加载;在前台每个请求可节省约 20 个 PHP 文件。

= 2.13.4 =
* 设置页面:表单现在有更多空间,分层保留的各行不再换行;在窄屏上,表单和概览会上下堆叠。

= 2.13.3 =
* 分层保留:选择字段现在显示“关闭”而不是“0”。

更早版本的详细历史记录在插件代码(常量 UDPC_CHANGELOG)和 [GitHub 提交历史](https://github.com/Michele64/updraftplus-cleaner/commits/main)中。
