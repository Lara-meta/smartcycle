<?php
$pageTitle = "System Settings";

require_once '../includes/session.php';
requireRole('admin');

$settingsFile = '../admin/systemsettings_data.php';

$defaults = [
    'timezone' => 'GMT+8',
    'appearance' => 'light',
    'measurement' => 'metric',
    'region' => 'Malaysia',
    'language' => 'English',
    'campus_analytics' => true,
    'hub_map' => true,
    'moderate_tutorials' => true,
    'api_integrations' => true,
    'maintenance_mode' => false,
    'guest_access' => false,
];

if (file_exists($settingsFile)) {
    $settings = include $settingsFile;
} else {
    $settings = $defaults;
}

if (isset($_POST['action']) && $_POST['action'] === 'save_settings') {
    $settings = [
        'timezone' => $_POST['timezone'] ?? 'GMT+8',
        'appearance' => $_POST['appearance'] ?? 'light',
        'measurement' => $_POST['measurement'] ?? 'metric',
        'region' => $_POST['region'] ?? 'Malaysia',
        'language' => $_POST['language'] ?? 'English',
        'campus_analytics' => isset($_POST['campus_analytics']),
        'hub_map' => isset($_POST['hub_map']),
        'moderate_tutorials' => isset($_POST['moderate_tutorials']),
        'api_integrations' => isset($_POST['api_integrations']),
        'maintenance_mode' => isset($_POST['maintenance_mode']),
        'guest_access' => isset($_POST['guest_access']),
    ];
    file_put_contents(
        $settingsFile,
        "<?php\nreturn " . var_export($settings, true) . ";\n" 
    );
    header("Location: ../admin/system_settings.php"); 
    exit(); 
}

if (isset($_POST['action']) && $_POST['action'] === 'revert_defaults') {
    $settings = $defaults;
    file_put_contents(
        $settingsFile,
        "<?php\nreturn " . var_export($settings, true) . ";\n"
    );
    header("Location: ../admin/system_settings.php");
    exit();
}

function getCountryList() {
    return [
        "Afghanistan","Albania","Algeria","Andorra","Angola","Antigua and Barbuda","Argentina","Armenia",
        "Australia","Austria","Azerbaijan","Bahamas","Bahrain","Bangladesh","Barbados","Belarus","Belgium",
        "Belize","Benin","Bhutan","Bolivia","Bosnia and Herzegovina","Botswana","Brazil","Brunei","Bulgaria",
        "Burkina Faso","Burundi","Cabo Verde","Cambodia","Cameroon","Canada","Central African Republic",
        "Chad","Chile","China","Colombia","Comoros","Congo (Congo-Brazzaville)","Costa Rica","Croatia",
        "Cuba","Cyprus","Czechia","Democratic Republic of the Congo","Denmark","Djibouti","Dominica",
        "Dominican Republic","Ecuador","Egypt","El Salvador","Equatorial Guinea","Eritrea","Estonia",
        "Eswatini","Ethiopia","Fiji","Finland","France","Gabon","Gambia","Georgia","Germany","Ghana",
        "Greece","Grenada","Guatemala","Guinea","Guinea-Bissau","Guyana","Haiti","Honduras","Hungary",
        "Iceland","India","Indonesia","Iran","Iraq","Ireland","Israel","Italy","Ivory Coast","Jamaica",
        "Japan","Jordan","Kazakhstan","Kenya","Kiribati","Kuwait","Kyrgyzstan","Laos","Latvia","Lebanon",
        "Lesotho","Liberia","Libya","Liechtenstein","Lithuania","Luxembourg","Madagascar","Malawi",
        "Malaysia","Maldives","Mali","Malta","Marshall Islands","Mauritania","Mauritius","Mexico",
        "Micronesia","Moldova","Monaco","Mongolia","Montenegro","Morocco","Mozambique","Myanmar",
        "Namibia","Nauru","Nepal","Netherlands","New Zealand","Nicaragua","Niger","Nigeria","North Korea",
        "North Macedonia","Norway","Oman","Pakistan","Palau","Panama","Papua New Guinea","Paraguay",
        "Peru","Philippines","Poland","Portugal","Qatar","Romania","Russia","Rwanda",
        "Saint Kitts and Nevis","Saint Lucia","Saint Vincent and the Grenadines","Samoa","San Marino",
        "Sao Tome and Principe","Saudi Arabia","Senegal","Serbia","Seychelles","Sierra Leone","Singapore",
        "Slovakia","Slovenia","Solomon Islands","Somalia","South Africa","South Korea","South Sudan",
        "Spain","Sri Lanka","Sudan","Suriname","Sweden","Switzerland","Syria","Taiwan","Tajikistan",
        "Tanzania","Thailand","Timor-Leste","Togo","Tonga","Trinidad and Tobago","Tunisia","Turkey",
        "Turkmenistan","Tuvalu","Uganda","Ukraine","United Arab Emirates","United Kingdom",
        "United States","Uruguay","Uzbekistan","Vanuatu","Vatican City","Venezuela","Vietnam","Yemen",
        "Zambia","Zimbabwe"
    ];
}

function getLanguageList() {
    return [
        "Afrikaans","Albanian","Amharic","Arabic","Armenian","Azerbaijani","Basque","Belarusian",
        "Bengali","Bosnian","Bulgarian","Burmese","Catalan","Cebuano","Chinese (Simplified)",
        "Chinese (Traditional)","Croatian","Czech","Danish","Dutch","English","Estonian","Filipino",
        "Finnish","French","Georgian","German","Greek","Gujarati","Hausa","Hebrew","Hindi","Hungarian",
        "Icelandic","Igbo","Indonesian","Irish","Italian","Japanese","Javanese","Kannada","Kazakh",
        "Khmer","Korean","Kurdish","Kyrgyz","Lao","Latvian","Lithuanian","Macedonian","Malagasy",
        "Malay","Malayalam","Maltese","Maori","Marathi","Mongolian","Nepali","Norwegian","Pashto",
        "Persian","Polish","Portuguese","Punjabi","Romanian","Russian","Samoan","Serbian","Sesotho",
        "Shona","Sindhi","Sinhala","Slovak","Slovenian","Somali","Spanish","Sundanese","Swahili",
        "Swedish","Tajik","Tamil","Tatar","Telugu","Thai","Turkish","Turkmen","Ukrainian","Urdu",
        "Uzbek","Vietnamese","Welsh","Xhosa","Yoruba","Zulu"
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="../css/style.css"/>
    <link rel="stylesheet" href="../css/admin.css"/>
</head>
<body>
<div class="sc-layout">
    <?php include '../includes/sidebar.php'; ?>
    <div class="sc-content-wrapper">
        <?php include '../includes/header.php'; ?>
        <main class="sc-main">
            <h1>System Configuration</h1>

            <form method="POST" action="../admin/system_settings.php" id="sc-settings-form">
                <input type="hidden" name="action" value="save_settings">

                <div class="sc-settings-section">
                    <h2>System Panel</h2>

                    <div class="sc-settings-row">
                        <label>Timezone</label>
                        <select name="timezone">
                            <option value="GMT+8" <?php echo $settings['timezone']==='GMT+8'?'selected':''; ?>>GMT+8</option> 
                            <option value="GMT+0" <?php echo $settings['timezone']==='GMT+0'?'selected':''; ?>>GMT+0</option>
                        </select>
                    </div>

                    <div class="sc-settings-row">
                        <label>Appearance</label>
                        <select name="appearance">
                            <option value="light" <?php echo $settings['appearance']==='light'?'selected':''; ?>>Light</option> 
                            <option value="dark" <?php echo $settings['appearance']==='dark'?'selected':''; ?>>Dark</option>
                        </select>
                    </div>

                    <div class="sc-settings-row">
                        <label>Measurement Standards</label>
                        <select name="measurement">
                            <option value="metric" <?php echo $settings['measurement']==='metric'?'selected':''; ?>>Metric</option>
                            <option value="imperial" <?php echo $settings['measurement']==='imperial'?'selected':''; ?>>Imperial</option>
                        </select>
                    </div>

                    <div class="sc-settings-row">
                        <label>Region</label>
                        <select name="region">
                            <?php foreach (getCountryList() as $country): ?>
                                <option value="<?php echo htmlspecialchars($country); ?>"
                                    <?php echo $settings['region'] === $country ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($country); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="sc-settings-row">
                        <label>Language</label>
                        <select name="language">
                            <?php foreach (getLanguageList() as $lang): ?>
                                <option value="<?php echo htmlspecialchars($lang); ?>"
                                    <?php echo $settings['language'] === $lang ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($lang); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="sc-settings-section">
                    <h2>System Feature Toggles</h2>

                    <?php
                    $toggles = [
                        'campus_analytics' => 'Enable Campus Analytics',
                        'hub_map' => 'Enable Hub Map',
                        'moderate_tutorials' => 'Enable Moderate Tutorials',
                        'api_integrations' => 'Enable API Integrations',
                        'maintenance_mode' => 'Maintenance Mode',
                        'guest_access' => 'Allow Guest Access',
                    ];
                    foreach ($toggles as $key => $label): ?>
                        <div class="sc-settings-row">
                            <label><?php echo $label; ?></label>
                            <label class="sc-toggle-switch">
                                <input type="checkbox" name="<?php echo $key; ?>" <?php echo $settings[$key] ? 'checked' : ''; ?>>
                                <span class="sc-toggle-slider"></span>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="sc-settings-actions">
                    <button type="submit" class="sc-btn-save">Save All Changes</button>
                </div>
            </form>

            <form method="POST" action="../admin/system_settings.php"
                  onsubmit="return confirm('Revert all settings to defaults?');" style="display:inline;"> 
                <input type="hidden" name="action" value="revert_defaults">
                <button type="submit" class="sc-btn-revert">Revert Defaults</button>
            </form>
        </main>
        <?php include '../includes/footer.php'; ?>
    </div>
</div>
<script src="../js/main.js"></script>
<script src="../js/admin.js"></script>
</body>
</html>