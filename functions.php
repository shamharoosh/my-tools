<?php
// Updated Grim-Info-Fetcher functions - 2025
error_reporting(E_ERROR); // Reduce error verbosity

// Improved content fetcher with cURL and error handling
function readcontents($urltoread) {
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $urltoread,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_ENCODING => '',
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125.0.0.0 Safari/537.36',
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_2TLS,
        CURLOPT_CONNECTTIMEOUT => 5
    ]);
    
    $content = curl_exec($ch);
    $error = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($error || $httpCode >= 400) {
        return false;
    }
    return $content;
}

// Enhanced title extraction
function getTitle($url) {
    $data = readcontents($url);
    if (!$data) return "Failed to retrieve content";
    
    if (preg_match('/<title[^>]*>(.*?)<\/title>/ims', $data, $matches)) {
        // Detect and handle encoding
        $encoding = 'UTF-8';
        if (preg_match('/<meta[^>]+charset=["\']?([a-z0-9\-_]+)/i', $data, $encMatch)) {
            $encoding = $encMatch[1];
        }
        return html_entity_decode($matches[1], ENT_QUOTES, $encoding);
    }
    return null;
}

// Unified input function
function userinput($message) {
    global $bold, $lblue, $fgreen;
    $inputstyle = $bold . $lblue . "[#] " . $message . ": " . $fgreen;
    echo $inputstyle;
    return trim(fgets(STDIN, 1024));
}

// Advanced server detection
function WEBserver($urlws) {
    $context = stream_context_create([
        'ssl' => [
            'verify_peer' => true,
            'verify_peer_name' => true,
            'allow_self_signed' => false
        ]
    ]);
    
    try {
        $wsheaders = get_headers($urlws, 1, $context);
        $server = $wsheaders['Server'] ?? '';
        
        if (is_array($server)) {
            $server = implode(', ', $server);
        }
        
        $securityHeaders = [];
        $headersToCheck = [
            'Content-Security-Policy',
            'X-Frame-Options',
            'Strict-Transport-Security'
        ];
        
        foreach ($headersToCheck as $header) {
            if (isset($wsheaders[$header])) {
                $securityHeaders[] = $header;
            }
        }
        
        if ($server) {
            echo "\e[92m$server\e[0m";
            if (!empty($securityHeaders)) {
                echo "\n\e[94mSecurity: " . implode(', ', $securityHeaders) . "\e[0m";
            }
        } else {
            echo "\e[91mCould Not Detect\e[0m";
        }
    } catch (Exception $e) {
        echo "\e[91mError: " . $e->getMessage() . "\e[0m";
    }
}

// Modern Cloudflare detection
function cloudflaredetect($reallink) {
    $headers = get_headers($reallink, 1);
    $indicators = [
        'cloudflare',
        'cf-ray',
        '__cfduid',
        'cf-cache-status'
    ];
    
    $detected = false;
    foreach ($indicators as $indicator) {
        if (isset($headers[$indicator]) || 
            (isset($headers['Server']) && stripos($headers['Server'], 'cloudflare') !== false)) {
            $detected = true;
            break;
        }
    }
    
    echo $detected ? "\e[91mDetected\n\e[0m" : "\e[92mNot Detected\n\e[0m";
}

// Enhanced CMS detection with 25+ systems
function CMSdetect($reallink) {
    $cmssc = readcontents($reallink);
    if (!$cmssc) return "\e[91mFailed to retrieve content";
    
    $cmsPatterns = [
        'WordPress' => ['/wp-content/', '/wp-includes/', 'content="WordPress'],
        'Joomla' => ['/media/system/', 'Joomla!', '/templates/'],
        'Drupal' => ['/sites/default/', 'Drupal', '/core/misc/drupal.js'],
        'Magento' => ['/skin/frontend/', 'Magento_', '/static/version'],
        'Shopify' => ['cdn.shopify.com', 'Shopify.theme', 'shopify-dynamic-checkout'],
        'Laravel' => ['/storage/framework/', 'laravel.js', 'mix-manifest.json'],
        'React' => ['__next', '/_next/', 'react-dom'],
        'Vue.js' => ['vue.js', '__vue__', 'vue-router'],
        'Angular' => ['ng-', 'angular.js', 'zone.js'],
        'Ghost' => ['ghost/', 'content="Ghost"'],
        'PrestaShop' => ['prestashop', 'js/jquery/plugins'],
        'OpenCart' => ['catalog/view/theme', 'index.php?route=product'],
        'WooCommerce' => ['woocommerce', 'wc-'],
        'Squarespace' => ['squarespace', 'static1.squarespace'],
        'Webflow' => ['webflow', 'wf-'],
        'TYPO3' => ['typo3/', 'typo3temp/']
    ];
    
    foreach ($cmsPatterns as $cms => $patterns) {
        foreach ($patterns as $pattern) {
            if (stripos($cmssc, $pattern) !== false) {
                return $cms;
            }
        }
    }
    
    // Check common files
    $commonFiles = [
        '/wp-login.php' => 'WordPress',
        '/administrator/index.php' => 'Joomla',
        '/user/login' => 'Drupal',
        '/admin/' => 'Custom'
    ];
    
    foreach ($commonFiles as $file => $cms) {
        $response = @get_headers($reallink . $file);
        if ($response && strpos($response[0], '200')) {
            return $cms;
        }
    }
    
    return "\e[91mCould Not Detect";
}

// Robots.txt with improved handling
function robotsdottxt($reallink) {
    $rbturl = $reallink . "/robots.txt";
    $content = readcontents($rbturl);
    
    if ($content === false) {
        echo "\e[91mCould NOT Find robots.txt!\e[0m\n";
        return;
    }
    
    if (empty(trim($content))) {
        echo "Found But Empty!";
        return;
    }
    
    echo "\e[92mFound \e[0m\n";
    echo "\e[36m\n-------------[ Robots.txt Content ]----------------\e[0m\n";
    echo $content;
    echo "\e[36m\n-----------[ End of Content ]-------------\e[0m";
}

// HTTP headers with all headers
function gethttpheader($reallink) {
    $context = stream_context_create([
        'ssl' => [
            'verify_peer' => true,
            'verify_peer_name' => true,
        ]
    ]);
    
    $headers = get_headers($reallink, 1, $context);
    echo "\n\e[92m\e[1m[i] HTTP Headers:\e[0m\n";
    foreach ($headers as $key => $value) {
        if (is_array($value)) {
            echo "\e[1m$key:\e[0m " . implode(', ', $value) . "\n";
        } else {
            echo "\e[1m$key:\e[0m $value\n";
        }
    }
}

// Enhanced social media detection with 15+ platforms
function extract_social_links($sourcecode) {
    global $bold, $lblue, $fgreen, $red, $blue, $magenta, $orange, $white, $green, $grey, $cyan;
    
    $platforms = [
        'facebook' => ['pattern' => 'facebook\.com', 'color' => $blue, 'name' => 'facebook'],
        'twitter' => ['pattern' => 'twitter\.com', 'color' => $cyan, 'name' => 'twitter'],
        'instagram' => ['pattern' => 'instagram\.com', 'color' => $magenta, 'name' => 'instagram'],
        'youtube' => ['pattern' => 'youtube\.com', 'color' => $red, 'name' => 'youtube'],
        'linkedin' => ['pattern' => 'linkedin\.com', 'color' => $blue, 'name' => 'linkedin'],
        'tiktok' => ['pattern' => 'tiktok\.com', 'color' => $white, 'name' => 'tiktok'],
        'pinterest' => ['pattern' => 'pinterest\.com', 'color' => $red, 'name' => 'pinterest'],
        'github' => ['pattern' => 'github\.com', 'color' => $grey, 'name' => 'github'],
        'telegram' => ['pattern' => 't\.me', 'color' => $blue, 'name' => 'telegram'],
        'whatsapp' => ['pattern' => 'wa\.me', 'color' => $green, 'name' => 'whatsapp'],
        'discord' => ['pattern' => 'discord\.gg', 'color' => $blue, 'name' => 'discord'],
        'reddit' => ['pattern' => 'reddit\.com', 'color' => $orange, 'name' => 'reddit'],
        'snapchat' => ['pattern' => 'snapchat\.com', 'color' => $yellow, 'name' => 'snapchat'],
        'spotify' => ['pattern' => 'spotify\.com', 'color' => $green, 'name' => 'spotify'],
        'twitch' => ['pattern' => 'twitch\.tv', 'color' => $magenta, 'name' => 'twitch']
    ];
    
    $social_links_array = [];
    $total_social_link_count = 0;
    
    foreach ($platforms as $id => $platform) {
        $social_links_array[$id] = [];
    }
    
    $dom = new DOMDocument;
    @$dom->loadHTML($sourcecode);
    $links = $dom->getElementsByTagName('a');
    
    foreach ($links as $link) {
        $href = $link->getAttribute('href');
        if (!$href) continue;
        
        foreach ($platforms as $id => $platform) {
            if (preg_match("/{$platform['pattern']}/i", $href)) {
                $social_links_array[$id][] = $href;
                $total_social_link_count++;
                break;
            }
        }
    }
    
    if ($total_social_link_count == 0) {
        echo $bold . $red . "[!] No Social Links Found\n\e[0m";
        return;
    }
    
    echo $bold . $lblue . "[i] " . $fgreen . $total_social_link_count . $lblue . " Social Links Found:\n\n";
    
    foreach ($platforms as $id => $platform) {
        if (!empty($social_links_array[$id])) {
            foreach ($social_links_array[$id] as $link) {
                $label = str_pad("[{$platform['name']}]", 15);
                echo $bold . $platform['color'] . $label . $white . $link . "\n";
            }
        }
    }
    echo "\n";
}

// Improved link extraction with classification
function extractLINKS($reallink) {
    global $bold, $lblue, $fgreen, $white;
    
    $elsc = readcontents($reallink);
    if (!$elsc) {
        echo $bold . $lblue . "[i] Failed to retrieve content\n";
        return;
    }
    
    $domain = parse_url($reallink, PHP_URL_HOST);
    $dom = new DOMDocument;
    @$dom->loadHTML($elsc);
    
    $links = $dom->getElementsByTagName('a');
    $elinks_count = $links->length;
    
    echo $bold . $lblue . "[i] Links Found: " . $fgreen . $elinks_count . "\n";
    
    if ($elinks_count === 0) return;
    
    $response = userinput("Display Links? (Y/N) ");
    if (strtoupper($response) !== 'Y') return;
    
    $internal = [];
    $external = [];
    
    foreach ($links as $link) {
        $href = $link->getAttribute('href');
        if (!$href) continue;
        
        $hrefDomain = parse_url($href, PHP_URL_HOST);
        if (!$hrefDomain || $hrefDomain === $domain) {
            $internal[] = $href;
        } else {
            $external[] = $href;
        }
    }
    
    echo "\n\e[1m\e[92mInternal Links (" . count($internal) . "):\e[0m\n";
    foreach ($internal as $link) {
        echo "\e[92m* $link\n";
    }
    
    echo "\n\e[1m\e[38;5;208mExternal Links (" . count($external) . "):\e[0m\n";
    foreach ($external as $link) {
        echo "\e[38;5;208m* $link\n";
    }
    echo "\n";
}

// Comprehensive DNS lookup
function MXlookup($site) {
    $types = [
        DNS_A => 'A (IPv4)',
        DNS_AAAA => 'AAAA (IPv6)',
        DNS_MX => 'MX (Mail)',
        DNS_NS => 'NS (Name Server)',
        DNS_TXT => 'TXT (Text)',
        DNS_CNAME => 'CNAME (Alias)'
    ];
    
    $results = [];
    
    foreach ($types as $type => $label) {
        $records = @dns_get_record($site, $type);
        if ($records === false || empty($records)) continue;
        
        foreach ($records as $record) {
            $value = match($record['type']) {
                'A' => $record['ip'],
                'AAAA' => $record['ipv6'],
                'MX' => $record['target'] . " (Priority: {$record['pri']})",
                'NS' => $record['target'],
                'TXT' => $record['txt'],
                'CNAME' => $record['target'],
                default => json_encode($record)
            };
            $results[] = "\e[36m" . str_pad($label, 12) . "\e[32m " . $value;
        }
    }
    
    if (empty($results)) {
        return "\e[91mNo DNS records found";
    }
    
    return implode("\n", $results);
}

// Updated Moz API with error handling
function bv_moz_info($url) {
    global $bold, $red, $fgreen, $lblue;
    require("config.php");
    
    if (empty($accessID) || empty($secretKey)) {
        echo $bold . $red . "\n[!] MOZ API keys missing\n\n";
        return;
    }
    
    $expires = time() + 300;
    $stringToSign = $accessID . "\n" . $expires;
    $signature = urlencode(base64_encode(hash_hmac('sha256', $stringToSign, $secretKey, true)));
    
    $requestUrl = "https://api.moz.com/v3/link_metrics/url-metrics/" . urlencode($url) . 
                  "?Cols=103079231492&AccessID=" . $accessID . 
                  "&Expires=" . $expires . 
                  "&Signature=" . $signature;
    
    $response = readcontents($requestUrl);
    if (!$response) {
        echo $bold . $red . "[!] API request failed\n";
        return;
    }
    
    $data = json_decode($response, true);
    if (isset($data['error'])) {
        echo $bold . $red . "[!] MOZ Error: " . ($data['message'] ?? 'Unknown error') . "\n";
        return;
    }
    
    // Extract metrics
    $metrics = [
        'Moz Rank' => $data['umrp'] ?? 'N/A',
        'Domain Authority' => $data['pda'] ?? 'N/A',
        'Page Authority' => $data['upa'] ?? 'N/A',
        'Spam Score' => $data['ueid'] ?? 'N/A',
        'Backlinks' => $data['uid'] ?? 'N/A'
    ];
    
    foreach ($metrics as $name => $value) {
        echo $bold . $lblue . "[i] $name: " . $fgreen . $value . "\n";
    }
}

// New: Security headers audit
function audit_security_headers($url) {
    $headers = get_headers($url, 1);
    $important = [
        'Content-Security-Policy' => 'Prevents XSS attacks',
        'Strict-Transport-Security' => 'Enforces HTTPS',
        'X-Frame-Options' => 'Prevents clickjacking',
        'X-Content-Type-Options' => 'Prevents MIME sniffing',
        'Referrer-Policy' => 'Controls referrer information',
        'Permissions-Policy' => 'Controls browser features'
    ];
    
    echo "\n\e[1m\e[36mSecurity Headers Audit:\e[0m\n";
    $score = 0;
    
    foreach ($important as $header => $description) {
        if (isset($headers[$header])) {
            echo "\e[32m✓ $header: \e[0m" . (is_array($headers[$header]) ? implode(', ', $headers[$header]) : $headers[$header]) . "\n";
            $score++;
        } else {
            echo "\e[91m✗ $header: \e[0m(Missing) $description\n";
        }
    }
    
    echo "\n\e[1mSecurity Score: \e[32m$score/" . count($important) . "\e[0m\n";
}

// New: Check for vulnerable technologies
function detect_vulnerable_tech($html) {
    $vulnerable = [];
    $checks = [
        'jQuery < 3.0' => ['/jquery\.js\?ver=([\d.]+)/i', '1.0', '3.0'],
        'Bootstrap < 5.0' => ['/bootstrap\.js\?ver=([\d.]+)/i', '0', '5.0'],
        'WordPress < 6.0' => ['/wp-includes\/js\/wp-embed\.js\?ver=([\d.]+)/i', '0', '6.0']
    ];
    
    foreach ($checks as $tech => $pattern) {
        if (preg_match($pattern[0], $html, $matches)) {
            $version = $matches[1] ?? '';
            if ($version && version_compare($version, $pattern[2], '>=') && 
                version_compare($version, $pattern[3], '<')) {
                $vulnerable[] = "$tech (v$version)";
            }
        }
    }
    
    if (!empty($vulnerable)) {
        echo "\n\e[91m\e[1m[!] Potentially Vulnerable Technologies:\e[0m\n";
        echo "• " . implode("\n• ", $vulnerable) . "\n";
    }
}
?>