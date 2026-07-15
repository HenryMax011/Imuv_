<?php
/**
 * Fundo fotográfico opcional por landing (seção secundária).
 * @var string $section_photo_id ID da seção (servicos, stats, …)
 */
$section_photo_id = $section_photo_id ?? '';
if ($section_photo_id === '' || !landing_section_has_bg($section_photo_id)) {
    return;
}
?>
<div
    class="section-photo-bg"
    aria-hidden="true"
    style="--section-photo-bg: url('<?= htmlspecialchars(landing_section_bg_url(), ENT_QUOTES, 'UTF-8') ?>')"
></div>
