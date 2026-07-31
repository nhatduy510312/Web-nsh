<?php
/** GA4 cho hành vi sản phẩm. Không gửi họ tên, ngày sinh hoặc nội dung kết quả. */
function nsh_analytics() { ?>
<!-- Google Analytics 4 + event helper (G-ME8DVYGLPZ) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-ME8DVYGLPZ"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', 'G-ME8DVYGLPZ');
window.nshTrack = function(name, params) {
  if (typeof window.gtag === 'function') window.gtag('event', name, params || {});
};
document.addEventListener('submit', function(event) {
  var form = event.target;
  var eventName = form && form.getAttribute && form.getAttribute('data-nsh-event');
  if (eventName) window.nshTrack(eventName, {page_path: window.location.pathname});
});
document.addEventListener('click', function(event) {
  var link = event.target.closest && event.target.closest('a[href*="zalo.me"]');
  if (!link) return;
  if (link.closest && link.closest('.nsh-sh')) {
    window.nshTrack('share_channel_clicked', {channel: 'zalo', report_type: 'numerology'});
    return;
  }
  window.nshTrack('zalo_consult_click', {
    link_text: (link.textContent || '').trim().slice(0, 80),
    cta_placement: link.getAttribute('data-zalo-placement') || 'text-link',
    page_path: window.location.pathname
  });
});
document.addEventListener('click', function(event) {
  var link = event.target.closest && event.target.closest('.nsh-sh a');
  if (link && link.id === 'nshShFb') window.nshTrack('share_channel_clicked', {channel: 'facebook', report_type: 'numerology'});
});
document.addEventListener('click', function(event) {
  var link = event.target.closest && event.target.closest('a[data-youtube-placement]');
  if (!link) return;
  window.nshTrack('youtube_channel_click', {
    cta_placement: link.getAttribute('data-youtube-placement'),
    page_path: window.location.pathname
  });
});
</script>
<?php }
