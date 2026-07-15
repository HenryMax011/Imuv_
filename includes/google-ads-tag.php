<!-- Google tag (gtag.js) — Google Ads -->
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= htmlspecialchars(GOOGLE_ADS_ID, ENT_QUOTES, 'UTF-8') ?>"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', '<?= htmlspecialchars(GOOGLE_ADS_ID, ENT_QUOTES, 'UTF-8') ?>');
</script>
