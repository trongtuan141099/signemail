<?php
declare(strict_types=1);

// Shared card artwork keeps the editor, PNG and online card in sync.
const TT_CARD_THEMES = [
    'minimal'=>'Tối giản doanh nhân','gradient'=>'Hiện đại gradient','tech'=>'Công nghệ đêm','classic'=>'Thanh lịch cổ điển',
    'atelier'=>'Atelier ánh kim','folio'=>'Ấn phẩm kiến trúc','ribbon'=>'Dải lụa sáng tạo','botanic'=>'Studio thảo mộc'
];
function tt_card_styles(): void { ?>
<style id="tt-card-styles">
.tt-card{--accent:#0d9488;box-sizing:border-box;width:100%;background:#fff;color:#162d39;border:1px solid #d5e2e0;border-top:6px solid var(--accent);border-radius:16px;padding:clamp(18px,4vw,34px);display:flex;align-items:center;justify-content:space-between;gap:16px;text-align:left;font:15px/1.45 Arial,sans-serif;overflow-wrap:anywhere}
.tt-card .identity{min-width:0;flex:1}.tt-card strong,.tt-card span{display:block}.tt-card strong{font-size:clamp(21px,3vw,31px);line-height:1.18;margin:.24em 0}.tt-card .org{font-size:12px;letter-spacing:.08em;text-transform:uppercase;font-weight:bold}.tt-card .contact{font-size:13px;margin-top:12px}.tt-card .card-qr{flex:none;width:29%;max-width:150px;background:white}.card-qr svg{display:block;width:100%;height:auto}
.tt-card.gradient{background:linear-gradient(120deg,#17333f,var(--accent));color:white;border:0;text-shadow:0 1px 3px #122735}.tt-card.tech{background:#132331;color:#f1fffc;border:0;border-left:8px solid var(--accent);border-radius:4px;font-family:Consolas,monospace}.tt-card.classic{background:#fffaf1;border:4px double var(--accent);border-radius:1px;font-family:Georgia,serif}.tt-card.classic .org{letter-spacing:.13em}
.tt-card.atelier{background:#282324;color:#f9ead4;border:4px double #c7a778;border-radius:0;font-family:Georgia,serif}.atelier .org{color:#dfc18e}.atelier .identity{border-bottom:1px solid #b29a76;padding-bottom:.6em}
.tt-card.folio{background:#fffdf5;border:1px solid #283236;border-bottom:10px solid var(--accent);border-radius:0}.folio .org{border-bottom:2px solid #283236;padding-bottom:.5em}.folio strong{font-family:Georgia,serif}
.tt-card.ribbon{background:linear-gradient(112deg,#fff5ef 0%,#fff5ef 68%,var(--accent) 68%,var(--accent) 82%,#263641 82%);border:0;border-radius:5px}.ribbon .identity{background:#fff5ef;padding:4px}
.tt-card.botanic{background:#eff3e7;border:1px solid #9eaf91;border-left:12px solid var(--accent);border-radius:30px 3px 30px 3px;font-family:Georgia,serif}.botanic strong{font-style:italic;color:#284532}
</style>
<?php }
function tt_card_markup(): void { ?>
<div class="tt-card" id="business-card"><div class="identity"><span class="org" data-line="company"></span><strong data-line="name"></strong><span data-line="title"></span><div class="contact"><span data-line="phone"></span><span data-line="email"></span></div></div><div class="card-qr" hidden></div></div>
<?php }
function tt_card_script(): void { ?>
<script>
const cardFields = {name:'Họ tên',title:'Chức danh',company:'Công ty',phone:'Số điện thoại',email:'Email',website:'Website',address:'Địa chỉ',zalo:'Zalo',facebook:'Facebook',linkedin:'LinkedIn',note:'Ghi chú'};
const cardThemes = <?= json_encode(TT_CARD_THEMES, JSON_UNESCAPED_UNICODE) ?>;
function cleanCard(raw) {
    if (!raw || typeof raw !== 'object' || Array.isArray(raw)) throw Error('Dữ liệu danh thiếp không hợp lệ.');
    const card = {};
    for (const key of Object.keys(cardFields)) {
        const value = raw[key] ?? '';
        if (typeof value !== 'string' || value.length > 300) throw Error('Trường '+cardFields[key]+' quá dài hoặc không hợp lệ.');
        card[key] = value.trim();
    }
    if (!card.name) throw Error('Nhập họ tên để tạo danh thiếp.');
    if (card.phone && !/^\+?[\d ()-]{3,24}$/.test(card.phone)) throw Error('Kiểm tra số điện thoại liên hệ.');
    if (card.email && !/^[^\s@,;]+@[^\s@,;]+\.[^\s@,;]+$/.test(card.email)) throw Error('Kiểm tra địa chỉ email.');
    for (const key of ['website','zalo','facebook','linkedin']) {
        if (!card[key]) continue;
        if (key==='zalo' && /^\+?\d{8,15}$/.test(card[key])) card[key]='https://zalo.me/'+card[key].replace('+','');
        let url;
        try {url=new URL(card[key]);} catch {}
        if (!url || !['https:','http:'].includes(url.protocol) || url.username || url.password) throw Error('Nhập URL https:// hợp lệ cho '+cardFields[key]+'.');
        card[key]=url.href;
    }
    card.theme = Object.hasOwn(cardThemes,raw.theme) ? raw.theme : 'minimal';
    card.color = /^#[\da-f]{6}$/i.test(raw.color) ? raw.color : '#0d9488';
    return card;
}
function paintCard(card) {
    const box=document.getElementById('business-card');
    box.className='tt-card '+card.theme;
    box.style.setProperty('--accent',card.color);
    for(const line of box.querySelectorAll('[data-line]')) line.textContent=card[line.dataset.line];
}
function downloadFile(blob, filename) {
    const a=document.createElement('a');
    a.href=URL.createObjectURL(blob); a.download=filename; a.click();
    setTimeout(()=>URL.revokeObjectURL(a.href),60000);
}
</script>
<?php }
if (defined('TT_CARD_EDITOR')) return;
header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');
header('X-Robots-Tag: noindex, nofollow');
?>
<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="referrer" content="no-referrer"><title>Danh thiếp điện tử | TT-Hub</title>
<?php tt_card_styles(); ?>
<style>
*{box-sizing:border-box}body{margin:0;background:#eff6f5;color:#183333;font:16px/1.55 system-ui,sans-serif}main{width:min(100% - 28px,510px);margin:clamp(20px,7vh,72px) auto}section{background:white;border-radius:15px;padding:18px;margin-top:12px}h1{font-size:1.15rem;margin:0 0 12px}#actions{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}a,button{font:inherit;color:#075e54}#actions a,button{padding:10px;border-radius:8px;text-align:center;background:#e8f5f2;text-decoration:none;border:0;cursor:pointer}button{width:100%;background:#096d60;color:white;margin-top:14px;font-weight:650}#details p{overflow-wrap:anywhere;white-space:pre-line}.banner{display:block;margin:20px auto;text-align:center;font-size:.9rem}#message:empty{display:none}
#profile{background:#fff;border:1px solid #d7e3df;border-radius:22px;overflow:hidden;box-shadow:0 18px 55px #20372e15}#profile .tt-card{min-height:168px;padding:30px}#actions{grid-template-columns:repeat(auto-fit,minmax(80px,1fr));gap:10px}#actions a{background:transparent;font-size:.84rem;font-weight:650;display:grid;justify-items:center;align-content:start;gap:6px;padding:6px 2px}#actions i{display:grid;place-items:center;border-radius:15px;width:42px;height:42px;background:#116656;color:white;font:700 14px Arial}#actions .zalo i,#actions .facebook i{background:#1269d4}#actions .linkedin i{background:#0a66a4}#actions svg{width:20px;height:20px}#profile section{margin:0;padding:20px}#profile summary{padding:12px 0;cursor:pointer;font-weight:650}#profile details{margin:16px 0 4px;border-block:1px solid #dce8e3}#details dl{margin:0 0 15px}#details dt{color:#57706b;font-size:.8rem}#details dd{margin:0 0 8px;overflow-wrap:anywhere;white-space:pre-line}#save-contact{min-height:46px}#actions:empty{display:none}
</style>
<script defer src="https://cdn.jsdelivr.net/npm/lz-string@1.5.0/libs/lz-string.min.js"></script></head><body><main>
<p id="message" role="status">Đang mở danh thiếp…</p><div id="profile" hidden><?php tt_card_markup(); ?><section><h1>Liên hệ trực tiếp</h1><div id="actions"></div><button id="save-contact">Lưu vào danh bạ (.vcf)</button><details id="details"><summary>Chi tiết danh thiếp</summary><dl></dl></details></section></div>
<a class="banner" href="qr-barcode-vcard.php#vcard">Tạo danh thiếp điện tử &amp; mã QR miễn phí tại TT-Hub.io.vn</a></main>
<?php tt_card_script(); ?>
<script>
function makeVcf(c) {
    const esc=v=>v.replaceAll('\\','\\\\').replace(/\r\n|\r|\n/g,'\\n').replace(/[,;]/g,ch=>'\\'+ch);
    const lines=['BEGIN:VCARD','VERSION:3.0','N:'+esc(c.name)+';;;;','FN:'+esc(c.name)];
    for(const [key,prop] of Object.entries({company:'ORG',title:'TITLE',phone:'TEL;TYPE=CELL',email:'EMAIL;TYPE=INTERNET',website:'URL',note:'NOTE'}))
        if(c[key]) lines.push(prop+':'+esc(c[key]));
    if(c.address) lines.push('ADR;TYPE=WORK:;;'+esc(c.address)+';;;;');
    for(const key of ['zalo','linkedin','facebook']) if(c[key]) lines.push('URL:'+esc(c[key]));
    lines.push('END:VCARD');
    const encoder=new TextEncoder();
    return lines.map(line=>{
        let folded='',length=0;
        for(const ch of line){const bytes=encoder.encode(ch).length;if(length+bytes>75){folded+='\r\n ';length=1;}folded+=ch;length+=bytes;}
        return folded;
    }).join('\r\n')+'\r\n';
}
document.addEventListener('DOMContentLoaded',()=>{
    const msg=document.getElementById('message');
    try {
        const token=new URLSearchParams(location.hash.slice(1)).get('data') || new URLSearchParams(location.search).get('data');
        if(!token || token.length>3000 || !/^[\w+$ -]+$/.test(token)) throw Error('Liên kết thiếu dữ liệu hoặc đã bị cắt. Hãy quét lại mã QR gốc.');
        if(!window.LZString) throw Error('Chưa tải được bộ đọc danh thiếp. Hãy kiểm tra kết nối rồi tải lại.');
        const json=LZString.decompressFromEncodedURIComponent(token);
        if(!json || json.length>6500) throw Error('Không đọc được dữ liệu danh thiếp.');
        const c=cleanCard(JSON.parse(json)); paintCard(c);
        const initials=c.name.split(/\s+/u);
        const badge=document.createElement('span');badge.textContent=[initials[0],...(initials.length>1?initials.slice(-1):[])].map(word=>Array.from(word)[0]).join('').toLocaleUpperCase('vi');
        badge.setAttribute('aria-hidden','true');badge.style.cssText='align-self:flex-start;border:1px solid currentColor;padding:10px;border-radius:50%;font:bold 19px Georgia';
        document.getElementById('business-card').append(badge);
        const paths={phone:'M6 3h3l2 5-2 2a14 14 0 0 0 5 5l2-2 5 2v3c0 2-2 3-4 2C10 18 5 13 3 6c0-2 1-3 3-3Z',email:'M3 5h18v14H3z M3 6l9 7 9-7',website:'M12 2a10 10 0 1 0 .01 0z M2 12h20 M12 2c-6 5-6 15 0 20 6-5 6-15 0-20Z'};
        for(const [key,label,url] of [['phone','Gọi điện',c.phone&&'tel:'+c.phone.replace(/[ ()-]/g,'')],['zalo','Nhắn Zalo',c.zalo],['email','Gửi email',c.email&&'mailto:'+encodeURIComponent(c.email)],['website','Website',c.website],['facebook','Facebook',c.facebook],['linkedin','LinkedIn',c.linkedin]]) {
            if(!url)continue;
            const icon=document.createElement('i');icon.setAttribute('aria-hidden','true');
            if(paths[key])icon.innerHTML='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="'+paths[key]+'"/></svg>';
            else icon.textContent={zalo:'Zalo',facebook:'f',linkedin:'in'}[key];
            const a=document.createElement('a');a.href=url;a.className=key;a.append(icon,label);a.rel='noopener noreferrer';document.getElementById('actions').append(a);
        }
        const list=document.querySelector('#details dl');
        for(const [key,label] of Object.entries(cardFields))if(c[key]){const term=document.createElement('dt'),value=document.createElement('dd');term.textContent=label;value.textContent=c[key];list.append(term,value)}
        document.getElementById('save-contact').onclick=()=>downloadFile(new Blob([makeVcf(c)],{type:'text/vcard;charset=utf-8'}),'danh-thiep.vcf');
        document.title=c.name+' | Danh thiếp TT-Hub';
        document.getElementById('profile').hidden=false;msg.textContent='';
    } catch(error){msg.textContent=error instanceof SyntaxError?'Liên kết danh thiếp không hợp lệ.':error.message;}
});
</script></body></html>
