<?php
$rhversion = "2025.1";
$white = "\e[97m";
$black = "\e[30m\e[1m";
$yellow = "\e[93m";
$orange = "\e[38;5;208m";
$blue   = "\e[34m";
$lblue  = "\e[36m";
$cln    = "\e[0m";
$green  = "\e[92m";
$fgreen = "\e[32m";
$red    = "\e[91m";
$magenta = "\e[35m";
$bluebg = "\e[44m";
$lbluebg = "\e[106m";
$greenbg = "\e[42m";
$lgreenbg = "\e[102m";
$yellowbg = "\e[43m";
$lyellowbg = "\e[103m";
$redbg = "\e[101m";
$grey = "\e[37m";
$cyan = "\e[36m";
$bold   = "\e[1m";
$security = "\e[38;5;196m";  // لون الأمان الجديد

function grim_banner(){
  echo "\e[91;1m
            \e[36m  \e[91m  \e[32m \e[91m
                                                               
                 ██████╗  ██████╗ ██╗███╗   ███╗                    ________
                 ██╔════╝ ██╔══██╗██║████╗ ████║                   /        \
                 ██║  ███╗██████╔╝██║██╔████╔██║                  /          \
                 ██║   ██║██╔══██╗██║██║╚██╔╝██║                  \ (.)  (.) /
                 ╚██████╔╝██║  ██║██║██║ ╚═╝ ██║                   \   /\   /
                  ╚═════╝ ╚═╝  ╚═╝╚═╝╚═╝     ╚═╝                ====|      |====
                                                                    |LLLLLU|
                 GRIM - INFORMATION GATHERING AND VULNERABILITY SCANNER    
                 \e[93mVERSION 2025.1 | LAST UPDATE: 2025-08-05\e[91m                   
                 
                 \e[36m[\e[92m✓\e[36m] HTTP/3 Support | \e[36m[\e[92m✓\e[36m] Security Headers Audit
                 \e[36m[\e[92m✓\e[36m] 25+ CMS Detection | \e[36m[\e[92m✓\e[36m] Enhanced Cloudflare Check
                 
                 \e[93mNOTE: RESPECT THE LICENSE AND CREDIT THE ORIGINAL AUTHOR
                 
                 \e[94mOriginal: https://github.com/nandydark/grim   
                 \e[95mModified for security research purposes
                                                                  
\e[32m
  \n";
}
?>