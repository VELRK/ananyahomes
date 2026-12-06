<?php
$ga4_measurement_id = '';
if (function_exists('get_instance')) {
    $ga_ci = get_instance();
    if (is_object($ga_ci) && isset($ga_ci->config)) {
        $ga4_measurement_id = trim((string) $ga_ci->config->item('ga4_measurement_id'));
    }
}

if ($ga4_measurement_id !== '' && preg_match('/^G-[A-Z0-9]+$/', $ga4_measurement_id)) {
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
