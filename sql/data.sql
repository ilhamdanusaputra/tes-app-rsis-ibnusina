<!DOCTYPE html>
<html lang="en" dir="ltr">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta name="robots" content="noindex">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Export: tes_app_rsis_ibnusina - mysql - Adminer</title>
<link rel="stylesheet" href="?file=default.css&amp;version=5.4.1">
<link rel='stylesheet' media='(prefers-color-scheme: dark)' href='?file=dark.css&amp;version=5.4.1'>
<meta name='color-scheme' content='light dark'>
<script src='?file=functions.js&amp;version=5.4.1' nonce="MmE5M2M5NjFmZTMwMTA1YmFmZDIxZDEyZjBlZGIwMmM="></script>
<link rel='icon' href='data:image/gif;base64,R0lGODlhEAAQAJEAAAQCBPz+/PwCBAROZCH5BAEAAAAALAAAAAAQABAAAAI2hI+pGO1rmghihiUdvUBnZ3XBQA7f05mOak1RWXrNq5nQWHMKvuoJ37BhVEEfYxQzHjWQ5qIAADs='>
<link rel='apple-touch-icon' href='?file=logo.png&amp;version=5.4.1'>

<body class='ltr nojs adminer'>
<script nonce="MmE5M2M5NjFmZTMwMTA1YmFmZDIxZDEyZjBlZGIwMmM=">mixin(document.body, {onkeydown: bodyKeydown, onclick: bodyClick});
document.body.classList.replace('nojs', 'js');
const offlineMessage = 'You are offline.';
const thousandsSeparator = ',';</script>
<div id='help' class='jush-sql jsonly hidden'></div>
<script nonce="MmE5M2M5NjFmZTMwMTA1YmFmZDIxZDEyZjBlZGIwMmM=">mixin(qs('#help'), {onmouseover: () => { helpOpen = 1; }, onmouseout: helpMouseout});</script>
<div id='content'>
<span id='menuopen' class='jsonly'><button type='submit' name='' title='' class='icon icon-move'><span>menu</span></button></span><script nonce="MmE5M2M5NjFmZTMwMTA1YmFmZDIxZDEyZjBlZGIwMmM=">qs('#menuopen').onclick = event => { qs('#foot').classList.toggle('foot'); event.stopPropagation(); }</script>
<p id="breadcrumb"><a href="?server=mysql">MySQL</a> » <a href='?server=mysql&amp;username=laravel' accesskey='1' title='Alt+Shift+1'>mysql</a> » <a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina">tes_app_rsis_ibnusina</a> » Export
<h2>Export: tes_app_rsis_ibnusina</h2>
<div id='ajaxstatus' class='jsonly hidden'></div>

<form action="" method="post">
<table class="layout">
<tr><th>Output<td><label><input type='radio' name='output' value='text' checked>open</label><label><input type='radio' name='output' value='file'>save</label><label><input type='radio' name='output' value='gz'>gzip</label>
<tr><th>Format<td><label><input type='radio' name='format' value='sql' checked>SQL</label><label><input type='radio' name='format' value='csv'>CSV,</label><label><input type='radio' name='format' value='csv;'>CSV;</label><label><input type='radio' name='format' value='tsv'>TSV</label>
<tr><th>Database<td><select name='db_style'><option><option>USE<option selected>DROP+CREATE<option>CREATE</select><label><input type='checkbox' name='routines' value='1'>Routines</label><label><input type='checkbox' name='events' value='1'>Events</label><tr><th>Tables<td><select name='table_style'><option><option selected>DROP+CREATE<option>CREATE</select><label><input type='checkbox' name='auto_increment' value='1'>Auto Increment</label><label><input type='checkbox' name='triggers' value='1' checked>Triggers</label><tr><th>Data<td><select name='data_style'><option><option>TRUNCATE+INSERT<option selected>INSERT<option>INSERT+UPDATE</select></table>
<p><input type="submit" value="Export">
<input type='hidden' name='token' value='167469:484749'>

<table>
<script nonce="MmE5M2M5NjFmZTMwMTA1YmFmZDIxZDEyZjBlZGIwMmM=">qsl('table').onclick = dumpClick;</script>
<thead><tr><th style='text-align: left;'><label class='block'><input type='checkbox' id='check-tables'>Tables</label><script nonce="MmE5M2M5NjFmZTMwMTA1YmFmZDIxZDEyZjBlZGIwMmM=">qs('#check-tables').onclick = partial(formCheck, /^tables\[/);</script><th style='text-align: right;'><label class='block'>Data<input type='checkbox' id='check-data'></label><script nonce="MmE5M2M5NjFmZTMwMTA1YmFmZDIxZDEyZjBlZGIwMmM=">qs('#check-data').onclick = partial(formCheck, /^data\[/);</script></thead>
<tr><td><label class='block'><input type='checkbox' name='tables[]' value='assessments'>assessments</label><td align='right'><label class='block'><span id='Rows-assessments'></span><input type='checkbox' name='data[]' value='assessments'></label>
<tr><td><label class='block'><input type='checkbox' name='tables[]' value='cache'>cache</label><td align='right'><label class='block'><span id='Rows-cache'></span><input type='checkbox' name='data[]' value='cache'></label>
<tr><td><label class='block'><input type='checkbox' name='tables[]' value='cache_locks'>cache_locks</label><td align='right'><label class='block'><span id='Rows-cache_locks'></span><input type='checkbox' name='data[]' value='cache_locks'></label>
<tr><td><label class='block'><input type='checkbox' name='tables[]' value='clinics'>clinics</label><td align='right'><label class='block'><span id='Rows-clinics'></span><input type='checkbox' name='data[]' value='clinics'></label>
<tr><td><label class='block'><input type='checkbox' name='tables[]' value='doctors'>doctors</label><td align='right'><label class='block'><span id='Rows-doctors'></span><input type='checkbox' name='data[]' value='doctors'></label>
<tr><td><label class='block'><input type='checkbox' name='tables[]' value='failed_jobs'>failed_jobs</label><td align='right'><label class='block'><span id='Rows-failed_jobs'></span><input type='checkbox' name='data[]' value='failed_jobs'></label>
<tr><td><label class='block'><input type='checkbox' name='tables[]' value='job_batches'>job_batches</label><td align='right'><label class='block'><span id='Rows-job_batches'></span><input type='checkbox' name='data[]' value='job_batches'></label>
<tr><td><label class='block'><input type='checkbox' name='tables[]' value='jobs'>jobs</label><td align='right'><label class='block'><span id='Rows-jobs'></span><input type='checkbox' name='data[]' value='jobs'></label>
<tr><td><label class='block'><input type='checkbox' name='tables[]' value='migrations'>migrations</label><td align='right'><label class='block'><span id='Rows-migrations'></span><input type='checkbox' name='data[]' value='migrations'></label>
<tr><td><label class='block'><input type='checkbox' name='tables[]' value='password_reset_tokens'>password_reset_tokens</label><td align='right'><label class='block'><span id='Rows-password_reset_tokens'></span><input type='checkbox' name='data[]' value='password_reset_tokens'></label>
<tr><td><label class='block'><input type='checkbox' name='tables[]' value='patients'>patients</label><td align='right'><label class='block'><span id='Rows-patients'></span><input type='checkbox' name='data[]' value='patients'></label>
<tr><td><label class='block'><input type='checkbox' name='tables[]' value='payment_methods'>payment_methods</label><td align='right'><label class='block'><span id='Rows-payment_methods'></span><input type='checkbox' name='data[]' value='payment_methods'></label>
<tr><td><label class='block'><input type='checkbox' name='tables[]' value='sessions'>sessions</label><td align='right'><label class='block'><span id='Rows-sessions'></span><input type='checkbox' name='data[]' value='sessions'></label>
<tr><td><label class='block'><input type='checkbox' name='tables[]' value='users' checked>users</label><td align='right'><label class='block'><span id='Rows-users'></span><input type='checkbox' name='data[]' value='users' checked></label>
<tr><td><label class='block'><input type='checkbox' name='tables[]' value='visits'>visits</label><td align='right'><label class='block'><span id='Rows-visits'></span><input type='checkbox' name='data[]' value='visits'></label>
<script nonce="MmE5M2M5NjFmZTMwMTA1YmFmZDIxZDEyZjBlZGIwMmM=">ajaxSetHtml('?server=mysql&username=laravel&db=tes_app_rsis_ibnusina&script=db');</script>
</table>
</form>
<p><a href='?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;dump=cache%25'>cache</a></div>

<div id='foot' class='foot'>
<div id='menu'>
<h1><a href='https://www.adminer.org/' target="_blank" rel="noreferrer noopener" id='h1'><img src='?file=logo.png&amp;version=5.4.1' width='24' height='24' alt='' id='logo'>Adminer</a> <span class='version'>5.4.1 <a href='https://www.adminer.org/#download' target="_blank" rel="noreferrer noopener" id='version'></a></span></h1>
<form action='' method='post'>
<div id='lang'><label>Language: <select name='lang'><option value="en" selected>English<option value="ar">العربية<option value="bg">Български<option value="bn">বাংলা<option value="bs">Bosanski<option value="ca">Català<option value="cs">Čeština<option value="da">Dansk<option value="de">Deutsch<option value="el">Ελληνικά<option value="es">Español<option value="et">Eesti<option value="fa">فارسی<option value="fi">Suomi<option value="fr">Français<option value="gl">Galego<option value="he">עברית<option value="hi">हिन्दी<option value="hu">Magyar<option value="id">Bahasa Indonesia<option value="it">Italiano<option value="ja">日本語<option value="ka">ქართული<option value="ko">한국어<option value="lt">Lietuvių<option value="lv">Latviešu<option value="ms">Bahasa Melayu<option value="nl">Nederlands<option value="no">Norsk<option value="pl">Polski<option value="pt">Português<option value="pt-br">Português (Brazil)<option value="ro">Limba Română<option value="ru">Русский<option value="sk">Slovenčina<option value="sl">Slovenski<option value="sr">Српски<option value="sv">Svenska<option value="ta">த‌மிழ்<option value="th">ภาษาไทย<option value="tr">Türkçe<option value="uk">Українська<option value="uz">Oʻzbekcha<option value="vi">Tiếng Việt<option value="zh">简体中文<option value="zh-tw">繁體中文</select><script nonce="MmE5M2M5NjFmZTMwMTA1YmFmZDIxZDEyZjBlZGIwMmM=">qsl('select').onchange = function () { this.form.submit(); };</script></label> <input type='submit' value='Use' class='hidden'>
<input type='hidden' name='token' value='114735:273295'>
</div>
</form>
<script src='?file=jush.js&amp;version=5.4.1' nonce="MmE5M2M5NjFmZTMwMTA1YmFmZDIxZDEyZjBlZGIwMmM=" defer></script>
<script nonce="MmE5M2M5NjFmZTMwMTA1YmFmZDIxZDEyZjBlZGIwMmM=">
var jushLinks = { sql:{
	"?server=mysql&username=laravel&db=tes_app_rsis_ibnusina&table=$&": /\b(assessments|cache|cache_locks|clinics|doctors|failed_jobs|job_batches|jobs|migrations|password_reset_tokens|patients|payment_methods|sessions|users|visits)\b/g
}
};
jushLinks.bac = jushLinks.sql;
jushLinks.bra = jushLinks.sql;
jushLinks.sqlite_quo = jushLinks.sql;
jushLinks.mssql_bra = jushLinks.sql;
</script>
<script nonce="MmE5M2M5NjFmZTMwMTA1YmFmZDIxZDEyZjBlZGIwMmM=">syntaxHighlighting('8.4', 'mysql');</script>
<form action=''>
<p id='dbs'>
<input type='hidden' name='server' value='mysql'>
<input type='hidden' name='username' value='laravel'>
<label title='Database'>DB: <select name='db'><option value=""><option>information_schema<option>performance_schema<option selected>tes_app_rsis_ibnusina</select><script nonce="MmE5M2M5NjFmZTMwMTA1YmFmZDIxZDEyZjBlZGIwMmM=">mixin(qsl('select'), {onmousedown: dbMouseDown, onchange: dbChange});</script>
</label><input type='submit' value='Use' class='hidden'>
<input type='hidden' name='dump' value=''>
</p></form>
<p class='links'>
<a href='?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;sql='>SQL command</a>
<a href='?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;import='>Import</a>
<a href='?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;dump=' id='dump' class='active '>Export</a>
<a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;create=">Create table</a>
<ul id='tables'><script nonce="MmE5M2M5NjFmZTMwMTA1YmFmZDIxZDEyZjBlZGIwMmM=">mixin(qs('#tables'), {onmouseover: menuOver, onmouseout: menuOut});</script>
<li><a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;select=assessments" class='select' title='Select data'>select</a> <a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;table=assessments" class='structure' title='Show structure'>assessments</a>
<li><a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;select=cache" class='select' title='Select data'>select</a> <a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;table=cache" class='structure' title='Show structure'>cache</a>
<li><a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;select=cache_locks" class='select' title='Select data'>select</a> <a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;table=cache_locks" class='structure' title='Show structure'>cache_locks</a>
<li><a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;select=clinics" class='select' title='Select data'>select</a> <a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;table=clinics" class='structure' title='Show structure'>clinics</a>
<li><a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;select=doctors" class='select' title='Select data'>select</a> <a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;table=doctors" class='structure' title='Show structure'>doctors</a>
<li><a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;select=failed_jobs" class='select' title='Select data'>select</a> <a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;table=failed_jobs" class='structure' title='Show structure'>failed_jobs</a>
<li><a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;select=job_batches" class='select' title='Select data'>select</a> <a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;table=job_batches" class='structure' title='Show structure'>job_batches</a>
<li><a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;select=jobs" class='select' title='Select data'>select</a> <a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;table=jobs" class='structure' title='Show structure'>jobs</a>
<li><a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;select=migrations" class='select' title='Select data'>select</a> <a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;table=migrations" class='structure' title='Show structure'>migrations</a>
<li><a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;select=password_reset_tokens" class='select' title='Select data'>select</a> <a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;table=password_reset_tokens" class='structure' title='Show structure'>password_reset_tokens</a>
<li><a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;select=patients" class='select' title='Select data'>select</a> <a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;table=patients" class='structure' title='Show structure'>patients</a>
<li><a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;select=payment_methods" class='select' title='Select data'>select</a> <a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;table=payment_methods" class='structure' title='Show structure'>payment_methods</a>
<li><a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;select=sessions" class='select' title='Select data'>select</a> <a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;table=sessions" class='structure' title='Show structure'>sessions</a>
<li><a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;select=users" class='select' title='Select data'>select</a> <a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;table=users" class='structure' title='Show structure'>users</a>
<li><a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;select=visits" class='select' title='Select data'>select</a> <a href="?server=mysql&amp;username=laravel&amp;db=tes_app_rsis_ibnusina&amp;table=visits" class='structure' title='Show structure'>visits</a>
</ul>
</div>
<form action="" method="post">
<p class="logout">
<span>laravel
</span>
<input type="submit" name="logout" value="Logout" id="logout">
<input type='hidden' name='token' value='466082:194306'>
</form>
</div>

<script nonce="MmE5M2M5NjFmZTMwMTA1YmFmZDIxZDEyZjBlZGIwMmM=">setupSubmitHighlight(document);</script>
