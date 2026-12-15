<?php

declare(strict_types=1);

$school = $school ?? [];
$settings = $settings ?? [];

$fbUrl = (string) ($settings['facebook_url'] ?? '#');
$igUrl = (string) ($settings['instagram_url'] ?? '#');
$ytUrl = (string) ($settings['youtube_url'] ?? '#');
$waUrl = (string) ($settings['whatsapp_url'] ?? ('https://wa.me/' . preg_replace('/\D+/', '', (string) ($school['whatsapp_number'] ?? '917806801025'))));
$appUrl = (string) ($school['parent_app_url'] ?? ($settings['playstore_url'] ?? 'https://play.google.com/store/apps/details?id=com.vijayantech.komarasamy_gounder_mhss&hl=en_IN'));
?>
  <!-- Floating Social Media Bar -->
  <aside class="social-float" aria-label="Social Media &amp; Parent App Links">
    <a href="<?= e($fbUrl) ?>"<?= $fbUrl !== '#' ? ' target="_blank" rel="noopener noreferrer"' : '' ?> class="social-float__link social-float__link--facebook" aria-label="Facebook" title="Facebook">
      <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22.675 0H1.325C.593 0 0 .593 0 1.325v21.351C0 23.407.593 24 1.325 24H12.82v-9.294H9.692v-3.622h3.128V8.413c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12V24h6.116c.73 0 1.323-.593 1.323-1.325V1.325C24 .593 23.407 0 22.675 0z"/></svg>
    </a>
    <a href="<?= e($igUrl) ?>"<?= $igUrl !== '#' ? ' target="_blank" rel="noopener noreferrer"' : '' ?> class="social-float__link social-float__link--instagram" aria-label="Instagram" title="Instagram">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
    </a>
    <a href="<?= e($ytUrl) ?>"<?= $ytUrl !== '#' ? ' target="_blank" rel="noopener noreferrer"' : '' ?> class="social-float__link social-float__link--youtube" aria-label="YouTube" title="YouTube">
      <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.3 31.3 0 0 0 0 12a31.3 31.3 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1A31.3 31.3 0 0 0 24 12a31.3 31.3 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>
    </a>
    <a href="<?= e($waUrl) ?>" target="_blank" rel="noopener noreferrer" class="social-float__link social-float__link--whatsapp" aria-label="WhatsApp" title="WhatsApp">
      <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.5 3.5A11.8 11.8 0 0 0 12 0C5.4 0 0 5.4 0 12c0 2.1.6 4.2 1.6 6L0 24l6.2-1.6A11.9 11.9 0 0 0 12 24c6.6 0 12-5.4 12-12 0-3.2-1.2-6.2-3.5-8.5zM12 21.8c-1.8 0-3.5-.5-5-1.4l-.4-.2-3.7 1 1-3.6-.2-.4A9.8 9.8 0 0 1 2.2 12c0-5.4 4.4-9.8 9.8-9.8 2.6 0 5.1 1 6.9 2.9a9.7 9.7 0 0 1 2.9 6.9c0 5.4-4.4 9.8-9.8 9.8zm5.4-7.3c-.3-.1-1.7-.9-2-.9-.3-.1-.5-.1-.7.1-.2.3-.8 1-.9 1.2-.2.2-.3.2-.6.1-.3-.1-1.3-.5-2.4-1.5-.9-.8-1.5-1.8-1.7-2.1-.2-.3 0-.5.1-.6.1-.1.3-.3.4-.5.2-.2.2-.3.3-.5.1-.2 0-.4 0-.5 0-.1-.7-1.6-.9-2.2-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1.1 1-1.1 2.5s1.1 2.9 1.3 3.1c.2.2 2.2 3.3 5.3 4.7.7.3 1.3.5 1.8.6.7.2 1.4.2 2 .1.6-.1 1.7-.7 2-1.4.2-.7.2-1.3.2-1.4-.1-.1-.3-.2-.6-.3z"/></svg>
    </a>
    <a href="<?= e($appUrl) ?>" target="_blank" rel="noopener noreferrer" class="social-float__link" aria-label="Parent Connect App on Google Play" title="Parent Connect App on Google Play">
      <svg viewBox="0 0 24 24" aria-hidden="true">
        <path fill="#4285F4" d="M3.6 1.3C3.2 1.7 3 2.3 3 3v18c0 .7.2 1.3.6 1.7l.1.1 10.1-10.1v-.2L3.7 1.2l-.1.1z"/>
        <path fill="#34A853" d="M17.2 15.9l-3.4-3.4v-.2l3.4-3.4.1.1 4 2.3c1.1.6 1.1 1.7 0 2.3l-4 2.3-.1 0z"/>
        <path fill="#FBBC04" d="M17.3 15.9L13.8 12.4 3.6 22.6c.4.4 1 .4 1.8 0l11.9-6.7z"/>
        <path fill="#EA4335" d="M17.3 8.1L5.4 1.4c-.8-.4-1.4-.4-1.8 0l10.2 10.2 3.5-3.5z"/>
      </svg>
    </a>
  </aside>
