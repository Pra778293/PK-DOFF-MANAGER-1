<?php
include 'db.php';
$res = $conn->query("SELECT * FROM production_report ORDER BY scan_time DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>PK Production Report</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <style>
        body { font-family: sans-serif; padding: 20px; background: #f1f5f9; }
        .table-container { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border: 1px solid #eee; text-align: left; font-size: 14px; }
        th { background: #0f172a; color: white; }
        .ready { color: green; font-weight: bold; }
        .curing { color: orange; font-weight: bold; }
    </style>
</head>
<body>
    <h2>PK CORD PRODUCTION REPORT</h2>
    <div class="table-container">
        <button onclick="exportEx()" style="padding:10px; background:green; color:white; border:none; border-radius:8px; cursor:pointer; margin-bottom:15px;">Download Excel</button>
        <table id="tbl">
            <thead>
                <tr>
                    <th>Doff No</th><th>Machine</th><th>Material</th><th>Denier</th><th>Cords</th><th>Use After (24h)</th><th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $res->fetch_assoc()): 
                    $isReady = (time() > strtotime($row['use_after']));
                ?>
                <tr>
                    <td><b><?php echo $row['doff_number']; ?></b></td>
                    <td><?php echo $row['machine']; ?></td>
                    <td><?php echo $row['material']; ?></td>
                    <td><?php echo $row['denier']; ?></td>
                    <td><?php echo $row['cords']; ?></td>
                    <td><?php echo date('d-M H:i', strtotime($row['use_after'])); ?></td>
                    <td class="<?php echo $isReady ? 'ready' : 'curing'; ?>">
                        <?php echo $isReady ? '✅ READY' : '⏳ CURING'; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <script>
        function exportEx() {
            let wb = XLSX.utils.table_to_book(document.getElementById("tbl"));
            XLSX.writeFile(wb, "PK_Doff_Report.xlsx");
        }
    </script>
</body>
</html>