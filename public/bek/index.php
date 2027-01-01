<?php
ini_set('session.save_path', __DIR__ . '/../../sessions');
ini_set('session.gc_maxlifetime', '2592000');
session_set_cookie_params(['lifetime' => 2592000, 'httponly' => true, 'secure' => true, 'samesite' => 'Strict']);
session_start();
$cfg = require __DIR__ . '/../../bek-config.php';
header('X-Robots-Tag: noindex');

if (isset($_GET['chiqish'])) { session_destroy(); header('Location: /bek/'); exit; }

$err = '';
if (!isset($_SESSION['ok']) && ($_POST['parol'] ?? '') !== '') {
    usleep(500000);
    if (password_verify($_POST['parol'], $cfg['hash'])) { $_SESSION['ok'] = true; $_SESSION['csrf'] = bin2hex(random_bytes(16)); header('Location: /bek/'); exit; }
    $err = 'Parol xato';
}

if (empty($_SESSION['ok']) && ($_POST['action'] ?? '') === 'ask') {
    header('Content-Type: application/json');
    http_response_code(401);
    echo json_encode(['answer' => 'Sessiya tugagan. Sahifani yangilab (F5), qayta kiring.']);
    exit;
}
if (!empty($_SESSION['ok']) && ($_POST['action'] ?? '') === 'ask') {
    header('Content-Type: application/json');
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) { http_response_code(403); echo '{"answer":"CSRF xato"}'; exit; }
    session_write_close();
    set_time_limit(320);
    $ch = curl_init('http://127.0.0.1:8791/');
    curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 310,
        CURLOPT_HTTPHEADER => ['X-Token: ' . $cfg['token'], 'Content-Type: application/json'],
        CURLOPT_POSTFIELDS => json_encode(['prompt' => (string)($_POST['prompt'] ?? ''), 'lang' => (string)($_POST['lang'] ?? 'cpp'), 'prev' => (string)($_POST['prev'] ?? ''), 'verdict' => (string)($_POST['verdict'] ?? '')])]);
    $res = curl_exec($ch);
    echo $res !== false ? $res : json_encode(['answer' => 'Xizmat javob bermadi (claude-ask ishlamayapti).']);
    exit;
}
?><!doctype html>
<html lang="uz"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex"><title>Mashq</title>
<style>
body{font:15px system-ui,sans-serif;max-width:860px;margin:2rem auto;padding:0 1rem;background:#111;color:#eee}
textarea,input{width:100%;box-sizing:border-box;background:#1c1c1c;color:#eee;border:1px solid #444;border-radius:6px;padding:.7rem;font:inherit}
textarea{min-height:240px}button{margin-top:.7rem;padding:.7rem 1.4rem;background:#16a34a;color:#fff;border:0;border-radius:6px;font:inherit;cursor:pointer}
select{margin-top:.7rem;padding:.7rem;background:#1c1c1c;color:#eee;border:1px solid #444;border-radius:6px;font:inherit}button:disabled{opacity:.5}pre{background:#1c1c1c;padding:1rem;border-radius:6px;white-space:pre-wrap;word-wrap:break-word}
a{color:#888}.e{color:#f87171}
</style></head><body>
<?php if (empty($_SESSION['ok'])): ?>
<form method="post"><h2>Kirish</h2><input type="password" name="parol" placeholder="Parol" autofocus>
<?php if ($err) echo '<p class="e">'.$err.'</p>'; ?><button>Kirish</button></form>
<?php else: ?>
<p style="text-align:right"><a href="?chiqish=1">Chiqish</a></p>
<h2>Masalani yozing</h2>
<textarea id="p" placeholder="Masala shartini shu yerga tashlang..."></textarea>
<select id="l"><option value="cpp">C++</option><option value="py">Python</option></select>
<button id="b">Yechish</button>
<pre id="o" hidden></pre>
<p id="n" style="white-space:pre-wrap;color:#bbb"></p>
<div id="w" hidden>
<input id="v" placeholder="Ixtiyoriy: xato turi yoki test (masalan: WA test 3, TLE, RE)">
<button id="x" style="background:#dc2626">Xato bo'ldi</button> <button id="c" style="background:#444">Nusxa</button>
</div>
<script>
const $=i=>document.getElementById(i);let last='';
async function ask(prev){
  $('b').disabled=$('x').disabled=true;$('o').hidden=true;$('n').textContent='';
  const f=new FormData();f.append('action','ask');f.append('csrf','<?= $_SESSION['csrf'] ?>');
  const M={full:"Faqat yechim kodini ber, tushuntirish va g'oyasiz.\n\n"};const T="Vaqt limitidan (TLE) oshmasligi uchun masalaning cheklovlariga mos eng optimal algoritmni tanla. ";const R=T+($('l').value==='py'?"Python: sys kutubxonasini UMUMAN ishlatma (import sys yo'q), kiritish uchun faqat input(), chiqarish uchun print(). Kodni imkon qadar juda sodda yoz. Tez ishlashi uchun ma'lumotni bir marta o'qib, oddiy usullar bilan ishla.\n\n":$('l').value==='cpp'?"Kirish/chiqish uchun faqat cin va cout ishlat; scanf, printf, puts, gets, getchar ni ISHLATMA. Kiritishni tekshirma: if(cin>>a), while(cin>>a) kabi tekshiruvlarsiz, oddiy cin>>a yoz (testlar to'g'ri deb hisobla). Kodni imkon qadar juda sodda yoz. Kodning boshiga ios_base::sync_with_stdio(false); cin.tie(0); qo'sh.\n\n":'');f.append('prompt',R+M.full+$('p').value);f.append('lang',$('l').value);
  if(prev){f.append('prev',prev);f.append('verdict',$('v').value);}
  try{const r=await fetch('/bek/',{method:'POST',body:f});const j=await r.json();last=j.answer;$('o').hidden=false;$('o').textContent=last;$('n').textContent=j.note||'';$('w').hidden=false;cp();}
  catch(e){$('o').hidden=false;$('o').textContent='Xato: '+e}
  $('b').disabled=$('x').disabled=false;
}
$('b').onclick=()=>{$('w').hidden=true;$('v').value='';ask('')};
$('x').onclick=()=>ask(last);
function ok(){$('c').textContent='Nusxalandi \u2713';setTimeout(()=>$('c').textContent='Nusxa',2500)}
function cp(){
  const t=last;
  const fb=()=>{const h=()=>{navigator.clipboard.writeText(t).then(ok).catch(()=>{})};
    document.addEventListener('pointerdown',h,{once:true});document.addEventListener('keydown',h,{once:true});window.addEventListener('focus',h,{once:true});
    $('c').textContent='Nusxa (istalgan joyni bosing)'};
  navigator.clipboard.writeText(t).then(ok).catch(fb);
}
$('c').onclick=()=>navigator.clipboard.writeText(last).then(ok);
</script>
<?php endif; ?></body></html>
