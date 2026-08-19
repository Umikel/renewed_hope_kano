<?php
session_start();
require_once 'config/database.php';

// Ward data for Kano State
$wardsData = [
    
    "Dala" => ["Dala", "Gwammaja", "Kablo", "Kofar Ruwa", "Kantudu", "Kofar Mazugal", "Malam Matori", "Sheka"],
    "Ajingi" => ["Ajingi", "Balare", "Chula", "Dabawa", "Dundubus", "Gafasa", "Gurduba", "Kunkurawa", "Torankawa", "Unguwar Bai"],
    "Albasu" => ["Albasu Central", "Bataiya", "Chamarana", "Daho", "Fanda", "Faragai", "Gagarame", "Hungu", "Saya-Saya", "Tsangaya"],
    "Fagge" => ["Fagge A", "Fagge B", "Fagge C", "Fagge D", "Kwana Hudu", "Rijiyar Zaki", "Sani Mainagge", "Unguwar Dosa"],
    "Gwale" => ["Dabarao", "Diso", "Gorondutse", "Gwale", "Kurna", "Malam Madori", "Matazu", "Sani Abacha Quarters"],
    "Kano Municipal" => ["Jakara", "Sheshe", "Sharifai", "Indabo", "Kofar Wambai", "Kofar Kudu", "Kofar Famfo", "Zaitawa"],
    "Kumbotso" => ["Chiranchi", "Challawa", "Danbare", "Gyanawa", "Kumbotso", "Na'ibawa", "Panshekara", "Unguwar Uku"],
    "Nasarawa" => ["Dakata", "Giginyu", "Hotoro North", "Hotoro South", "Kawaji", "Nasarawa", "Tudun Murtala", "Tudun Wazirchi"],
    "Tarauni" => ["Darmanawa", "Gyadi-Gyadi Arewa", "Gyadi-Gyadi Kudu", "Haura", "Kulawa", "Tarauni", "Unguwa Uku", "Yakasai"],
    "Ungoggo" => ["Gadon Kaya", "Gogori", "Jama'a", "Karkasara", "Katsina Road", "Shahuci", "Ungoggo", "Zango"],
    "Ajingi" => ["Ajingi", "Balare", "Chula", "Dawo", "Dugabau", "Gafasa", "Kadade", "Toranke"],
    "Albasu" => ["Albasu", "Batagawu", "Bauta", "Daho", "Fanda", "Faruruwa", "Gidan Sani", "Hungu"],
    "Bagwai" => ["Bagwai", "Gadanya", "Kadawa", "Kwami", "Rimin Dako", "Romo", "Sare-Sare", "Wuro Bagga"],
    "Bebeji" => ["Bebeji", "Baguda", "Damau", "Gurjiya", "Kuki", "Rahama", "Ranka", "Wak"],
    "Bichi" => ["Bichi", "Bachirawa", "Danmarke", "Fagolo", "Kaukau", "Kyalli", "Makarfi", "Muntsira"],
    "Bunkure" => ["Bunkure", "Barkum", "Bono", "Chidari", "Dawaki", "Gafan", "Kulluwa", "Sansan"],
    "Dambatta" => ["Dambatta", "Ajumawa", "Danbaure", "Danlagi", "Goron Maje", "Jaba", "Kureken Sani", "Sogiji"],
    "Dawakin Kudu" => ["Dawakin Kudu", "Danbagina", "Dawaki", "Ganduje", "Garo", "Jido", "Tamburawa", "Tsaure"],
    "Dawakin Tofa" => ["Dawakin Tofa", "Daurawa", "Jalli", "Kwarin Garki", "Marke", "Tattarawa", "Tudu", "Yan Dalla"],
    "Doguwa" => ["Doguwa", "Riruwai", "Tagwaye", "Barka", "Fauta", "Iyatawa", "Rimin Gado", "Zainabi"],
    "Gabasawa" => ["Gabasawa", "Jama'a", "Kaka", "Kumbotso", "Tarauni", "Yammedi", "Zakirai", "Zurfi"],
    "Garko" => ["Garko", "Dal", "Duma", "Garin Ali", "Gurun", "Kafin Dangi", "Kargo", "Raba"],
    "Garun Mallam" => ["Garun Mallam", "Chiromawa", "Jama'a", "Joben", "Kadawa", "Kurugu", "Makina", "Rurum"],
    "Gaya" => ["Gaya", "Agala", "Bamaina", "Kadandani", "Kademi", "Kazawa", "Wudilawa", "Zakarai"],
    "Gezawa" => ["Gezawa", "Gurun", "Jogana", "Kawarau", "Ketawa", "Mandawari", "Sarari", "Tumbau"],
    "Gwarzo" => ["Gwarzo", "Gatafa", "Getso", "Gurun", "Jama'a", "Kara", "Kutama", "Lakwaya"],
    "Kabo" => ["Kabo", "Dugabau", "Gammo", "Gora", "Kantudu", "Katsinawa", "Kofa", "Yarko"],
    "Karaye" => ["Karaye", "Dakayawa", "Dindere", "Gafan", "Kurugu", "Tudun Kaya", "Yammedi", "Zango"],
    "Kibiya" => ["Kibiya", "Dutsin Gaya", "Fammar", "Fa'isa", "Kahnawa", "Nassarawa", "Rahama", "Sabon Gari"],
    "Kiru" => ["Kiru", "Balari", "Bani", "Dawaki", "Galo", "Gidan Bani", "Gurun", "Kogo"],
    "Kunchi" => ["Kunchi", "Bumbum", "Gharti", "Gwarmai", "Kasuwar Kuka", "Mai Unguwa", "Sho", "Yandadi"],
    "Kura" => ["Kura", "Dala", "Gurun", "Kampani", "Kura Kudu", "Kura Arewa", "Riga", "Zango"],
    "Madobi" => ["Madobi", "Babban Gida", "Cinkoso", "Dan Isha", "Galo", "Gurjiya", "Kadanawa", "Karya"],
    "Makoda" => ["Makoda", "Babbar Riga", "Dan Hausa", "Dazara", "Guburji", "Jubarar Kudu", "Jubarar Arewa", "Mallawa"],
    "Minjibir" => ["Minjibir", "Bunkure", "Ganuwa", "Gwari", "Jido", "Kantudu", "Kumurya", "Zango"],
    "Rano" => ["Rano", "Dawaki", "Lausu", "Madachi", "Rurum", "Saban Dashi", "Tudun Wada", "Yalwa"],
    "Rimin Gado" => ["Rimin Gado", "Chediya", "Kadawa", "Kaka", "Karofi", "Kibiya", "Rimin Gado", "Tumbau"],
    "Rogo" => ["Rogo", "Bauni", "Belu", "Gajida", "Jemagu", "Kware", "Malamawa", "Rogo"],
    "Shanono" => ["Shanono", "Alajawa", "Bagiwa", "Farfaru", "Gadan", "Kasuwar Kofa", "Koron Allah", "Yar Kanya"],
    "Sumaila" => ["Sumaila", "Gala", "Gani", "Jammaje", "Kofa", "Rimi", "Tara", "Tudu"],
    "Takai" => ["Takai", "Bagwaro", "Durbunde", "Fako", "Falgore", "Hausawa", "Kachako", "Katsira"],
    "Tofa" => ["Tofa", "Dagaye", "Doka", "Gwarmai", "Jalli", "Lambu", "Mai Unguwa", "Rimi"],
    "Tsanyawa" => ["Tsanyawa", "Bilbis", "Chidari", "Daddara", "Dawanau", "Gurun", "Kwantakwa", "Yar Gaya"],
    "Tudun Wada" => ["Tudun Wada", "Baburi", "Burum Burum", "Dariya", "Jama'a", "Kadade", "Karefa", "Sabon Gari"],
    "Warawa" => ["Warawa", "Amarawa", "Dakata", "Galadanchi", "Gogel", "Jigawa", "Madari", "Maje"],
    "Wudil" => ["Wudil", "Dal", "Dankaza", "Dinku", "Garin Baka", "Jama'a", "Kaduna", "Sabon Gari"]
];

$message = isset($_SESSION['message']) ? $_SESSION['message'] : null;
$messageType = isset($_SESSION['message_type']) ? $_SESSION['message_type'] : null;
$formData = isset($_SESSION['form_data']) ? $_SESSION['form_data'] : [];
unset($_SESSION['message']);
unset($_SESSION['message_type']);
unset($_SESSION['form_data']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover, user-scalable=yes">
    <title>RHA Polling Unit Coordinators | Kano State</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f0f9f0;
            font-family: 'Inter', sans-serif;
            padding: 24px 16px 48px 16px;
            color: #1a2e1a;
        }

        .form-container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 36px;
            box-shadow: 0 20px 35px -12px rgba(0, 40, 0, 0.15);
            overflow: hidden;
        }

        .form-header {
            background: white;
            padding: 28px 24px 20px 24px;
            text-align: center;
            border-bottom: 1px solid #e2f0e2;
        }

        .logo-area {
            display: flex;
            justify-content: center;
            margin-bottom: 18px;
        }

        .logo-img {
            max-width: 110px;
            height: auto;
            display: block;
            border-radius: 20px;
            box-shadow: 0 6px 14px rgba(0, 20, 0, 0.08);
            background: #ffffff;
            padding: 4px;
            object-fit: contain;
        }

        .header-title {
            font-size: 1.5rem;
            font-weight: 700;
            line-height: 1.3;
            color: #1e4a1e;
            margin-bottom: 6px;
        }

        .header-sub {
            font-size: 0.9rem;
            font-weight: 500;
            color: #2c6e2c;
            background: #eef5ee;
            display: inline-block;
            padding: 5px 12px;
            border-radius: 40px;
        }

        .coordinator-badge {
            margin-top: 12px;
            font-weight: 600;
            color: #1e5a1e;
            font-size: 1rem;
            background: #e8f3e8;
            padding: 6px 16px;
            border-radius: 50px;
            display: inline-block;
        }

        .required-star {
            color: #c7362b;
            font-weight: 700;
            margin-left: 2px;
        }

        form {
            padding: 24px 24px 32px 24px;
        }

        .input-group {
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
        }

        label {
            font-weight: 600;
            font-size: 0.85rem;
            margin-bottom: 6px;
            color: #1d3b1d;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        label i {
            color: #2e7d32;
            font-size: 0.85rem;
            width: 18px;
        }

        input, select {
            font-family: 'Inter', sans-serif;
            font-size: 1rem;
            padding: 14px 16px;
            border: 1.5px solid #ddeede;
            border-radius: 24px;
            background-color: #ffffff;
            transition: all 0.2s;
            outline: none;
            color: #1b2e1b;
            font-weight: 500;
        }

        select {
            appearance: none;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="%232e7d32" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>');
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 18px;
        }

        input:focus, select:focus {
            border-color: #2e7d32;
            box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.2);
        }

        .radio-group {
            display: flex;
            gap: 24px;
            align-items: center;
            flex-wrap: wrap;
            margin-top: 6px;
        }

        .radio-option {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .radio-option input {
            width: 18px;
            height: 18px;
            accent-color: #2e7d32;
            margin: 0;
            padding: 0;
        }

        .helper-text {
            font-size: 0.7rem;
            color: #5a7a5a;
            margin-top: 5px;
            margin-left: 12px;
        }
        
        .agent-hint {
            background: #eef5ee;
            border-left: 3px solid #2e7d32;
            padding: 8px 12px;
            border-radius: 16px;
            font-size: 0.7rem;
            color: #1e5a1e;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .agent-hint i {
            color: #2e7d32;
            font-size: 0.8rem;
        }

        .row-2col {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }

        .row-2col .input-group {
            flex: 1;
            min-width: 130px;
        }

        .submit-btn {
            background: linear-gradient(105deg, #1f6e1f 0%, #2a8e2a 100%);
            border: none;
            width: 100%;
            padding: 16px;
            font-size: 1.1rem;
            font-weight: 700;
            border-radius: 48px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            cursor: pointer;
            transition: all 0.25s ease;
            margin-top: 28px;
            box-shadow: 0 8px 18px rgba(30, 80, 30, 0.25);
        }

        .submit-btn:hover {
            background: linear-gradient(105deg, #155c15, #1f731f);
            transform: scale(0.98);
        }

        .form-message {
            margin-top: 20px;
            padding: 12px;
            border-radius: 40px;
            text-align: center;
            font-weight: 500;
            font-size: 0.85rem;
            display: none;
        }

        .success-msg {
            background: #e0f2e0;
            color: #1e5a1e;
            border-left: 4px solid #2e7d32;
        }

        .error-msg {
            background: #fee9e6;
            color: #b13e2d;
            border-left: 4px solid #c7362b;
        }
        
        .error-border {
            border-color: #c7362b !important;
            background-color: #fff5f5 !important;
        }
        
        .success-border {
            border-color: #2e7d32 !important;
        }
        
        .error-text {
            color: #c7362b;
            font-size: 0.7rem;
            margin-top: 5px;
            margin-left: 12px;
        }

        @media (max-width: 480px) {
            body {
                padding: 16px 12px 32px 12px;
            }
            form {
                padding: 18px 18px 28px 18px;
            }
            .header-title {
                font-size: 1.3rem;
            }
        }

        footer {
            text-align: center;
            font-size: 0.7rem;
            color: #588557;
            padding: 16px 20px 20px;
            border-top: 1px solid #eaf3ea;
            background: white;
        }
    </style>
</head>
<body>
<div class="form-container">
    <div class="form-header">
        <div class="logo-area">
            <img src="images/logo.jpeg" alt="RHA Logo" class="logo-img" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 200 200\'%3E%3Crect width=\'200\' height=\'200\' fill=\'%231D6B2B\' rx=\'40\'/%3E%3Ccircle cx=\'100\' cy=\'100\' r=\'78\' fill=\'white\' stroke=\'%23FFD966\' stroke-width=\'5\'/%3E%3Ctext x=\'100\' y=\'118\' font-size=\'42\' font-family=\'Arial, sans-serif\' font-weight=\'bold\' text-anchor=\'middle\' fill=\'%231D6B2B\'%3ERHA%3C/text%3E%3C/svg%3E';">
        </div>
        <div class="header-title">RENEWED HOPE AMBASSADORS (RHA) OF </div>
        <div class="header-sub">PRESIDENT BOLA AHMED TINUBU (GCFR)</div>
        <div class="header-title">KANO STATE</div>
        <div class="coordinator-badge"><i class="fas fa-check-circle"></i> Polling Unit Coordinators</div>
    </div>

    <?php if ($message): ?>
    <div id="serverMessage" class="form-message <?php echo $messageType; ?>" style="display: block; margin: 0 24px;">
        <?php echo $message; ?>
    </div>
    <?php endif; ?>

    <form id="coordinatorForm" action="process.php" method="post" novalidate>
        <div class="input-group">
            <label><i class="fas fa-user-shield"></i> Code <span class="required-star">*</span></label>
            <input type="text" id="agentCode" name="agentCode" value="<?php echo htmlspecialchars($formData['agentCode'] ?? ''); ?>" placeholder="Enter agent code (provided by LGA Coordinator / Team Leader" autocomplete="off">
            <div class="agent-hint">
                <i class="fas fa-info-circle"></i>
                <span>
                <strong>Note:</strong> 
                Agent Code required: This code is provided by your Local Government Coordinator or Team Leader. Please obtain it before submitting the form.</span>
            </div>
            <div class="error-text" id="agentCodeError"></div>
        </div>

       
        <div class="input-group">
            <label><i class="fas fa-building"></i> Select Local Government <span class="required-star">*</span></label>
            <select id="lgaName" name="localGovernment">
                <option value="" disabled selected>-- Choose LGA --</option>
                <?php foreach(array_keys($wardsData) as $lga): ?>
                <option value="<?php echo htmlspecialchars($lga); ?>" <?php echo (($formData['localGovernment'] ?? '') == $lga) ? 'selected' : ''; ?>><?php echo htmlspecialchars($lga); ?></option>
                <?php endforeach; ?>
            </select>
            <div class="error-text" id="lgaNameError"></div>
        </div>

        <div class="input-group">
            <label><i class="fas fa-layer-group"></i> Ward <span class="required-star">*</span></label>
            <select id="ward" name="ward" disabled>
                <option value="" disabled selected>-- First select Local Government --</option>
            </select>
            <div class="helper-text" id="wardHelper">Wards will appear after selecting LGA</div>
            <div class="error-text" id="wardError"></div>
        </div>

        <div class="input-group">
            <label><i class="fas fa-vote-yea"></i> Polling Unit (PU Code) <span class="required-star">*</span></label>
            <input type="text" id="pollingUnit" name="pollingUnit" value="<?php echo htmlspecialchars($formData['pollingUnit'] ?? ''); ?>" placeholder="e.g., 01/02/03/012">
            <div class="helper-text">Only numbers (0-9) and forward slashes (/) are allowed (e.g., 01/02/03/012)</div>
            <div class="error-text" id="pollingUnitError"></div>
        </div>

        <div class="input-group">
            <label><i class="fas fa-id-card"></i> VIN <span class="required-star">*</span></label>
            <input type="text" id="vin" name="vin" value="<?php echo htmlspecialchars($formData['vin'] ?? ''); ?>" placeholder="Voter Identification Number">
            <div class="helper-text">Unique Voter ID / VIN number (minimum 19 characters)</div>
            <div class="error-text" id="vinError"></div>
        </div>

        <div class="input-group">
            <label><i class="fas fa-user"></i> Name <span class="required-star">*</span></label>
            <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($formData['fullname'] ?? ''); ?>" placeholder="Enter Your Fullname">
            <div class="error-text" id="fullnameError"></div>
        </div>

        <div class="input-group">
            <label><i class="fas fa-venus-mars"></i> Gender <span class="required-star">*</span></label>
            <div class="radio-group">
                <label class="radio-option"><input type="radio" name="gender" value="Male" <?php echo (($formData['gender'] ?? '') == 'Male') ? 'checked' : ''; ?>> Male</label>
                <label class="radio-option"><input type="radio" name="gender" value="Female" <?php echo (($formData['gender'] ?? '') == 'Female') ? 'checked' : ''; ?>> Female</label>
            </div>
            <div class="error-text" id="genderError"></div>
        </div>

        <div class="input-group">
            <label><i class="fas fa-phone-alt"></i> Phone Number <span class="required-star">*</span></label>
            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($formData['phone'] ?? ''); ?>" placeholder="0803 123 4567">
            <div class="helper-text">Nigerian phone number (e.g., 08031234567)</div>
            <div class="error-text" id="phoneError"></div>
        </div>

        <div class="input-group">
            <label><i class="fas fa-fingerprint"></i> NIN <span class="required-star">*</span></label>
            <input type="text" id="nin" name="nin" value="<?php echo htmlspecialchars($formData['nin'] ?? ''); ?>" placeholder="National Identification Number" maxlength="11">
            <div class="helper-text">11 digits NIN (Numbers only)</div>
            <div class="error-text" id="ninError"></div>
        </div>

        

        <div class="row-2col">
            <div class="input-group">
                <label><i class="fas fa-university"></i> Bank <span class="required-star">*</span></label>
                <select id="bankName" name="bankName">
                    <option value="" disabled selected>Select Nigerian Bank</option>
                    <optgroup label="Commercial Banks">
                        <option <?php echo (($formData['bankName'] ?? '') == 'Access Bank') ? 'selected' : ''; ?>>Access Bank</option>
                        <option <?php echo (($formData['bankName'] ?? '') == 'Access Bank (Diamond)') ? 'selected' : ''; ?>>Access Bank (Diamond)</option>
                        <option <?php echo (($formData['bankName'] ?? '') == 'Citibank Nigeria') ? 'selected' : ''; ?>>Citibank Nigeria</option>
                        <option <?php echo (($formData['bankName'] ?? '') == 'Ecobank Nigeria') ? 'selected' : ''; ?>>Ecobank Nigeria</option>
                        <option <?php echo (($formData['bankName'] ?? '') == 'Fidelity Bank') ? 'selected' : ''; ?>>Fidelity Bank</option>
                        <option <?php echo (($formData['bankName'] ?? '') == 'First Bank of Nigeria') ? 'selected' : ''; ?>>First Bank of Nigeria</option>
                        <option <?php echo (($formData['bankName'] ?? '') == 'First City Monument Bank (FCMB)') ? 'selected' : ''; ?>>First City Monument Bank (FCMB)</option>
                        <option <?php echo (($formData['bankName'] ?? '') == 'Globus Bank') ? 'selected' : ''; ?>>Globus Bank</option>
                        <option <?php echo (($formData['bankName'] ?? '') == 'Guaranty Trust Bank (GTBank)') ? 'selected' : ''; ?>>Guaranty Trust Bank (GTBank)</option>
                        <option <?php echo (($formData['bankName'] ?? '') == 'Heritage Bank') ? 'selected' : ''; ?>>Heritage Bank</option>
                        <option <?php echo (($formData['bankName'] ?? '') == 'Jaiz Bank') ? 'selected' : ''; ?>>Jaiz Bank</option>
                        <option <?php echo (($formData['bankName'] ?? '') == 'Keystone Bank') ? 'selected' : ''; ?>>Keystone Bank</option>
                        <option <?php echo (($formData['bankName'] ?? '') == 'Polaris Bank') ? 'selected' : ''; ?>>Polaris Bank</option>
                        <option <?php echo (($formData['bankName'] ?? '') == 'Providus Bank') ? 'selected' : ''; ?>>Providus Bank</option>
                        <option <?php echo (($formData['bankName'] ?? '') == 'Stanbic IBTC Bank') ? 'selected' : ''; ?>>Stanbic IBTC Bank</option>
                        <option <?php echo (($formData['bankName'] ?? '') == 'Standard Chartered Bank') ? 'selected' : ''; ?>>Standard Chartered Bank</option>
                        <option <?php echo (($formData['bankName'] ?? '') == 'Sterling Bank') ? 'selected' : ''; ?>>Sterling Bank</option>
                        <option <?php echo (($formData['bankName'] ?? '') == 'Suntrust Bank') ? 'selected' : ''; ?>>Suntrust Bank</option>
                        <option <?php echo (($formData['bankName'] ?? '') == 'Titan Trust Bank') ? 'selected' : ''; ?>>Titan Trust Bank</option>
                        <option <?php echo (($formData['bankName'] ?? '') == 'Union Bank of Nigeria') ? 'selected' : ''; ?>>Union Bank of Nigeria</option>
                        <option <?php echo (($formData['bankName'] ?? '') == 'United Bank for Africa (UBA)') ? 'selected' : ''; ?>>United Bank for Africa (UBA)</option>
                        <option <?php echo (($formData['bankName'] ?? '') == 'Unity Bank') ? 'selected' : ''; ?>>Unity Bank</option>
                        <option <?php echo (($formData['bankName'] ?? '') == 'Wema Bank') ? 'selected' : ''; ?>>Wema Bank</option>
                        <option <?php echo (($formData['bankName'] ?? '') == 'Zenith Bank') ? 'selected' : ''; ?>>Zenith Bank</option>
                    </optgroup>
                    
                </select>
                <div class="error-text" id="bankNameError"></div>
            </div>
            <div class="input-group">
                <label><i class="fas fa-dollar-sign"></i> Account Number <span class="required-star">*</span></label>
                <input type="text" id="accountNumber" name="accountNumber" value="<?php echo htmlspecialchars($formData['accountNumber'] ?? ''); ?>" placeholder="10-digit account number" maxlength="10" pattern="[0-9]{10}">
                <div class="helper-text">10-digit account number (Numbers only)</div>
                <div class="error-text" id="accountNumberError"></div>
            </div>
        </div>

        <button type="submit" class="submit-btn"><i class="fas fa-paper-plane"></i> Submit Application</button>
    </form>
    <footer>
        <i class="fas fa-shield-alt"></i> Data is secure & encrypted • RHA Kano State
    </footer>
</div>

<script>
const wardsData = <?php echo json_encode($wardsData); ?>;

const lgaSelect = document.getElementById('lgaName');
const wardSelect = document.getElementById('ward');
const pollingUnitInput = document.getElementById('pollingUnit');
const ninInput = document.getElementById('nin');
const accountNumberInput = document.getElementById('accountNumber');

// Polling unit validation (only numbers and slashes)
pollingUnitInput.addEventListener('input', function(e) {
    this.value = this.value.replace(/[^0-9/]/g, '');
});

// NIN validation (only numbers, max 11 digits)
ninInput.addEventListener('input', function(e) {
    this.value = this.value.replace(/[^0-9]/g, '').slice(0, 11);
});

// Account Number validation (only numbers, max 10 digits)
accountNumberInput.addEventListener('input', function(e) {
    this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
});

function populateWards() {
    const selectedLga = lgaSelect.value;
    const savedWard = "<?php echo htmlspecialchars($formData['ward'] ?? ''); ?>";
    
    if (!selectedLga) {
        wardSelect.innerHTML = '<option value="" disabled selected>-- First select Local Government --</option>';
        wardSelect.disabled = true;
        document.getElementById('wardHelper').innerHTML = 'Wards will appear after selecting LGA';
        return;
    }
    
    const wardsList = wardsData[selectedLga];
    if (wardsList && wardsList.length > 0) {
        let options = '<option value="" disabled selected>-- Select Ward --</option>';
        wardsList.forEach(ward => {
            const selected = (savedWard === ward) ? 'selected' : '';
            options += `<option value="${ward}" ${selected}>${ward}</option>`;
        });
        wardSelect.innerHTML = options;
        wardSelect.disabled = false;
        document.getElementById('wardHelper').innerHTML = `Select your ward from ${selectedLga} LGA`;
        
        if (savedWard) {
            wardSelect.value = savedWard;
        }
    }
}

lgaSelect.addEventListener('change', populateWards);
populateWards();

const serverMsg = document.getElementById('serverMessage');
if (serverMsg) {
    setTimeout(() => { serverMsg.style.display = 'none'; }, 5000);
}

// Client-side validation
document.getElementById('coordinatorForm').addEventListener('submit', function(e) {
    let isValid = true;
    
    // Clear previous errors
    document.querySelectorAll('.error-text').forEach(el => el.innerHTML = '');
    document.querySelectorAll('input, select').forEach(el => {
        el.classList.remove('error-border');
    });
    
    // Validate Agent Code
    const agentCode = document.getElementById('agentCode').value.trim().toLowerCase();
    const validCodes = ['ajingicoordinator01','ajingiteamleader01',
        'albasucoordinator01','albasuteamleader01',
        'bagwaicoordinator01','bagwaiteamleader01',
        'bebejicoordinator01','bebejiteamleader01',
        'bichicoordinator01','bichiteamleader01',
        'bunkurecoordinator01','bunkureteamleader01',
        'dalacoordinator01','dalateamleader01',
        'danbattacoordinator01','danbattateamleader01',
        'dawakinkuducoordinator01','dawakinkuduteamleader01',
        'dawakintofacoordinator01','dawakintofateamleader01',
        'doguwacoordinator01','doguwateamleader01',
        'faggecoordinator01','faggeteamleader01',
        'gabasawacoordinator01','gabasawateamleader01',
        'garkocoordinator01','garkoteamleader01',
        'garunmallamcoordinator01','garunmallamteamleader01',
        'gayacoordinator01','gayateamleader01',
        'gezawacoordinator01','gezawateamleader01',
        'gwalecoordinator01','gwaleteamleader01',
        'gwarzocoordinator01','gwarzoteamleader01',
        'kabocoordinator01','kaboteamleader01',
        'kanomunicipalcoordinator01','kanomunicipalteamleader01',
        'karayecoordinator01','karayeteamleader01',
        'kibiyacoordinator01','kibiyateamleader01',
        'kirucoordinator01','kiruteamleader01',
        'kumbotsocoordinator01','kumbotsoteamleader01',
        'kunchicoordinator01','kunchiteamleader01',
        'kuracoordinator01','kurateamleader01',
        'madobicoordinator01','madobiteamleader01',
        'makodacoordinator01','makodateamleader01',
        'minjibircoordinator01','minjibirteamleader01',
        'nasarawacoordinator01','nasarawateamleader01',
        'ranocoordinator01','ranoteamleader01',
        'rimingadocoordinator01','rimingadoteamleader01',
        'rogocoordinator01','rogoteamleader01',
        'shanonocoordinator01','shanonoteamleader01',
        'sumailacoordinator01','sumailateamleader01',
        'takaicoordinator01','takaiteamleader01',
        'taraunicoordinator01','tarauniteamleader01',
        'tofacoordinator01','tofateamleader01',
        'tsanyawacoordinator01','tsanyawateamleader01',
        'tudunwadacoordinator01','tudunwadateamleader01',
        'ungogocoordinator01','ungogoteamleader01',
        'warawacoordinator01','warawateamleader01',
        'wudilcoordinator01','wudilteamleader01'];
    if (!agentCode) {
        document.getElementById('agentCodeError').innerHTML = '❌ Agent Code is required';
        document.getElementById('agentCode').classList.add('error-border');
        isValid = false;
    } else if (!validCodes.includes(agentCode)) {
        document.getElementById('agentCodeError').innerHTML = '❌ Invalid Agent Code please.';
        document.getElementById('agentCode').classList.add('error-border');
        isValid = false;
    }
    
    // Validate LGA Code
    const lgaCode = document.getElementById('lgaCode').value.trim();
    if (!lgaCode) {
        document.getElementById('lgaCodeError').innerHTML = '❌ LGA Code is required';
        document.getElementById('lgaCode').classList.add('error-border');
        isValid = false;
    }
    
    // Validate Local Government
    const lgaName = document.getElementById('lgaName').value;
    if (!lgaName) {
        document.getElementById('lgaNameError').innerHTML = '❌ Please select a Local Government';
        document.getElementById('lgaName').classList.add('error-border');
        isValid = false;
    }
    
    // Validate Ward
    const ward = document.getElementById('ward').value;
    if (!ward || ward === '-- Select Ward --') {
        document.getElementById('wardError').innerHTML = '❌ Please select a Ward';
        document.getElementById('ward').classList.add('error-border');
        isValid = false;
    }
    
    // Validate Polling Unit
    const pollingUnit = document.getElementById('pollingUnit').value.trim();
    if (!pollingUnit) {
        document.getElementById('pollingUnitError').innerHTML = '❌ Polling Unit is required';
        document.getElementById('pollingUnit').classList.add('error-border');
        isValid = false;
    } else if (!/^[0-9\/]+$/.test(pollingUnit)) {
        document.getElementById('pollingUnitError').innerHTML = '❌ Polling Unit can only contain numbers (0-9) and forward slashes (/)';
        document.getElementById('pollingUnit').classList.add('error-border');
        isValid = false;
    }
    
    // Validate VIN
    const vin = document.getElementById('vin').value.trim();
    if (!vin) {
        document.getElementById('vinError').innerHTML = '❌ VIN is required';
        document.getElementById('vin').classList.add('error-border');
        isValid = false;
    } else if (vin.length < 6) {
        document.getElementById('vinError').innerHTML = '❌ VIN must be at least 6 characters';
        document.getElementById('vin').classList.add('error-border');
        isValid = false;
    }
    
    // Validate Name
    const fullname = document.getElementById('fullname').value.trim();
    if (!fullname) {
        document.getElementById('fullnameError').innerHTML = '❌ Full name is required';
        document.getElementById('fullname').classList.add('error-border');
        isValid = false;
    }
    
    // Validate Gender
    const gender = document.querySelector('input[name="gender"]:checked');
    if (!gender) {
        document.getElementById('genderError').innerHTML = '❌ Please select gender';
        isValid = false;
    }
    
    // Validate Phone
    const phone = document.getElementById('phone').value.trim();
    const phoneRegex = /^(0[789][01]\d{8}|[789][01]\d{8}|\+234[789][01]\d{8})$/;
    if (!phone) {
        document.getElementById('phoneError').innerHTML = '❌ Phone number is required';
        document.getElementById('phone').classList.add('error-border');
        isValid = false;
    } else if (!phoneRegex.test(phone.replace(/\s/g, ''))) {
        document.getElementById('phoneError').innerHTML = '❌ Invalid phone number. Use Nigerian format (e.g., 08031234567)';
        document.getElementById('phone').classList.add('error-border');
        isValid = false;
    }
    
    // Validate NIN (exactly 11 digits)
    const nin = document.getElementById('nin').value.trim();
    if (!nin) {
        document.getElementById('ninError').innerHTML = '❌ NIN is required';
        document.getElementById('nin').classList.add('error-border');
        isValid = false;
    } else if (!/^\d{11}$/.test(nin)) {
        document.getElementById('ninError').innerHTML = '❌ NIN must be exactly 11 digits (numbers only)';
        document.getElementById('nin').classList.add('error-border');
        isValid = false;
    }
    
    // Validate Account Name
    const accountName = document.getElementById('accountName').value.trim();
    if (!accountName) {
        document.getElementById('accountNameError').innerHTML = '❌ Account name is required';
        document.getElementById('accountName').classList.add('error-border');
        isValid = false;
    }
    
    // Validate Bank
    const bankName = document.getElementById('bankName').value;
    if (!bankName) {
        document.getElementById('bankNameError').innerHTML = '❌ Please select a bank';
        document.getElementById('bankName').classList.add('error-border');
        isValid = false;
    }
    
    // Validate Account Number (exactly 10 digits)
    const accountNumber = document.getElementById('accountNumber').value.trim();
    if (!accountNumber) {
        document.getElementById('accountNumberError').innerHTML = '❌ Account number is required';
        document.getElementById('accountNumber').classList.add('error-border');
        isValid = false;
    } else if (!/^\d{10}$/.test(accountNumber)) {
        document.getElementById('accountNumberError').innerHTML = '❌ Account number must be exactly 10 digits (numbers only)';
        document.getElementById('accountNumber').classList.add('error-border');
        isValid = false;
    }
    
    if (!isValid) {
        e.preventDefault();
        // Scroll to first error
        const firstError = document.querySelector('.error-border');
        if (firstError) {
            firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }
});
</script>
</body>
</html>