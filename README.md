# PK-DOFF-MANAGER-1
📜 PK Doff Manager Pro - Project Documentation
PK Doff Manager ek professional textile production tracking system hai jo QR Code scanning aur MySQL database ka istemal karke cord package production ko manage karta hai.

🚀 Key Features
24-Hour Curing Logic: Doff time se thik 24 ghante baad ki "Use After" date automatically calculate karta hai.

Material-Specific Denier: Material (N6, N66, PET) select karne par uske sahi denier options hi dikhayega.

Machine Management: 1L se 24R tak ki factory machine numbering support.

QR Scanner with Audio: Scan hone par "Beep" sound feedback deta hai.

MySQL Database: Browser storage ke bajaye data permanent database mein store hota hai.

Live Dashboard: Kaunsa doff "READY" hai aur kaunsa abhi "CURING" mein hai, ye real-time dikhata hai.

📁 File Structure
database.sql: Isme database aur table banane ka SQL code hai.

db.php: Database connection settings (Hostname, Username, Password).

index.php: Main application page (Entry Form + QR Scanner).

view_report.php: Production report dashboard (Search + Excel Export).

🛠️ Setup Instructions
1. Database Setup
Apne Server (XAMPP/WAMP) par phpMyAdmin kholein.

Naya database banayein: pk_factory_db.

database.sql ke contents ko SQL tab mein paste karke Go par click karein.

2. Server Configuration
Saari files (db.php, index.php, view_report.php) ko C:/xampp/htdocs/pk_manager/ folder mein rakhein.

db.php mein apna MySQL username aur password check kar lein (Default: user='root', pass='').

3. Application Run
Browser mein jayein aur type karein: http://localhost/pk_manager/index.php.

📋 Data Format (QR String)
QR code ke andar data is format mein store hota hai: Doff_No | Material | Denier | Machine | Cords | TPM | Doff_DateTime | Use_After_DateTime

📊 Status Meanings
🟢 READY: Package ko 24 ghante ki curing mil chuki hai aur wo use ke liye taiyaar hai.

🟡 CURING: Package abhi process mein hai, 24 ghante poore nahi huye hain.

📝 Maintenance
Excel report download karne ke liye Reports page par "Download Excel" button ka use karein.

Duplicate entries SQL level par UNIQUE constraint ki wajah se block ho jati hain.

Developed by: Prabhat Kumar Year: 2026
