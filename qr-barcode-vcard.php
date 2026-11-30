<?php
declare(strict_types=1);
require __DIR__ . '/layout.php';
define('TT_CARD_EDITOR', true);
require __DIR__ . '/vcard.php';
$toolPath = linkto('qr-barcode-vcard.php');
page_header('Tạo mã QR miễn phí, mã vạch và danh thiếp vCard | TT-Hub','Tạo mã QR cho website, Wi-Fi, VietQR và danh thiếp điện tử. Chọn mẫu, thêm logo, tải PNG hoặc SVG. Thông tin vCard được xử lý ngay trên trình duyệt.', '', $toolPath, '', 'qr-tools', [
    '@context'=>'https://schema.org','@type'=>'WebApplication','name'=>'Công cụ tạo mã QR và danh thiếp TT-Hub',
    'url'=>canonical_url($toolPath),'applicationCategory'=>'BusinessApplication','operatingSystem'=>'Web','inLanguage'=>'vi',
    'offers'=>['@type'=>'Offer','price'=>'0','priceCurrency'=>'VND']
]);
function tt_input(string $id,string $label,string $value='',string $type='text',string $attrs='maxlength="300"'): void {
    ?><label class="q-field"><?= h($label) ?><input id="<?= h($id) ?>" type="<?= h($type) ?>" value="<?= h($value) ?>" <?= $attrs ?>></label><?php
}
function tt_select(string $id,string $label,array $options): void {
    ?><label class="q-field"><?= h($label) ?><select id="<?= h($id) ?>"><?php foreach($options as $v=>$t): ?><option value="<?= h((string)$v) ?>"><?= h($t) ?></option><?php endforeach; ?></select></label><?php
}
tt_card_styles();
?>
<style>
.q-studio{padding-block:32px 48px;--teal:#0d9488}.q-studio header p,.q-help{color:var(--muted)}.q-studio h1{font-size:clamp(26px,4vw,44px);line-height:1.18;font-weight:750}.q-studio h2{font-size:1.25rem;font-weight:700}.q-tabs,.q-types,.q-buttons{display:flex;gap:7px;flex-wrap:wrap;margin:16px 0}.q-tabs a,.q-types button,.q-buttons button{padding:9px 14px;border-radius:8px;text-decoration:none;background:white;color:#244942;border:1px solid #c8ddda;font:inherit;cursor:pointer}.q-tabs a[aria-current],.q-types button[aria-pressed=true],.q-buttons button:first-child{background:#08756c;color:white;border-color:#08756c}.q-layout{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:18px;align-items:start}.q-pane,.q-proof{padding:clamp(16px,3vw,30px);background:white;border:1px solid var(--border);border-radius:14px;min-width:0}.q-proof{position:sticky;top:14px}.q-fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin:12px 0}.q-field{display:grid;gap:4px;font-weight:600;min-width:0}.q-field :is(input,select,textarea){font:inherit;font-weight:400;color:var(--ink);background:white;border:1px solid #b8cfcd;padding:8px;border-radius:6px;min-width:0;width:100%}.q-field input[type=color]{height:40px;padding:3px}.q-pane details{margin-top:15px;border-top:1px solid var(--border);padding-top:13px}.q-pane summary{cursor:pointer;font-weight:650}.q-output{margin-block:15px;background:#f5f9f8;border:1px solid var(--border);border-radius:10px;min-height:220px;display:grid;place-items:center;padding:12px}.q-output>svg{display:block;width:100%;max-width:310px;height:auto}.q-buttons button:disabled{opacity:.45;cursor:default}.q-error{color:#913628}.q-guide{max-width:78ch;margin:38px auto;line-height:1.7}.q-guide h3{font-weight:700;margin:20px 0 6px}.q-guide p{margin-block:8px}.q-pane [hidden],.q-proof [hidden]{display:none!important}@media(max-width:780px){.q-layout{grid-template-columns:1fr}.q-proof{position:static}}@media(max-width:480px){.q-fields{grid-template-columns:1fr}.q-tabs a{padding:8px 10px}}
.theme-picker{border:0;padding:0;margin:16px 0}.theme-picker legend{font-weight:700}.theme-gallery{display:grid;grid-template-columns:repeat(auto-fit,minmax(126px,1fr));gap:10px;margin-top:8px}.theme-choice{position:relative;cursor:pointer;padding:5px;border:2px solid #d3e0df;border-radius:8px;font-size:.82rem}.theme-choice:has(:checked){border-color:#08756c;background:#edf8f5}.theme-choice:focus-within{outline:2px solid #1d6397}.theme-choice input{margin-right:4px;accent-color:#08756c}.theme-mini.tt-card{height:76px;padding:8px;gap:4px;margin-bottom:5px}.theme-mini .org{font-size:6px}.theme-mini strong{font-size:13px}.theme-mini small{font-size:7px}.theme-mini .stamp{font:700 9px Georgia;padding:3px;border:1px solid currentColor}
</style>
<main class="shell q-studio"><header><h1>Tạo mã QR, mã vạch và danh thiếp Miễn Phí</h1><p>Dữ Liệu Không Lưu Trữ – Bảo Mật Hoàn Toàn</p></header>
<nav class="q-tabs" aria-label="Chọn công cụ"><a href="#qr">QR đa năng</a><a href="#barcode">Mã vạch</a><a href="#vcard">Danh thiếp điện tử</a></nav>
<div class="q-layout"><div class="q-pane" id="controls">
<section data-tool="qr"><h2>Nội dung mã QR</h2><div class="q-types"><?php foreach(['url'=>'URL','text'=>'Văn bản','wifi'=>'Wi-Fi','email'=>'Email','tel'=>'Số điện thoại','sms'=>'SMS','bank'=>'VietQR'] as $k=>$v): ?><button type="button" data-type="<?= $k ?>"><?= $v ?></button><?php endforeach; ?></div>
<div data-kind="url"><?php tt_input('url','Địa chỉ website','https://tt-hub.io.vn','url','maxlength="1400"'); ?></div>
<div data-kind="text" hidden><label class="q-field">Nội dung<textarea id="text" maxlength="1700" rows="3"></textarea></label></div>
<div data-kind="wifi" hidden><?php tt_input('ssid','Tên mạng Wi-Fi'); ?><div class="q-fields"><?php tt_select('auth','Bảo mật',['WPA'=>'WPA / WPA2','WEP'=>'WEP','nopass'=>'Mạng mở']);tt_input('password','Mật khẩu','','password','autocomplete="off" maxlength="128"'); ?></div><label><input type="checkbox" id="hidden-net"> Mạng ẩn</label></div>
<div data-kind="email" hidden><?php tt_input('to','Email nhận','','email');tt_input('subject','Chủ đề');tt_input('body','Nội dung thư'); ?></div>
<div data-kind="tel sms" hidden><?php tt_input('number','Số điện thoại','','tel'); ?></div>
<div data-kind="sms" hidden><?php tt_input('sms-text','Nội dung tin nhắn'); ?></div>
<div data-kind="bank" hidden><div class="q-fields"><?php tt_input('bin','Mã BIN ngân hàng','','text','list="bank-list" maxlength="6" inputmode="numeric"');tt_input('account','Số tài khoản','','text','maxlength="19" inputmode="numeric"');tt_input('amount','Số tiền VND (tùy chọn)','','text','maxlength="13" inputmode="numeric"');tt_input('memo','Nội dung chuyển khoản (không dấu)','','text','maxlength="25"'); ?></div><datalist id="bank-list"><option value="970436">Vietcombank</option><option value="970415">VietinBank</option><option value="970418">BIDV</option><option value="970422">MB</option></datalist></div>
<details open><summary>Kiểu dáng QR</summary><div class="q-fields"><?php
tt_select('paint','Màu chấm',['solid'=>'Một màu','gradient'=>'Gradient']);
tt_input('ink','Màu chính','#103e38','color','');tt_input('ink2','Màu cuối gradient','#175aa0','color','');
tt_select('dots','Kiểu chấm',['square'=>'Vuông','dots'=>'Tròn','rounded'=>'Bo góc']);
tt_select('eyes','Khung mắt',['square'=>'Vuông','dot'=>'Tròn','extra-rounded'=>'Bo góc']);
tt_select('logo','Logo giữa mã',['none'=>'Không chèn','facebook'=>'Facebook','zalo'=>'Zalo','wifi'=>'Wi-Fi','web'=>'Website','upload'=>'Tải logo từ máy']);
tt_input('logo-file','Ảnh logo PNG, JPG hoặc WebP','','file','accept="image/png,image/jpeg,image/webp"');
tt_select('frame','Khung viền',['none'=>'Không khung','cta'=>'Khung có lời kêu gọi']);tt_input('cta','Chữ trên khung','QUÉT MÃ TẠI ĐÂY','text','maxlength="38"');
?></div></details></section>
<section data-tool="barcode" hidden><h2>Thiết lập mã vạch</h2><div class="q-fields"><?php tt_select('format','Chuẩn mã',['CODE128'=>'CODE128','EAN13'=>'EAN-13','EAN8'=>'EAN-8','UPC'=>'UPC-A','CODE39'=>'CODE39','ITF14'=>'ITF-14']);tt_input('barcode-value','Nội dung','TT-HUB-2026','text','maxlength="80"');tt_input('bar-width','Độ rộng vạch (px)','3','number','min="1" max="8"');tt_input('bar-height','Chiều cao (px)','100','number','min="30" max="300"');tt_input('bar-ink','Màu vạch','#101828','color','');tt_input('bar-bg','Màu nền','#ffffff','color','');tt_input('bar-font','Cỡ chữ (px)','20','number','min="10" max="64"'); ?></div><label><input type="checkbox" checked id="bar-label"> Hiện nội dung bên dưới</label></section>
<section data-tool="vcard" hidden><h2>Thông tin danh thiếp</h2><div class="q-fields"><?php
tt_input('c-name','Họ và tên','Nguyễn Minh Anh');tt_input('c-title','Chức danh','Quản lý thương hiệu');tt_input('c-company','Công ty','Studio North');
foreach(['phone'=>'Số điện thoại','email'=>'Email','website'=>'Website','address'=>'Địa chỉ','zalo'=>'Zalo (URL hoặc số điện thoại)','facebook'=>'Facebook URL','linkedin'=>'LinkedIn URL','note'=>'Ghi chú ngắn'] as $k=>$v) tt_input('c-'.$k,$v);
tt_input('c-color','Màu chủ đạo','#0d9488','color','');
?></div><fieldset class="theme-picker"><legend>Chọn mẫu danh thiếp</legend><div class="theme-gallery">
<?php foreach(TT_CARD_THEMES as $key=>$label): ?><label class="theme-choice">
<span class="theme-mini tt-card <?= h($key) ?>" aria-hidden="true"><span class="identity"><span class="org">Maison An</span><strong>Minh Anh</strong><small>Art Director</small></span><span class="stamp">MA</span></span>
<input type="radio" name="card-theme" value="<?= h($key) ?>" <?= $key==='minimal'?'checked':'' ?>><?= h($label) ?></label><?php endforeach; ?>
</div></fieldset></section></div>
<aside class="q-proof"><h2>Xem trước &amp; tải xuống</h2><div class="q-output" id="artwork"></div><div id="card-wrap" hidden><?php tt_card_markup(); ?></div><p role="status" aria-live="polite" class="q-error" id="feedback"></p>
<div class="q-buttons"><button id="card-download" hidden disabled>Tải ảnh danh thiếp PNG</button><button id="png" disabled>Tải PNG</button><button id="svg" disabled>Tải SVG</button><button id="copy-link" hidden disabled>Sao chép link danh thiếp</button></div><p id="link-fallback" hidden class="q-field"><label for="share-url">Liên kết để sao chép</label><input readonly id="share-url"></p>
<button type="button" class="button" id="insert-card-qr" hidden>Chèn QR vào chữ ký email</button>
<section id="scan-preview" hidden aria-labelledby="scan-heading"><h3 id="scan-heading" style="font-weight:650;padding:12px 0">Xem giao diện điện thoại sau khi quét QR</h3>
<div id="scan-screen"></div><a id="scan-link" target="_blank" rel="noopener noreferrer">Mở danh thiếp trong tab mới ↗</a></section>
</aside></div>

<article class="q-guide"><h2>Cách tạo mã QR, mã vạch và danh thiếp dùng trong công việc</h2>
<h3>Thông tin vCard được lưu ở đâu?</h3><p><strong>TT-Hub không lưu hồ sơ danh thiếp trên máy chủ.</strong> Khi bạn chọn mẫu, trình duyệt nén họ tên, thông tin liên hệ và thiết kế vào phần sau dấu # của liên kết. Khi khách quét mã QR, điện thoại đọc phần này để hiển thị danh thiếp. Khách có thể gọi điện, nhắn Zalo hoặc lưu tệp .vcf vào danh bạ.</p><p>Khi chèn QR vào chữ ký email, địa chỉ ảnh chứa các ô đen trắng của mã. Máy chủ dựng PNG từ địa chỉ này khi người nhận tải ảnh. Đường dẫn ảnh có thể xuất hiện trong nhật ký truy cập của hosting.</p><p>Hãy chọn những thông tin bạn muốn công khai. Ai có ảnh QR hoặc liên kết đều có thể đọc và chuyển tiếp danh thiếp. Để đổi số điện thoại sau khi in, bạn cần tạo liên kết mới và thay mã QR trên tài liệu đang sử dụng.</p>
<h3>Chọn mã theo việc người nhận cần làm</h3><p>Nếu muốn khách mở thực đơn, chọn URL và dán đường dẫn đến trang thực đơn đang hoạt động. Nếu chỉ cần gửi một chỉ dẫn ngắn, chọn Văn bản để nội dung nằm ngay trong mã. Với Email, Điện thoại và SMS, camera có thể mở ứng dụng tương ứng và điền sẵn thông tin. Hãy quét thử bằng một điện thoại khác để kiểm tra người nhận, dấu tiếng Việt và nội dung trước khi in.</p>
<h3>Chia sẻ Wi-Fi và thông tin chuyển khoản</h3><p>Ở quầy tiếp khách, mã Wi-Fi giúp khách kết nối mà không phải gõ từng ký tự. Nhập đúng tên mạng, kể cả chữ hoa, rồi chọn kiểu bảo mật và mật khẩu. Nên dùng mạng dành riêng cho khách vì bất kỳ ai chụp được mã đều có thể đọc thông tin kết nối. Với VietQR, nhập mã BIN của ngân hàng thụ hưởng và số tài khoản. Có thể để trống số tiền nếu khách tự nhập. Mở ứng dụng ngân hàng, quét thử và đối chiếu tên chủ tài khoản, số tiền và lời nhắn trước khi xác nhận.</p>
<h3>Thiết kế QR dễ đọc khi in</h3><p>Chọn chấm đậm trên nền trắng và giữ khoảng trống quanh bốn cạnh mã. Nếu dùng gradient, hãy chọn hai màu đều đủ đậm. Logo nhỏ ở giữa giúp nhận diện thương hiệu, còn dòng chữ dưới khung cho khách biết họ sẽ mở gì. Tải PNG để gửi qua tin nhắn hoặc chèn vào tài liệu. Khi giao file cho nhà in, chọn SVG để có thể phóng lớn mà đường viền vẫn sắc nét. Kiểm tra bản in ở đúng kích thước sử dụng thực tế.</p>
<h3>Chọn chuẩn mã vạch theo thiết bị đọc</h3><p>CODE128 thích hợp cho mã nội bộ gồm chữ và số, chẳng hạn mã đơn hàng. CODE39 phù hợp khi phần mềm kho dùng bảng ký tự gồm chữ hoa, số và một số dấu. EAN-13 và EAN-8 thường gặp trên sản phẩm bán lẻ, UPC-A dùng dãy số sản phẩm 12 chữ số, còn ITF-14 thường xuất hiện trên thùng hàng. Khi nhập mã hàng, giữ nguyên số 0 đầu tiên. Nếu công cụ báo sai số kiểm tra, hãy đối chiếu với mã gốc của nhà cung cấp trước khi in cả lô tem.</p>
<h3>Đưa danh thiếp điện tử vào chữ ký email</h3><p>Chọn Danh thiếp điện tử, nhập tên cùng một kênh liên hệ rồi chọn mẫu thiết kế. Tải riêng mã QR dạng PNG. Trong trình soạn chữ ký của Gmail hoặc Outlook, đặt con trỏ dưới thông tin liên hệ, chọn chèn ảnh và thêm PNG vừa tải. Sao chép liên kết danh thiếp để gắn vào ảnh hoặc dòng chữ “Lưu liên hệ”, giúp người đọc trên điện thoại mở được danh thiếp ngay trên cùng thiết bị. Gửi thử một email cho chính mình, mở liên kết và kiểm tra tệp danh bạ. Khi thay đổi thông tin, hãy thay cả ảnh QR lẫn liên kết trong chữ ký.</p></article></main>
<script defer src="https://cdn.jsdelivr.net/npm/qr-code-styling@1.9.2/lib/qr-code-styling.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/jsbarcode@3.12.1/dist/JsBarcode.all.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/lz-string@1.5.0/libs/lz-string.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<?php tt_card_script(); ?>
<script>
document.addEventListener('DOMContentLoaded',()=>{
 const $=id=>document.getElementById(id), val=id=>$(id).value.trim();
 const ns='http://www.w3.org/2000/svg', bytes=new TextEncoder();
 let tab='qr', kind='url', generation=0, timer, result;
 function required(value,message){if(!value)throw Error(message);return value}
 function svgEl(tag,attrs={}){const el=document.createElementNS(ns,tag);for(const [k,v] of Object.entries(attrs))el.setAttribute(k,v);return el}
 function tlv(tag,s){return tag+String(bytes.encode(s).length).padStart(2,'0')+s}
 function bankPayload(){
   const bin=val('bin'),account=val('account'),amount=val('amount'),memo=val('memo');
   required(/^\d{6}$/.test(bin)&&/^\d{1,19}$/.test(account),'Kiểm tra mã BIN 6 số và số tài khoản.');
   required(!amount||/^[1-9]\d{0,12}$/.test(amount),'Nhập số tiền nguyên dương, không có dấu phân cách.');
   required(/^[A-Za-z0-9 ]{0,25}$/.test(memo),'Nội dung chuyển khoản dùng chữ không dấu, số và khoảng trắng.');
   const merchant=tlv('00','A000000727')+tlv('01',tlv('00',bin)+tlv('01',account))+tlv('02','QRIBFTTA');
   const s='000201'+tlv('01',amount?'12':'11')+tlv('38',merchant)+'5303704'+(amount?tlv('54',amount):'')+'5802VN'+(memo?tlv('62',tlv('08',memo)):'')+'6304';
   let crc=65535;for(const b of bytes.encode(s)){crc^=b<<8;for(let i=0;i<8;i++)crc=((crc<<1)^((crc&32768)?4129:0))&65535}
   return s+crc.toString(16).toUpperCase().padStart(4,'0');
 }
 function payload(){
   if(kind==='bank')return bankPayload();
   if(kind==='url'){let u;try{u=new URL(val('url'))}catch{}required(u&&['http:','https:'].includes(u.protocol),'Nhập đường dẫn bắt đầu bằng https:// hoặc http://.');return u.href}
   if(kind==='text')return required(val('text'),'Nhập văn bản cần mã hóa.');
   if(kind==='wifi'){
     const escape=s=>s.replace(/[\\;,":]/g,ch=>'\\'+ch), auth=val('auth');
     const ssid=required($('ssid').value,'Nhập tên mạng Wi-Fi.');
     const pass=auth==='nopass'?'':'P:'+escape(required($('password').value,'Nhập mật khẩu Wi-Fi.'))+';';
     return 'WIFI:T:'+auth+';S:'+escape(ssid)+';'+pass+($('hidden-net').checked?'H:true;':'')+';';
   }
   if(kind==='email'){const addr=val('to');required(addr&&$('to').validity.valid,'Kiểm tra địa chỉ email nhận.');return 'mailto:'+addr.split('@').map(encodeURIComponent).join('@')+'?subject='+encodeURIComponent(val('subject'))+'&body='+encodeURIComponent(val('body'))}
   const phone=val('number').replace(/[ ()-]/g,'');required(/^\+?\d{3,15}$/.test(phone),'Nhập số điện thoại hợp lệ.');
   return kind==='sms'?'SMSTO:'+phone+':'+val('sms-text'):'tel:'+phone;
 }
 function barcode(){
   required(window.JsBarcode,'Chưa tải được thư viện mã vạch. Hãy tải lại trang.');
   const fmt=val('format'),value=required(val('barcode-value'),'Nhập nội dung mã vạch.'),len={EAN13:13,EAN8:8,UPC:12,ITF14:14}[fmt];
   if(len)required(/^\d+$/.test(value)&&[len,len-1].includes(value.length),fmt+' cần '+len+' chữ số, hoặc '+(len-1)+' chữ số để tự tính số kiểm tra.');
   for(const id of ['bar-width','bar-height','bar-font'])required($(id).value&&$(id).validity.valid,'Kiểm tra kích thước vạch và cỡ chữ trong giới hạn.');
   required(val('bar-ink')!==val('bar-bg'),'Chọn màu vạch khác màu nền.');
   const svg=svgEl('svg');
   try{JsBarcode(svg,value,{format:fmt,width:+val('bar-width'),height:+val('bar-height'),lineColor:val('bar-ink'),background:val('bar-bg'),displayValue:$('bar-label').checked,fontSize:+val('bar-font'),margin:10*Number(val('bar-width'))})}
   catch{throw Error(len?'Số kiểm tra cuối mã chưa đúng. Hãy đối chiếu với mã sản phẩm.':'Nội dung có ký tự không phù hợp với '+fmt+'.')}
   return svg;
 }
 function imageLoad(url){return new Promise((ok,fail)=>{const image=new Image();image.onload=()=>ok(image);image.onerror=()=>fail(Error('Không đọc được ảnh. Hãy chọn lại tệp.'));image.src=url})}
 async function logoImage(){
   const type=val('logo');if(type==='none')return;
   const canvas=document.createElement('canvas');canvas.width=canvas.height=160;const ctx=canvas.getContext('2d');
   if(type==='upload'){const file=required($('logo-file').files[0],'Chọn ảnh logo để tiếp tục.');
     required(['image/png','image/jpeg','image/webp'].includes(file.type)&&file.size<=5*1024*1024,'Chọn PNG, JPEG hoặc WebP tối đa 5 MB.');
     const url=URL.createObjectURL(file);try{const img=await imageLoad(url),k=160/Math.max(img.width,img.height);ctx.drawImage(img,(160-img.width*k)/2,(160-img.height*k)/2,img.width*k,img.height*k)}finally{URL.revokeObjectURL(url)}
   }else{
     ctx.fillStyle={facebook:'#1877f2',zalo:'#0068ff',wifi:'#15565c',web:'#145990'}[type];ctx.fillRect(0,0,160,160);ctx.fillStyle=ctx.strokeStyle='#fff';ctx.lineWidth=9;
     if(type==='wifi'){for(const radius of [29,53,77]){ctx.beginPath();ctx.arc(80,117,radius,Math.PI*1.24,Math.PI*1.76);ctx.stroke()}ctx.beginPath();ctx.arc(80,117,7,0,Math.PI*2);ctx.fill()}
     else if(type==='web'){for(const rx of [54,23]){ctx.beginPath();ctx.ellipse(80,80,rx,54,0,0,Math.PI*2);ctx.stroke()}ctx.beginPath();ctx.moveTo(26,80);ctx.lineTo(134,80);ctx.stroke()}
     else{ctx.textAlign='center';ctx.textBaseline='middle';ctx.font=type==='zalo'?'bold 54px Arial':'bold 126px Arial';ctx.fillText(type==='zalo'?'Zalo':'f',80,87)}
   }
   return canvas.toDataURL('image/png');
 }
 function framed(inner){
   const svg=svgEl('svg',{width:1000,height:1000,viewBox:'0 0 1000 1000'});
   svg.append(svgEl('rect',{width:1000,height:1000,fill:'white'}),svgEl('rect',{x:9,y:9,width:982,height:982,rx:36,fill:'white',stroke:val('ink'),'stroke-width':14}));
   inner.setAttribute('viewBox','0 0 1000 1000');for(const [k,v] of Object.entries({x:70,y:15,width:860,height:860}))inner.setAttribute(k,v);svg.append(inner);
   svg.append(svgEl('rect',{x:28,y:876,width:944,height:88,rx:16,fill:val('ink')}));
   const t=svgEl('text',{x:500,y:934,'text-anchor':'middle','font-family':'Arial,sans-serif','font-size':val('cta').length>25?31:42,'font-weight':'bold',fill:'white'});t.textContent=required(val('cta'),'Nhập lời kêu gọi cho khung.');svg.append(t);return svg;
 }
 async function qr(source,card){
   required(window.QRCodeStyling,'Chưa tải được thư viện QR. Hãy kiểm tra kết nối rồi tải lại.');
   const image=card?undefined:await logoImage(), data=bytes.encode(source);
   required(data.length<=(image?1200:2000),'Nội dung quá dài. Hãy rút gọn để mã dễ quét.');
   const color=card?'#142735':val('ink'),dots={type:card?'square':val('dots'),color};
   if(!card&&val('paint')==='gradient')dots.gradient={type:'linear',rotation:Math.PI/4,colorStops:[{offset:0,color},{offset:1,color:val('ink2')}]};
   const code=new QRCodeStyling({width:1000,height:1000,type:'svg',data:Array.from(data,b=>String.fromCharCode(b)).join(''),margin:85,qrOptions:{mode:'Byte',errorCorrectionLevel:image?'H':'M'},image,dotsOptions:dots,cornersSquareOptions:{type:card?'square':val('eyes'),color},backgroundOptions:{color:'#ffffff'},imageOptions:{margin:8,imageSize:.23,saveAsBlob:true}});
   const blob=await code.getRawData('svg'),svg=new DOMParser().parseFromString(await blob.text(),'image/svg+xml').documentElement;
   svg.setAttribute('viewBox','0 0 1000 1000');return !card&&val('frame')==='cta'?framed(svg):svg;
 }
 function cardData(){const raw={theme:document.querySelector('[name="card-theme"]:checked').value,color:val('c-color')};for(const key of Object.keys(cardFields))raw[key]=val('c-'+key);return cleanCard(raw)}
 function cardLink(c){
   required(window.LZString,'Chưa tải được thư viện danh thiếp. Hãy tải lại trang.');
   const page=new URL('vcard.php',location.href),compact=Object.fromEntries(Object.entries(c).filter(([,v])=>v));
   page.hash='data='+LZString.compressToEncodedURIComponent(JSON.stringify(compact));return page.href;
 }
 const buttons=['png','svg','card-download','copy-link'];
 const inEditor=location.search==='?editor=1' && window.parent!==window;
 if(inEditor){
   window.addEventListener('message',event=>{
     if(event.origin!==location.origin || event.source!==parent || event.data?.type!=='signemail:profile')return;
     for(const key of Object.keys(cardFields))$('c-'+key).value=event.data.profile[key]||'';
     refresh();
   });
   parent.postMessage({type:'signemail:card-ready'},location.origin);
 }
 $('insert-card-qr').onclick=()=>{
   try{
     const img=document.querySelector('.card-qr img');
     if(!result?.link || !img)return;
     const canvas=document.createElement('canvas');canvas.width=canvas.height=1000;
     const ctx=canvas.getContext('2d');ctx.drawImage(img,0,0,1000,1000);
     const pixels=ctx.getImageData(0,0,1000,1000).data;
     const dark=(x,y)=>pixels[4*(y*1000+x)]<100;
     // The top row starts and ends with a seven-module finder pattern.
     let top=0;while(top<1000 && !dark(top,top))top++;
     let edge=top;while(edge<1000 && dark(edge,top))edge++;
     let last=999;while(last>top && !dark(last,top))last--;
     const pitch=(edge-top)/7,size=Math.round((last-top+1)/pitch);
     required(Number.isInteger(size)&&size>=21&&size<=177&&(size-21)%4===0,'Không thể đọc hình QR. Hãy tạo lại mã.');
     const bytes=new Uint8Array(Math.ceil(size*size/8));
     for(let y=0;y<size;y++)for(let x=0;x<size;x++){
       const i=y*size+x;
       if(dark(Math.floor(top+(x+.5)*pitch),Math.floor(top+(y+.5)*pitch)))bytes[i>>3]|=128>>(i%8);
     }
     const bits=btoa(String.fromCharCode(...bytes)).replaceAll('+','-').replaceAll('/','_').replace(/=+$/,'');
     parent.postMessage({type:'signemail:card',link:result.link,size,bits},location.origin);
   }catch(error){$('feedback').textContent=error.message}
 };
 function showScanPreview(){
   const screen=$('scan-screen');
   const frame=document.createElement('iframe');frame.title='Danh thiếp người nhận thấy khi quét QR';
   frame.referrerPolicy='no-referrer';frame.src=result.link;
   frame.style.cssText='display:block;width:100%;max-width:410px;height:540px;margin:0 auto 8px;border:1px solid #c9dcd7;border-radius:18px;background:white';
   screen.replaceChildren(frame);
 }
 function refresh(){
   const id=++generation;clearTimeout(timer);result=null;buttons.forEach(k=>$(k).disabled=true);
   $('insert-card-qr').hidden=true;
   $('scan-preview').hidden=true;$('scan-screen').replaceChildren();$('scan-link').removeAttribute('href');
   $('artwork').replaceChildren();$('card-wrap').hidden=true;$('feedback').textContent='';$('link-fallback').hidden=true;
   $('artwork').hidden=tab==='vcard';for(const k of ['card-download','copy-link'])$(k).hidden=tab!=='vcard';
   $('png').textContent=tab==='vcard'?'Tải riêng QR (PNG)':'Tải PNG';$('svg').textContent=tab==='vcard'?'Tải riêng QR (SVG)':'Tải SVG';
   for(const [id,visible] of [['ink2',val('paint')==='gradient'],['logo-file',val('logo')==='upload'],['cta',val('frame')==='cta'],['password',val('auth')!=='nopass']])$(id).closest('label').hidden=!visible;
   timer=setTimeout(async()=>{
     try{
       let svg,link='',c;
       if(tab==='barcode')svg=barcode();
       else if(tab==='vcard'){c=cardData();link=cardLink(c);svg=await qr(link,true)}
       else svg=await qr(payload(),false);
       if(id!==generation)return;
       if(c){
         const img=await imageLoad('data:image/svg+xml;charset=utf-8,'+encodeURIComponent(new XMLSerializer().serializeToString(svg)));
         if(id!==generation)return;
         img.alt='Mã QR mở danh thiếp';img.style.cssText='display:block;width:100%;height:auto';
         paintCard(c);const holder=document.querySelector('.card-qr');holder.replaceChildren(img);holder.hidden=false;$('card-wrap').hidden=false;
       }
       else $('artwork').replaceChildren(svg);
       result={svg,link};buttons.forEach(k=>$(k).disabled=false);
       if(c){$('insert-card-qr').hidden=!inEditor;$('scan-link').href=link;$('scan-preview').hidden=false;showScanPreview()}
     }catch(e){if(id===generation)$('feedback').textContent=e.message||'Không tạo được mã. Hãy rút gọn nội dung và thử lại.'}
   },140);
 }
 function switchTab(){tab=['barcode','vcard'].includes(location.hash.slice(1))?location.hash.slice(1):'qr';
   for(const a of document.querySelectorAll('.q-tabs a')){if(a.hash==='#'+tab)a.setAttribute('aria-current','page');else a.removeAttribute('aria-current')}
   for(const panel of document.querySelectorAll('[data-tool]'))panel.hidden=panel.dataset.tool!==tab;
   refresh();
 }
 function pick(k){kind=k;for(const b of document.querySelectorAll('[data-type]'))b.setAttribute('aria-pressed',String(b.dataset.type===k));for(const p of document.querySelectorAll('[data-kind]'))p.hidden=!p.dataset.kind.split(' ').includes(k);refresh()}
 $('controls').addEventListener('input',refresh);$('controls').addEventListener('change',refresh);
 for(const b of document.querySelectorAll('[data-type]'))b.onclick=()=>pick(b.dataset.type);
 window.addEventListener('hashchange',switchTab);
 async function cardCanvas(){
   required(window.html2canvas,'Chưa tải được thư viện xuất ảnh. Hãy tải lại trang.');
   const frame=document.createElement('iframe');frame.setAttribute('aria-hidden','true');frame.tabIndex=-1;
   frame.style.cssText='position:fixed;left:-2000px;top:0;width:600px;height:500px;border:0;pointer-events:none';
   document.body.append(frame);
   try{
     const doc=frame.contentDocument;
     doc.head.append($('tt-card-styles').cloneNode(true));
     doc.body.style.margin='0';const card=$('business-card').cloneNode(true);doc.body.append(card);
     await card.querySelector('img').decode();
     return await html2canvas(card,{scale:2,backgroundColor:null,logging:false,windowWidth:600});
   }finally{frame.remove()}
 }
 async function download(id){
   if(!result)return;
   const {svg,link}=result,base={qr:'ma-qr',barcode:'ma-vach',vcard:'qr-danh-thiep'}[tab];
   if(id==='copy-link'){try{await navigator.clipboard.writeText(link);$('feedback').textContent='Đã sao chép liên kết.'}catch{$('link-fallback').hidden=false;$('share-url').value=link;$('share-url').select()}return}
   let canvas;
   if(id==='card-download')canvas=await cardCanvas();
   else{
     const copy=svg.cloneNode(true);copy.removeAttribute('xmlns');const blob=new Blob([new XMLSerializer().serializeToString(copy)],{type:'image/svg+xml;charset=utf-8'});
     if(id==='svg'){downloadFile(blob,base+'.svg');return}
     const url=URL.createObjectURL(blob);try{const img=await imageLoad(url);canvas=document.createElement('canvas');canvas.width=img.naturalWidth;canvas.height=img.naturalHeight;canvas.getContext('2d').drawImage(img,0,0)}finally{URL.revokeObjectURL(url)}
   }
   const blob=await new Promise(resolve=>canvas.toBlob(resolve,'image/png'));downloadFile(required(blob,'Không tạo được ảnh PNG.'),(id==='card-download'?'danh-thiep':base)+'.png');
 }
 buttons.forEach(id=>$(id).onclick=()=>download(id).catch(e=>{$('feedback').textContent=e.message}));pick('url');switchTab();
});
</script>
<?php page_footer(); ?>
