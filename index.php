<?php
include 'db.php';

// API to save data from Scanner
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['raw_data'])) {
    $raw = $_POST['raw_data'];
    $p = explode('|', $raw);
    
    $doff = $p[0]; $mat = $p[1]; $den = $p[2]; $mc = $p[3];
    $cord = $p[4]; $tpm = $p[5]; $doff_dt = $p[6]; $use_after = $p[7];

    $sql = "INSERT INTO production_report (doff_number, material, denier, machine, cords, tpm, doff_time, use_after, raw_data) 
            VALUES ('$doff', '$mat', '$den', '$mc', '$cord', '$tpm', '$doff_dt', '$use_after', '$raw')";

    if ($conn->query($sql)) {
        echo json_encode(["status" => "success", "msg" => "Doff $doff Saved!"]);
    } else {
        echo json_encode(["status" => "error", "msg" => "Duplicate or DB Error!"]);
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>PK Doff Manager Pro</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script src="https://unpkg.com/html5-qrcode"></script>
    <style>
        :root { --p: #2563eb; --bg: #f1f5f9; --card: #ffffff; }
        body { font-family: sans-serif; background: var(--bg); margin: 0; padding: 0; }
        .app-bar { background: #0f172a; color: white; padding: 15px; text-align: center; border-bottom: 4px solid var(--p); }
        .tabs { display: flex; background: #1e293b; padding: 5px; position: sticky; top: 0; z-index: 100; }
        .tab-btn { flex: 1; padding: 12px; border: none; background: none; color: #94a3b8; font-weight: bold; cursor: pointer; }
        .tab-btn.active { background: var(--card); color: var(--p); border-radius: 8px; }
        .container { padding: 15px; max-width: 500px; margin: auto; display: none; }
        .container.active { display: block; }
        .card { background: var(--card); border-radius: 20px; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        input, select { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 10px; box-sizing: border-box; }
        .btn { width: 100%; padding: 15px; background: var(--p); color: white; border: none; border-radius: 10px; font-weight: bold; margin-top: 15px; cursor: pointer; }
        .use-after { background: #eff6ff; padding: 10px; border-radius: 10px; color: var(--p); font-weight: bold; text-align: center; border: 1px dashed var(--p); }
        #reader { width: 100%; border-radius: 15px; background: #000; overflow: hidden; }
    </style>
</head>
<body>

<div class="tabs">
    <button id="t1" class="tab-btn active" onclick="show('entry')">FORM</button>
    <button id="t2" class="tab-btn" onclick="show('scan')">SCANNER</button>
    <button class="tab-btn" onclick="window.location.href='view_report.php'">REPORT</button>
</div>

<div id="entry" class="container active">
    <div class="card">
        <div class="grid">
            <div><label>Mat</label><select id="mat" onchange="updDen()"><option>N6</option><option>N66</option><option>PET</option></select></div>
            <div><label>Denier</label><select id="den"></select></div>
            <div><label>M/C</label><select id="mc"></select></div>
            <div><label>Cord</label><input type="number" id="cord" value="120"></div>
            <div style="grid-column:span 2"><label>Doff No</label><input type="text" id="doff" placeholder="A7101"></div>
            <div><label>Date</label><input type="date" id="date" onchange="updUse()"></div>
            <div><label>Time</label><input type="time" id="time" onchange="updUse()"></div>
            <div style="grid-column:span 2">
                <label>Use After (24h Auto)</label>
                <div id="useDisplay" class="use-after">---</div>
            </div>
            <div style="grid-column:span 2"><label>TPM</label><input type="number" id="tpm" value="130"></div>
        </div>
        <button class="btn" onclick="genQR()">GENERATE QR</button>
        <div id="qrcode" style="display:flex; justify-content:center; margin-top:20px;"></div>
    </div>
</div>

<div id="scan" class="container">
    <div class="card">
        <div id="reader"></div>
        <p id="st" style="text-align:center; font-weight:bold; margin-top:10px;">Ready...</p>
    </div>
</div>

<script>
    const denMap = {"N6":["840/2","1260/2","1680/2","1890/2"], "N66":["1260/2"], "PET":["1000/2","1300/2","1500/2","2000/2","3000/2"]};
    const beep = new Audio('https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3');

    function updDen() {
        let m = document.getElementById('mat').value;
        document.getElementById('den').innerHTML = denMap[m].map(d=>`<option>${d}</option>`).join('');
    }

    const mcS = document.getElementById('mc');
    for(let i=1; i<=24; i++) { ['L','R'].forEach(s=>{ let o=document.createElement('option'); o.value=i+s; o.text=i+s; mcS.add(o); }); }

    function updUse() {
        let dt = document.getElementById('date').value + "T" + document.getElementById('time').value;
        if(!document.getElementById('date').value) return;
        let useDate = new Date(new Date(dt).getTime() + 86400000);
        document.getElementById('useDisplay').innerText = useDate.toLocaleString('en-GB');
    }

    function show(p) {
        document.getElementById('entry').classList.toggle('active', p==='entry');
        document.getElementById('scan').classList.toggle('active', p==='scan');
        if(p==='scan') startScan();
    }

    function genQR() {
        let df = document.getElementById('doff').value.toUpperCase();
        let dt = document.getElementById('date').value + ' ' + document.getElementById('time').value;
        let use = document.getElementById('useDisplay').innerText;
        let data = `${df}|${document.getElementById('mat').value}|${document.getElementById('den').value}|${mcS.value}|${document.getElementById('cord').value}|${document.getElementById('tpm').value}|${dt}|${use}`;
        document.getElementById("qrcode").innerHTML = "";
        new QRCode(document.getElementById("qrcode"), {text:data, width:150, height:150});
    }

    function startScan() {
        const scanner = new Html5Qrcode("reader");
        scanner.start({facingMode:"environment"}, {fps:10, qrbox:250}, (text) => {
            let fd = new FormData(); fd.append('raw_data', text);
            fetch('index.php', {method:'POST', body:fd}).then(r=>r.json()).then(res=>{
                if(res.status==='success') { beep.play(); alert(res.msg); }
                else { alert(res.msg); }
            });
        });
    }
    window.onload = () => { 
        document.getElementById('date').valueAsDate = new Date(); 
        document.getElementById('time').value = new Date().getHours() + ":00";
        updDen(); updUse(); 
    };
</script>
</body>
</html>