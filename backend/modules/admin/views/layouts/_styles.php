<style>
:root{--bg:#f4f4f2;--card:#fff;--line:#e2e1dc;--text:#1c1b19;--muted:#77746d;--accent:#1f1e1c;--blue:#2457c5;--red:#b3261e;--green:#1f7a45;--radius:8px}
*{box-sizing:border-box}
html{font:15px/1.5 -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;color:var(--text);background:var(--bg)}
body{margin:0}
a{color:var(--blue);text-decoration:none}a:hover{text-decoration:underline}
h1{font-size:24px;font-weight:600;margin:0}h2{font-size:17px;font-weight:600;margin:0 0 14px}
.shell{display:grid;grid-template-columns:232px 1fr;min-height:100vh}
.side{background:#1c1b19;color:#d6d3cc;padding:22px 0;display:flex;flex-direction:column}
.side__logo{padding:0 22px 20px;font-weight:600;letter-spacing:.14em;color:#fff;font-size:14px}
.side__logo small{display:block;font-weight:400;letter-spacing:0;color:#8f8b83;font-size:12px;margin-top:2px}
.side nav a{display:flex;justify-content:space-between;padding:9px 22px;color:#d6d3cc}
.side nav a:hover{background:#2a2926;text-decoration:none}
.side nav a.is-active{background:#33312d;color:#fff}
.side nav .sep{height:1px;background:#33312d;margin:10px 22px}
.badge{background:#c9a26a;color:#1c1b19;border-radius:10px;font-size:12px;padding:0 7px;font-weight:600}
.side__foot{margin-top:auto;padding:16px 22px 0;font-size:13px;color:#8f8b83}
.side__foot a{color:#d6d3cc}.side__foot form{display:inline}
.linkbtn{background:none;border:0;padding:0;color:#d6d3cc;font:inherit;cursor:pointer}.linkbtn:hover{text-decoration:underline}
.main{padding:28px 36px 60px;min-width:0}
.head{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:22px}
.head p{margin:4px 0 0;color:var(--muted)}
.crumbs{font-size:13px;color:var(--muted);margin-bottom:6px}
.card{background:var(--card);border:1px solid var(--line);border-radius:var(--radius);padding:22px;margin-bottom:20px}
.card--flush{padding:0;overflow-x:auto}
.btn{display:inline-flex;align-items:center;gap:6px;background:var(--accent);color:#fff;border:1px solid var(--accent);border-radius:6px;padding:8px 16px;font:inherit;font-weight:500;cursor:pointer;white-space:nowrap}
.btn:hover{background:#000;text-decoration:none}
.btn--ghost{background:#fff;color:var(--text);border-color:var(--line)}.btn--ghost:hover{background:#f4f4f2}
.btn--danger{background:#fff;color:var(--red);border-color:#e6c4c1}.btn--danger:hover{background:#fbeeed}
.btn--small{padding:4px 10px;font-size:13px}
table{width:100%;border-collapse:collapse}
th{text-align:left;font-size:12px;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);font-weight:600;padding:12px 16px;border-bottom:1px solid var(--line);white-space:nowrap}
td{padding:12px 16px;border-bottom:1px solid var(--line);vertical-align:middle}
tr:last-child td{border-bottom:0}tbody tr:hover{background:#fafaf8}
td.thumb{width:76px;padding-right:0}td.thumb img{width:60px;height:42px;object-fit:cover;border-radius:4px;display:block;background:#eee}
.muted{color:var(--muted)}.nowrap{white-space:nowrap}
.tag{display:inline-block;border-radius:10px;padding:1px 9px;font-size:12px;font-weight:600;background:#ecebe6;color:#55524c}
.tag--New{background:#fdf0d5;color:#8a5a00}.tag--InProgress{background:#dde8fb;color:#1c469f}.tag--Done{background:#dcf1e3;color:var(--green)}.tag--Cancelled{background:#ecebe6;color:#77746d}
.yes{color:var(--green)}.no{color:#b9b6ae}
.form{display:grid;grid-template-columns:1fr 1fr;gap:16px 22px}
.field--wide,.field--check{grid-column:1/-1}
.field label{display:block;font-weight:500;margin-bottom:5px}.field label i{color:var(--red);font-style:normal}
.field--check label,.inline{display:flex;align-items:center;gap:8px;font-weight:400;margin:6px 0 0}
.input,select.input,textarea.input{width:100%;border:1px solid #cfcdc6;border-radius:6px;padding:8px 10px;font:inherit;background:#fff;color:var(--text)}
textarea.input{resize:vertical;min-height:38px}
.input:focus{outline:2px solid #c9a26a;outline-offset:0;border-color:#c9a26a}
.hint{font-size:13px;color:var(--muted);margin:4px 0 0}
.error{font-size:13px;color:var(--red);margin:4px 0 0}.field--error .input{border-color:var(--red)}
.image-field{display:flex;gap:14px;align-items:center}.image-field img{width:120px;height:80px;object-fit:cover;border-radius:6px;background:#eee;display:block}
.actions{display:flex;gap:10px;align-items:center;justify-content:space-between;flex-wrap:wrap;position:sticky;bottom:0;background:var(--bg);padding:14px 0;border-top:1px solid var(--line);margin-top:4px}
.flash{border-radius:6px;padding:10px 14px;margin-bottom:16px;background:#dcf1e3;color:#14532d}
.flash--error{background:#fbe4e2;color:#7a1a14}
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:14px;margin-bottom:20px}
.stat{background:var(--card);border:1px solid var(--line);border-radius:var(--radius);padding:16px 18px;color:inherit;display:block}
.stat:hover{text-decoration:none;border-color:#c9c7bf}
.stat b{display:block;font-size:28px;font-weight:600;line-height:1.1}.stat span{color:var(--muted);font-size:13px}
.filters{display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end;margin-bottom:16px}
.filters label{font-size:12px;color:var(--muted);display:block;margin-bottom:3px}.filters .input{width:auto;min-width:130px}
.dl{display:grid;grid-template-columns:190px 1fr;gap:8px 16px;margin:0}.dl dt{color:var(--muted)}.dl dd{margin:0;white-space:pre-wrap;word-break:break-word}
.pager{display:flex;gap:6px;margin-top:16px;flex-wrap:wrap}.pager a,.pager span{padding:5px 11px;border:1px solid var(--line);border-radius:6px;background:#fff;color:var(--text)}.pager span{background:var(--accent);color:#fff;border-color:var(--accent)}
.block{border:1px solid var(--line);border-radius:var(--radius);background:#fff;margin-bottom:12px}
.block>summary{cursor:pointer;padding:13px 18px;font-weight:600;display:flex;gap:10px;align-items:center;list-style:none}
.block>summary::-webkit-details-marker{display:none}
.block>summary::before{content:"▸";color:var(--muted)}.block[open]>summary::before{content:"▾"}
.block>summary small{font-weight:400;color:var(--muted);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;min-width:0;flex:1}
.block__body{padding:4px 18px 18px;display:grid;gap:14px}
.items{display:grid;gap:10px}
.item{display:grid;grid-template-columns:1fr auto;gap:10px;border:1px solid var(--line);border-radius:6px;padding:10px;background:#fafaf8}
.item__fields{display:grid;gap:8px}.item__fields label{font-size:12px;color:var(--muted);display:block;margin-bottom:2px}
.item__tools{display:flex;flex-direction:column;gap:4px}
.item__tools button{width:30px;height:28px;border:1px solid var(--line);background:#fff;border-radius:4px;cursor:pointer}
.photos label{display:block}.photos__list{display:flex;flex-wrap:wrap;gap:8px;margin:6px 0 8px}.photos__item{position:relative;display:block}.photos__item img{width:112px;height:70px;object-fit:cover;border-radius:4px;border:1px solid var(--line);display:block}
.photos__item button{position:absolute;top:-6px;right:-6px;width:22px;height:22px;border-radius:50%;border:1px solid var(--line);background:#fff;cursor:pointer;line-height:1;font-size:14px}
.gallery{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:12px;margin-bottom:14px}
.gallery figure{margin:0;border:1px solid var(--line);border-radius:6px;padding:6px;background:#fafaf8;font-size:13px}
.gallery img{width:100%;height:96px;object-fit:cover;border-radius:4px;display:block;margin-bottom:6px}
.gallery input[type=number]{width:64px}
.guest{min-height:100vh;display:grid;place-items:center;padding:20px}
.guest .card{width:100%;max-width:400px;margin:0}.guest h1{margin-bottom:6px}.guest .form{grid-template-columns:1fr;margin-top:18px}
.side__menu{display:flex;flex-direction:column;flex:1}
.burger{display:none}
@media(max-width:900px){
html{font-size:16px}
.shell{display:block}
.side{padding:0;position:sticky;top:0;z-index:20}
.side__top{display:flex;align-items:center;justify-content:space-between;padding:10px 14px}
.side__logo{padding:0}
.burger{display:block;width:44px;height:44px;background:none;border:0;padding:0;cursor:pointer;position:relative}
.burger span,.burger span::before,.burger span::after{content:"";position:absolute;left:11px;width:22px;height:2px;background:#fff;transition:transform .2s,opacity .2s}
.burger span{top:21px}.burger span::before{left:0;top:-7px}.burger span::after{left:0;top:7px}
.side.is-open .burger span{background:transparent}
.side.is-open .burger span::before{transform:translateY(7px) rotate(45deg)}
.side.is-open .burger span::after{transform:translateY(-7px) rotate(-45deg)}
.side__menu{display:none;max-height:calc(100vh - 64px);overflow-y:auto;padding-bottom:16px;border-top:1px solid #33312d}
.side.is-open .side__menu{display:flex}
.side nav a{padding:13px 16px;font-size:16px}.side nav .sep{margin:6px 16px}
.side__foot{margin-top:6px;padding:12px 16px 0;font-size:14px;line-height:2}
.main{padding:18px 14px 40px}
h1{font-size:21px;overflow-wrap:anywhere}
.head{margin-bottom:16px}.head .btn{width:100%;justify-content:center}
.card{padding:16px 14px;margin-bottom:14px}
.btn{padding:11px 16px;min-height:44px}.btn--small{min-height:36px;padding:6px 12px}
.input,select.input,textarea.input{padding:11px 12px;font-size:16px}
.form{grid-template-columns:1fr;gap:14px}
.image-field{flex-wrap:wrap}.image-field input[type=file]{max-width:100%}
input[type=file]{max-width:100%;font-size:14px}
input[type=checkbox]{width:20px;height:20px;flex:none}
.field--check label,.inline{align-items:flex-start;line-height:1.35}
.stats{grid-template-columns:1fr 1fr;gap:10px}.stat{padding:12px 14px}.stat b{font-size:24px}
.filters{display:grid;grid-template-columns:1fr 1fr;gap:10px}.filters .input{width:100%;min-width:0}
.filters>div:nth-child(5),.filters>.btn{grid-column:1/-1}.filters>.btn{justify-content:center}.filters>a{grid-column:1/-1;text-align:center;padding:6px}
.dl{grid-template-columns:1fr;gap:2px}.dl dt{font-size:13px}.dl dd{margin-bottom:10px}
/* tables turn into a list of cards */
.card--flush{background:none;border:0;overflow:visible}
.card--flush table,.card--flush tbody{display:block}.card--flush thead{display:none}
.card--flush tr{display:grid;grid-template-columns:auto 1fr;gap:4px 12px;align-items:center;background:var(--card);border:1px solid var(--line);border-radius:var(--radius);padding:12px 14px;margin-bottom:10px}
.card--flush td{display:block;padding:0;border:0;grid-column:1/-1;min-width:0;overflow-wrap:anywhere;white-space:normal}
.card--flush td[data-label]{display:flex;gap:10px;justify-content:space-between;font-size:14px;text-align:right}
.card--flush td[data-label]::before{content:attr(data-label);color:var(--muted);text-align:left;flex:none}
.card--flush td[data-label=""]::before{content:none}
.card--flush td.main-cell{font-weight:600;font-size:16px;padding:2px 0 4px}
.card--flush td.thumb{grid-column:1;width:auto;grid-row:1}.card--flush td.thumb:empty{display:none}
.card--flush td.thumb+td.main-cell{grid-column:2}
.card--flush td.thumb img{width:72px;height:50px}
.card--flush td:empty{display:none}
.actions{bottom:0;margin:0 -14px;padding:10px 14px;gap:8px;box-shadow:0 -6px 14px rgba(0,0,0,.06)}
.actions>div{display:flex;gap:8px;flex:1}.actions>div .btn{flex:1;justify-content:center}
.actions form,.actions>a.btn{width:100%}.actions form .btn,.actions>a.btn{width:100%;justify-content:center}
.block>summary{padding:14px;flex-wrap:wrap}.block>summary small{flex-basis:100%;order:3;padding-left:18px}
.block__body{padding:2px 14px 16px}
.item{grid-template-columns:1fr;padding:10px}.item__tools{flex-direction:row;justify-content:flex-end}.item__tools button{width:44px;height:40px}
.gallery{grid-template-columns:1fr 1fr}
.pager a,.pager span{padding:9px 14px}
.guest{padding:14px;align-items:start;padding-top:8vh}
}
</style>
