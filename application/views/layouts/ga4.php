<?php
/*
 * Google Tag Manager + Google Analytics 4 for public pages.
 *
 * $ga4_part selects what to render:
 *   'head'     - GTM <head> snippet (or the direct GA4 gtag.js snippet when no GTM container is set)
 *   'noscript' - GTM <noscript> iframe, placed right after <body>
 *
 * When a GTM container is configured, GA4 is loaded by the container's Google tag,
 * so the direct gtag('config', ...) call is skipped to avoid a second page_view.
 * The gtag() helper is still defined so assets/js/lead-tracking.js can send
 * call_click, whatsapp_click, email_click, directions_click, form_submit and
 * generate_lead; GTM forwards those gtag commands to GA4.
 */
$ga4_part = isset($ga4_part) ? $ga4_part : 'head';

$ga4_measurement_id = '';
$gtm_container_id = '';
if (function_exists('get_instance')) {
    $ga_ci = get_instance();
    if (is_object($ga_ci) && isset($ga_ci->config)) {
        $ga4_measurement_id = trim((string) $ga_ci->config->item('ga4_measurement_id'));
        $gtm_container_id = trim((string) $ga_ci->config->item('gtm_container_id'));
    }
}

$ga4_ok = ($ga4_measurement_id !== '' && preg_match('/^G-[A-Z0-9]+$/', $ga4_measurement_id));
$gtm_ok = ($gtm_container_id !== '' && preg_match('/^GTM-[A-Z0-9]+$/', $gtm_container_id));

if ($ga4_part === 'noscript') {
    if ($gtm_ok) {
        $gtm_id = htmlspecialchars($gtm_container_id, ENT_QUOTES, 'UTF-8');
        ?>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?php echo $gtm_id; ?>"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
        <?php
    }
} elseif ($gtm_ok) {
    $gtm_id = htmlspecialchars($gtm_container_id, ENT_QUOTES, 'UTF-8');
    ?>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','<?php echo $gtm_id; ?>');</script>
<!-- End Google Tag Manager -->
<script>
    window.dataLayer = window.dataLayer || [];
    window.gtag = window.gtag || function(){dataLayer.push(arguments);};
</script>
    <?php
} elseif ($ga4_ok) {
    $ga4_id = htmlspecialchars($ga4_measurement_id, ENT_QUOTES, 'UTF-8');
    ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo $ga4_id; ?>"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', '<?php echo $ga4_id; ?>');
</script>
    <?php
}
