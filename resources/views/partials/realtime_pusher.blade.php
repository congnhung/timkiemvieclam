@if (Auth::check() && config('broadcasting.default') === 'pusher' && !empty(config('broadcasting.connections.pusher.key')))
  <script>
    (function() {
      if (window.__twRealtimeInit) return;
      window.__twRealtimeInit = true;

      var pusherKey = @json(config('broadcasting.connections.pusher.key'));
      var pusherCluster = @json(config('broadcasting.connections.pusher.options.cluster', 'ap1'));
      var currentUserId = {{ (int) Auth::id() }};
      var csrfMeta = document.querySelector('meta[name="csrf-token"]');
      var csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

      function playRealtimePing() {
        try {
          var AudioCtx = window.AudioContext || window.webkitAudioContext;
          if (!AudioCtx) return;
          var ctx = new AudioCtx();
          var osc = ctx.createOscillator();
          var gain = ctx.createGain();
          osc.type = 'sine';
          osc.frequency.setValueAtTime(880, ctx.currentTime);
          gain.gain.setValueAtTime(0.045, ctx.currentTime);
          gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.16);
          osc.connect(gain);
          gain.connect(ctx.destination);
          osc.start();
          osc.stop(ctx.currentTime + 0.16);
        } catch (e) {}
      }

      function bumpBadge(selector, badgeClass, extraStyle) {
        document.querySelectorAll(selector).forEach(function(el) {
          var badge = el.querySelector('.badge, .alert-count, .tw-emp-pill-hot');
          if (badge) {
            var cur = parseInt((badge.textContent || '0').replace(/\D/g, ''), 10) || 0;
            var next = cur + 1;
            badge.textContent = next > 99 ? '99+' : String(next);
          } else {
            var span = document.createElement('span');
            span.className = badgeClass;
            if (extraStyle) span.setAttribute('style', extraStyle);
            span.textContent = '1';
            el.appendChild(span);
          }
        });
      }

      function showRealtimeToast(title, message, url, type) {
        if (typeof window.toastr !== 'undefined') {
          var fn = (typeof toastr[type] === 'function') ? type : 'info';
          toastr[fn](message, title, {
            closeButton: true,
            progressBar: true,
            timeOut: 6500,
            onclick: url ? function() { window.location.href = url; } : null
          });
          return;
        }
        // Lightweight fallback toast (e.g. Admin Portal without toastr)
        var box = document.createElement('div');
        box.style.cssText = 'position:fixed;top:20px;right:20px;z-index:99999;max-width:340px;background:#0f172a;color:#fff;padding:12px 16px;border-radius:10px;box-shadow:0 10px 28px rgba(0,0,0,0.22);border-left:4px solid #10b981;cursor:pointer;font-size:13px;line-height:1.45;';
        box.innerHTML = '<div style="font-weight:700;margin-bottom:3px;"></div><div style="color:#cbd5e1;font-size:12.5px;"></div>';
        box.children[0].textContent = title || 'Thông báo mới';
        box.children[1].textContent = message || '';
        if (url) {
          box.onclick = function() { window.location.href = url; };
        }
        document.body.appendChild(box);
        setTimeout(function() { box.remove(); }, 6500);
      }

      function startPusherConnection() {
        if (typeof window.Pusher === 'undefined') return;
        try {
          var pusher = new Pusher(pusherKey, {
            cluster: pusherCluster,
            forceTLS: true,
            authEndpoint: '/broadcasting/auth',
            auth: { headers: { 'X-CSRF-TOKEN': csrfToken } }
          });
          window.__appPusher = pusher;

          var userChannel = pusher.subscribe('private-user.' + currentUserId);
          window.__appUserChannel = userChannel;

          // 1. Thông báo hệ thống / tuyển dụng Realtime
          userChannel.bind('notification.new', function(data) {
            playRealtimePing();
            bumpBadge(
              'a.tw-nav-bell',
              'position-absolute badge rounded-pill bg-danger',
              'top:-3px;right:-4px;font-size:9.5px;padding:2px 5px;line-height:1.1;border:1.5px solid #00b14f;'
            );
            bumpBadge(
              'header.tw-emp-topbar a[href*="notification"]',
              'position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger',
              'font-size:9.5px !important;padding:2px 5px;'
            );
            bumpBadge(
              '.tw-emp-sidebar a[href*="notification"]',
              'tw-emp-pill-hot',
              ''
            );
            bumpBadge(
              'button[title="Thông báo hệ thống"]',
              'alert-count position-absolute',
              ''
            );
            showRealtimeToast(data.title || 'Thông báo mới', data.message || '', data.url || '', data.type || 'info');
          });

          // 2. Tin nhắn mới Realtime (khi đang ở trang khác ngoài khung chat đó)
          userChannel.bind('message.sent', function(data) {
            if (!data || Number(data.sender_id) === currentUserId) return;
            if (window.__activeChatConvId && Number(window.__activeChatConvId) === Number(data.conversation_id)) {
              return;
            }
            playRealtimePing();
            bumpBadge('.tw-emp-sidebar a[href*="messages"]', 'tw-emp-pill-hot', '');
            var preview = (data.message || '').length > 80 ? (data.message.slice(0, 80) + '...') : (data.message || '');
            showRealtimeToast(
              'Tin nhắn từ ' + (data.sender_name || 'Người dùng'),
              preview,
              '/account/messages?conversation_id=' + encodeURIComponent(data.conversation_id || ''),
              'info'
            );
          });

          window.dispatchEvent(new CustomEvent('app:pusher-ready', {
            detail: { pusher: pusher, userChannel: userChannel }
          }));
        } catch (e) {
          console.warn('Pusher realtime init skipped:', e);
        }
      }

      // Tải Pusher bất đồng bộ SAU khi trang tải xong để trình duyệt không xoay chờ
      function loadPusherAsync() {
        if (typeof window.Pusher !== 'undefined') {
          startPusherConnection();
          return;
        }
        var s = document.createElement('script');
        s.src = 'https://js.pusher.com/8.2.0/pusher.min.js';
        s.async = true;
        s.onload = startPusherConnection;
        document.body.appendChild(s);
      }

      if (document.readyState === 'complete') {
        setTimeout(loadPusherAsync, 80);
      } else {
        window.addEventListener('load', function() { setTimeout(loadPusherAsync, 80); });
      }
    })();
  </script>
@endif
