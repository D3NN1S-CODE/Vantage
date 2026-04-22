<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$otherNationalities = [
    'Afghanistan','Albania','Algeria','Andorra','Angola','Antigua and Barbuda','Argentina','Armenia','Australia','Austria','Azerbaijan',
    'Bahamas','Bahrain','Bangladesh','Barbados','Belarus','Belgium','Belize','Benin','Bhutan','Bolivia','Bosnia and Herzegovina','Botswana','Brazil','Brunei','Bulgaria','Burkina Faso','Burundi',
    'Cabo Verde','Cambodia','Cameroon','Canada','Central African Republic','Chad','Chile','China','Colombia','Comoros','Congo (Brazzaville)','Congo (Kinshasa)','Costa Rica','Côte d’Ivoire','Croatia','Cuba','Cyprus','Czechia',
    'Denmark','Djibouti','Dominica','Dominican Republic',
    'Ecuador','Egypt','El Salvador','Equatorial Guinea','Eritrea','Estonia','Eswatini','Ethiopia',
    'Fiji','Finland','France',
    'Gabon','Gambia','Georgia','Germany','Ghana','Greece','Grenada','Guatemala','Guinea','Guinea-Bissau','Guyana',
    'Haiti','Honduras','Hungary',
    'Iceland','India','Indonesia','Iran','Iraq','Ireland','Israel','Italy',
    'Jamaica','Japan','Jordan',
    'Kazakhstan','Kenya','Kiribati','Kuwait','Kyrgyzstan',
    'Laos','Latvia','Lebanon','Lesotho','Liberia','Libya','Liechtenstein','Lithuania','Luxembourg',
    'Madagascar','Malawi','Malaysia','Maldives','Mali','Malta','Marshall Islands','Mauritania','Mauritius','Mexico','Micronesia','Moldova','Monaco','Mongolia','Montenegro','Morocco','Mozambique','Myanmar',
    'Namibia','Nauru','Nepal','Netherlands','New Zealand','Nicaragua','Niger','North Korea','North Macedonia','Norway',
    'Oman',
    'Pakistan','Palau','Panama','Papua New Guinea','Paraguay','Peru','Philippines','Poland','Portugal',
    'Qatar',
    'Romania','Russia','Rwanda',
    'Saint Kitts and Nevis','Saint Lucia','Saint Vincent and the Grenadines','Samoa','San Marino','São Tomé and Príncipe','Saudi Arabia','Senegal','Serbia','Seychelles','Sierra Leone','Singapore','Slovakia','Slovenia','Solomon Islands','Somalia','South Africa','South Korea','South Sudan','Spain','Sri Lanka','Sudan','Suriname','Sweden','Switzerland','Syria',
    'Taiwan','Tajikistan','Tanzania','Thailand','Timor-Leste','Togo','Tonga','Trinidad and Tobago','Tunisia','Turkey','Turkmenistan','Tuvalu',
    'Uganda','Ukraine','United Arab Emirates','United Kingdom','United States','Uruguay','Uzbekistan',
    'Vanuatu','Vatican City','Venezuela','Vietnam',
    'Yemen',
    'Zambia','Zimbabwe'
];
sort($otherNationalities, SORT_STRING);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $uploadDir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'customers';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0775, true);
    }

    $saveUpload = function (string $key, array $allowedMime) use ($uploadDir): ?string {
        if (!isset($_FILES[$key]) || !is_array($_FILES[$key]) || ($_FILES[$key]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }

        $tmpName = $_FILES[$key]['tmp_name'] ?? '';
        if (!is_uploaded_file($tmpName)) {
            return null;
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmpName) ?: '';
        if (!in_array($mime, $allowedMime, true)) {
            return null;
        }

        $ext = match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'application/pdf' => 'pdf',
            default => 'bin'
        };

        $fileName = bin2hex(random_bytes(16)) . '.' . $ext;
        $dest = $uploadDir . DIRECTORY_SEPARATOR . $fileName;
        if (!move_uploaded_file($tmpName, $dest)) {
            return null;
        }

        return 'uploads/customers/' . $fileName;
    };

    // Collect and sanitize input
    $customer_id = 'C' . rand(100, 999);
    $first_name = trim($_POST['first_name'] ?? '');
    $middle_name = $_POST['middle_name'] ?? '';
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $nationality = trim($_POST['nationality'] ?? '');
    $nin = $_POST['nin'] ?? null;
    $state = $_POST['state'] ?? null;
    $lga = $_POST['lga'] ?? null;
    $address = $_POST['address'];
    $account_number = $_POST['account_number'] ?? '002' . rand(1000000, 9999999);

    $id_document = $saveUpload('id_document', ['image/jpeg', 'image/png', 'image/webp', 'application/pdf']);
    $passport_photo = $saveUpload('passport_photo', ['image/jpeg', 'image/png', 'image/webp']);

    $stmt = $pdo->prepare("INSERT INTO customers (customer_id, first_name, middle_name, last_name, email, phone_number, nationality, nin, state_of_origin, lga, residential_address, account_number, id_document, passport_photo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    if ($stmt->execute([$customer_id, $first_name, $middle_name, $last_name, $email, $phone, $nationality, $nin, $state, $lga, $address, $account_number, $id_document, $passport_photo])) {
        $customer_id_pk = $pdo->lastInsertId();
        $pdo->prepare("INSERT INTO savings (customer_id, balance) VALUES (?, 0.00)")->execute([$customer_id_pk]);
        $pdo->prepare("INSERT INTO notifications (customer_id, title, message) VALUES (?, ?, ?)")->execute([$customer_id_pk, 'Profile Created', "New customer profile for $first_name $last_name has been created successfully."]);
        header("Location: customer_view.php?success=1");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Customer - Vantage</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .form-card { background: white; padding: 3rem; border-radius: 20px; box-shadow: var(--card-shadow); max-width: 1000px; margin: 0 auto; }
        .form-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; margin-bottom: 2rem; }
        .form-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; margin-bottom: 2rem; }
        .section-box { background: #fbfbfb; padding: 2.5rem; border-radius: 15px; border: 1px solid #f0f0f0; margin-bottom: 2rem; display: none; }
        .section-box.show { display: block; animation: slideDown 0.4s ease; }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        .upload-area { border: 2px dashed #ddd; padding: 2.5rem; border-radius: 15px; text-align: center; background: #fff; cursor: pointer; transition: 0.3s; }
        .upload-area:hover { border-color: var(--primary-blue); background: rgba(29, 78, 216, 0.02); }
        .btn-save { width: 100%; padding: 1.25rem; background: var(--primary-gradient); color: white; border: none; border-radius: 12px; font-weight: 700; cursor: pointer; font-size: 1rem; box-shadow: 0 10px 30px rgba(29, 78, 216, 0.18); transition: 0.3s; }
        .btn-save:hover { transform: translateY(-2px); background: var(--primary-gradient-hover); box-shadow: 0 14px 40px rgba(29, 78, 216, 0.22); }
        .form-label { font-weight: 600; color: #333; margin-bottom: 0.75rem; display: block; }
    </style>
</head>
<body class="app-container">
    <?php include 'includes/sidebar.php'; ?>
    <main class="main-content">
        <?php include 'includes/header.php'; ?>
        
        <div class="content-wrapper animate__animated animate__fadeIn">
            <h1 style="font-weight: 700; font-size: 1.75rem; margin-bottom: 2.5rem;">Create a new customer profile</h1>
            
            <form action="" method="POST" class="form-card" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">First Name <span style="color:red">*</span></label>
                        <input type="text" name="first_name" class="form-control" placeholder="John" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Middle Name (Optional)</label>
                        <input type="text" name="middle_name" class="form-control" placeholder="Michael">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Last Name <span style="color:red">*</span></label>
                        <input type="text" name="last_name" class="form-control" placeholder="Smith" required>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Email Address <span style="color:red">*</span></label>
                        <input type="email" name="email" class="form-control" placeholder="name@email.com" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone Number <span style="color:red">*</span></label>
                        <input type="text" name="phone" class="form-control" placeholder="+234 800 000 0000" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Account Number (Optional)</label>
                        <input type="text" name="account_number" class="form-control" placeholder="0123456789">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 2.5rem;">
                    <label class="form-label">Nationality <span style="color:red">*</span></label>
                    <select name="nationality" id="natSelect" class="form-control" required onchange="handleNationality()">
                        <option value="Nigerian" selected>Nigerian</option>
                        <?php foreach ($otherNationalities as $nat): ?>
                            <option value="<?php echo htmlspecialchars($nat); ?>"><?php echo htmlspecialchars($nat); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Nigerian Specific Info -->
                <div id="nigerianBox" class="section-box">
                    <h3 style="color: #2E7D32; font-weight: 700; font-size: 1rem; margin-bottom: 2rem;">Nigerian Citizen Information</h3>
                    <div class="form-group" style="margin-bottom: 1.5rem;">
                        <label class="form-label">National Identification Number (NIN) <span style="color:red">*</span></label>
                        <input type="text" name="nin" class="form-control" placeholder="123456789">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">State of Origin <span style="color:red">*</span></label>
                            <select name="state" class="form-control"><option value="">Select state</option><option value="Lagos">Lagos</option></select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">LGA <span style="color:red">*</span></label>
                            <select name="lga" class="form-control"><option value="">Select LGA</option></select>
                        </div>
                    </div>
                </div>

                <!-- Non-Nigerian Specific Info -->
                <div id="nonNigerianBox" class="section-box">
                    <h3 style="color: var(--primary-orange); font-weight: 700; font-size: 1rem; margin-bottom: 2rem;">Legal Documentation</h3>
                    <div class="form-group">
                        <label class="form-label">Legal Identification Document <span style="color:red">*</span></label>
                        <div class="upload-area" id="idDocArea">
                            <p style="margin:0; font-size: 0.9rem; color: var(--text-grey);">Please upload a valid government-issued ID (Passport, Driver's License, etc.)</p>
                            <input type="file" name="id_document" id="idDocInput" accept=".pdf,image/*" style="display:none">
                            <button type="button" id="idDocBtn" style="margin-top: 1.5rem; background: #fff; border: 1.5px solid #eee; padding: 0.75rem 1.5rem; border-radius: 10px; font-weight: 600;">Choose file</button>
                            <div id="idDocName" style="margin-top: 0.75rem; font-size: 0.85rem; font-weight: 600; color: var(--primary-black); display:none;"></div>
                        </div>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 2.5rem;">
                    <label class="form-label">Residential Address <span style="color:red">*</span> <span style="background: #FFEBEE; color: #D32F2F; font-size: 0.65rem; padding: 0.2rem 0.6rem; border-radius: 5px; font-weight: 700; margin-left: 0.5rem;">NOT VERIFIED</span></label>
                    <textarea name="address" class="form-control" placeholder="Enter your full residential address" style="height: 100px; resize: none;" required></textarea>
                </div>

                <div class="form-group" style="margin-bottom: 3rem;">
                    <label class="form-label">Passport-Sized Photo <span style="color:red">*</span></label>
                    <div class="upload-area" id="passportArea">
                        <p style="margin:0; font-size: 0.9rem; color: var(--text-grey);">Please upload a recent passport-sized photograph</p>
                        <input type="file" name="passport_photo" id="passportInput" accept="image/*" style="display:none">
                        <button type="button" id="passportBtn" style="margin-top: 1.5rem; background: #fff; border: 1.5px solid #eee; padding: 0.75rem 1.5rem; border-radius: 10px; font-weight: 600;">Choose file</button>
                        <div id="passportName" style="margin-top: 0.75rem; font-size: 0.85rem; font-weight: 600; color: var(--primary-black); display:none;"></div>
                    </div>
                </div>

                <button type="submit" class="btn-save">Save Profile</button>
            </form>
        </div>
    </main>

    <script>
        function handleNationality() {
            const val = document.getElementById('natSelect').value;
            const nig = document.getElementById('nigerianBox');
            const non = document.getElementById('nonNigerianBox');
            
            nig.classList.remove('show');
            non.classList.remove('show');
            
            if (val === 'Nigerian') nig.classList.add('show');
            if (val && val !== 'Nigerian') non.classList.add('show');
        }

        document.addEventListener('DOMContentLoaded', handleNationality);

        document.addEventListener('DOMContentLoaded', () => {
            const bindUpload = (btnId, areaId, inputId, nameId) => {
                const btn = document.getElementById(btnId);
                const area = document.getElementById(areaId);
                const input = document.getElementById(inputId);
                const nameEl = document.getElementById(nameId);
                if (!btn || !area || !input || !nameEl) return;

                const open = () => input.click();
                btn.addEventListener('click', open);
                area.addEventListener('click', (e) => {
                    const target = e.target;
                    if (target && target.tagName && target.tagName.toLowerCase() === 'button') return;
                    open();
                });

                input.addEventListener('change', () => {
                    if (input.files && input.files[0]) {
                        nameEl.textContent = input.files[0].name;
                        nameEl.style.display = 'block';
                    } else {
                        nameEl.style.display = 'none';
                        nameEl.textContent = '';
                    }
                });
            };

            bindUpload('idDocBtn', 'idDocArea', 'idDocInput', 'idDocName');
            bindUpload('passportBtn', 'passportArea', 'passportInput', 'passportName');
        });
    </script>
</body>
</html>
