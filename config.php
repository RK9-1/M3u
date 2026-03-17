<?php
// Configuration file for Stalker Portal credentials
$stalkerCredentials = [
    'host' => 'http://new.dittotvv.cc',
    'mac' => '00:1A:79:00:29:6F'
];

// ==========================================
// 👽 NAYA LOGIC: The "Heist" Header Generator
// Ye function MAC lega aur DittoTV ke strict Device IDs aur Signature generate karega
// Isko hum playlist.php aur play.php mein bhi use kar sakte hain!
// ==========================================
function get_stalker_headers($mac, $host) {
    $mac_upper = strtoupper($mac);
    
    // SN & SN Cut (Python Scanner Logic)
    $sn = strtoupper(md5($mac_upper));
    $sn_cut = substr($sn, 0, 13);
    
    // Device IDs (Python Scanner Logic)
    $dev_enc = strtoupper(hash('sha256', $mac_upper)); 
    
    // Signature (Python Scanner Logic)
    $sg = $sn_cut . $mac_upper;
    $sing_enc = strtoupper(hash('sha256', $sg)); 
    
    $cookie_mac = urlencode($mac_upper);

    return [
        "Cookie: mac={$cookie_mac}; stb_lang=en; timezone=GMT",
        // MAG254 user-agent set kiya hai kyunki DittoTV isko easily accept karta hai
        "User-Agent: Mozilla/5.0 (QtEmbedded; U; Linux; C) AppleWebKit/533.3 (KHTML, like Gecko) MAG254 stbapp ver: 2 rev: 250 Safari/533.3",
        "Accept: */*",
        "Referer: {$host}/stalker_portal/c/",
        "Connection: Keep-Alive",
        "Accept-Encoding: gzip",
        // 🔥 Ye hain "Jannah" ki asli chaabiyan (Keys)
        "X-User-Agent: Model: MAG254; Link:",
        "X-Device-Id: {$dev_enc}",
        "X-Device-Id2: {$dev_enc}",
        "X-Signature: {$sing_enc}",
        "X-Serial-Number: {$sn_cut}"
    ];
}

// Tera Purana Working Handshake Function (Upgraded)
function handshake($host, $mac) {
    // Note: Double http:// ka error theek kar diya hai
    $url = "{$host}/stalker_portal/server/load.php?type=stb&action=handshake&token=&JsHttpRequest=1-xml";
    
    // Purane static headers ki jagah ab Naye Dynamic Hash headers call honge
    $headers = get_stalker_headers($mac, $host);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_ENCODING, 'gzip');
    curl_setopt($ch, CURLOPT_HEADER, true);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $headersReceived = substr($response, 0, $headerSize);
    $body = substr($response, $headerSize);
    $error = curl_error($ch);
    curl_close($ch);

    if ($response === false || $httpCode >= 400) {
        die("Error: Handshake failed. HTTP $httpCode\nHeaders: $headersReceived\nBody: $body\nError: $error");
    }

    $data = json_decode($body, true);
    $token = $data['js']['token'] ?? '';
    if (empty($token)) {
        die("Error: Failed to generate token. Response: $body");
    }

    return $token;
}

// Tera Purana Token Generator (Bina kisi ched-chad ke)
function generate_token($forceRegenerate = false) {
    global $stalkerCredentials;
    static $cachedToken = null;

    if (!$forceRegenerate && $cachedToken) {
        return $cachedToken;
    }

    $token = handshake($stalkerCredentials['host'], $stalkerCredentials['mac']);
    $cachedToken = $token;
    return $token;
}
?>
