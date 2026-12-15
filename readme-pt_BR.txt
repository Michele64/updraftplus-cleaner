=== Cleaner for UpdraftPlus ===
Contributors: michelechesi
Tags: updraftplus, backup, cleanup, maintenance
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.13.7
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Exclui automaticamente backups desatualizados do UpdraftPlus, localmente E no armazenamento remoto (Google Drive, S3, Dropbox, …).

== Description ==

O UpdraftPlus não exclui sozinho seus backups intermediários automáticos (“Backup automático antes da atualização”). Com o tempo, eles consomem os espaços de retenção e empurram os backups regulares para fora. O Cleaner for UpdraftPlus limpa:

* **Backups pré-atualização** – todos, exceto os N mais recentes
* **Backups regulares** – opcional, todos, exceto os N mais recentes
* **Idade mínima** – opcional: os conjuntos só são excluídos se também tiverem mais de X dias
* **Retenção em níveis** – opcional para backups regulares: o backup mais recente de cada dia, semana, mês e ano é mantido, com número ajustável por nível
* **Localmente e remotamente** (Google Drive, Dropbox, S3, FTP, OneDrive, …)

Inclui um modo de simulação para testes seguros. Por segurança, o plugin não faz nada até que as configurações tenham sido salvas uma vez. As configurações ficam em **Configurações → Cleaner for UpdraftPlus**.

Plugin independente – sem afiliação ou endosso do UpdraftPlus ou da Team Updraft. “UpdraftPlus” é uma marca de seus respectivos proprietários.

== Installation ==

1. Baixe o ZIP atual no [repositório do GitHub](https://github.com/Michele64/updraftplus-cleaner/releases)
2. Envie-o em **Plugins → Adicionar novo → Enviar plugin** ou extraia-o em `wp-content/plugins/`
3. Ative o plugin – ele redireciona para a página de configurações
4. Revise as configurações e clique em **Salvar** uma vez; só então a limpeza automática é ativada

As atualizações são obtidas automaticamente do repositório do GitHub – nenhum servidor de atualização separado é necessário.

== Changelog ==

= 2.13.7 =
* Adicionadas traduções para espanhol, português (Brasil), holandês, polonês, japonês e chinês (simplificado).

= 2.13.6 =
* O inglês agora é o idioma de origem (alemão, dinamarquês, italiano e francês como traduções); o verificador de atualizações foi atualizado para a 6.x e o popup “Ver detalhes” agora também recorre ao mesmo idioma (p. ex., de_AT mostra o texto em alemão).

= 2.13.5 =
* O verificador de atualizações agora só é carregado no backend, no cron e no WP-CLI; no frontend isso economiza cerca de 20 arquivos PHP por requisição.

= 2.13.4 =
* Página de configurações: o formulário agora tem mais espaço, as linhas da retenção em níveis não quebram mais; em telas estreitas, o formulário e a visão geral ficam empilhados.

= 2.13.3 =
* Retenção em níveis: os campos de seleção agora mostram “desativado” em vez de “0”.

O histórico detalhado das versões anteriores está no código do plugin (constante UDPC_CHANGELOG) e no [histórico de commits do GitHub](https://github.com/Michele64/updraftplus-cleaner/commits/main).
