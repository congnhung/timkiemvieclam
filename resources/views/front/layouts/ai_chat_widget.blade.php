{{-- ===== FLOATING AI QUICK SUPPORT WIDGET (BESIDE CSKH BUTTON) ===== --}}
<style>
  #aiChatWrapper {
    position: fixed !important;
    bottom: 24px !important;
    right: 90px !important;
    z-index: 99998 !important;
    font-family: 'Lexend', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
  }
  .ai-launcher {
    position: relative !important;
    width: 54px !important;
    height: 54px !important;
    border-radius: 50% !important;
    padding: 0 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%) !important;
    color: #ffffff !important;
    border: none !important;
    cursor: pointer !important;
    box-shadow: 0 6px 20px rgba(37, 99, 235, 0.42) !important;
    transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s ease, filter 0.2s ease !important;
  }
  .ai-launcher:hover {
    filter: brightness(1.06);
    transform: scale(1.1) translateY(-2px) !important;
    box-shadow: 0 10px 25px rgba(37, 99, 235, 0.55) !important;
  }
  .ai-launcher svg {
    width: 27px;
    height: 27px;
    display: block;
    transition: transform 0.2s ease;
  }
  .ai-launcher:hover svg {
    transform: rotate(-6deg);
  }
  .ai-launcher-tooltip {
    position: absolute;
    bottom: 64px;
    right: 0;
    background: #0f172a;
    color: #ffffff;
    font-size: 12.5px;
    font-weight: 500;
    padding: 6px 12px;
    border-radius: 8px;
    white-space: nowrap;
    opacity: 0;
    pointer-events: none;
    transform: translateY(6px);
    transition: all 0.2s ease;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.16);
  }
  .ai-launcher-tooltip::after {
    content: '';
    position: absolute;
    bottom: -5px;
    right: 20px;
    border-left: 5px solid transparent;
    border-right: 5px solid transparent;
    border-top: 5px solid #0f172a;
  }
  .ai-launcher:hover .ai-launcher-tooltip {
    opacity: 1;
    transform: translateY(0);
  }
  #aiChatWindow.ai-window {
    position: fixed !important;
    bottom: 90px !important;
    right: 24px !important;
    width: 360px !important;
    max-width: calc(100vw - 32px) !important;
    height: 465px !important;
    max-height: calc(100vh - 115px) !important;
    background: #ffffff !important;
    border-radius: 16px !important;
    border: 1px solid #e2e8f0 !important;
    box-shadow: 0 16px 40px rgba(15, 23, 42, 0.18) !important;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    z-index: 100001 !important;
    animation: ai-in 0.2s ease;
  }
  #aiChatWindow.d-none {
    display: none !important;
  }
  @keyframes ai-in {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  #aiChatWindow .ai-header {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
    padding: 12px 16px;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  #aiChatWindow .ai-header-title {
    font-size: 14.5px;
    font-weight: 700;
    color: #ffffff;
  }
  #aiChatWindow .ai-header-sub {
    font-size: 11.5px;
    color: #bfdbfe;
    margin-top: 1px;
  }
  #aiChatWindow .ai-header-actions {
    display: flex;
    gap: 6px;
  }
  #aiChatWindow .ai-header-actions button {
    background: rgba(255, 255, 255, 0.14);
    border: none;
    color: #e2e8f0;
    font-size: 12px;
    font-weight: 600;
    padding: 4px 9px;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.15s, color 0.15s;
  }
  #aiChatWindow .ai-header-actions button:hover {
    background: rgba(255, 255, 255, 0.26);
    color: #ffffff;
  }
  #aiChatWindow .ai-body {
    flex: 1;
    padding: 14px;
    overflow-y: auto;
    background: #f8fafc;
    display: flex;
    flex-direction: column;
    gap: 8px;
  }
  #aiChatWindow .ai-body::-webkit-scrollbar { width: 4px; }
  #aiChatWindow .ai-body::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
  #aiChatWindow .ai-msg { display: flex; max-width: 88%; }
  #aiChatWindow .ai-msg-bot { align-self: flex-start; }
  #aiChatWindow .ai-msg-user { align-self: flex-end; flex-direction: row-reverse; }
  #aiChatWindow .ai-bubble {
    padding: 9px 12px;
    border-radius: 12px;
    font-size: 13px;
    line-height: 1.5;
    word-break: break-word;
  }
  #aiChatWindow .ai-msg-bot .ai-bubble {
    background: #ffffff;
    color: #1e293b;
    border: 1px solid #e2e8f0;
    border-top-left-radius: 4px;
  }
  #aiChatWindow .ai-msg-user .ai-bubble {
    background: #2563eb;
    color: #ffffff;
    border-top-right-radius: 4px;
  }
  #aiChatWindow .ai-bubble a { color: #059669; font-weight: 600; text-decoration: underline; }
  #aiChatWindow .ai-msg-user .ai-bubble a { color: #dbeafe; }
  #aiChatWindow .ai-bubble ul { margin: 4px 0; padding-left: 16px; }
  #aiChatWindow .ai-bubble li { margin-bottom: 3px; }
  #aiChatWindow .ai-chips { display: flex; flex-direction: column; gap: 6px; margin: 4px 0; }
  #aiChatWindow .ai-chip {
    background: #ffffff;
    border: 1px solid #cbd5e1;
    color: #334155;
    font-size: 12.5px;
    padding: 7px 12px;
    border-radius: 10px;
    text-align: left;
    cursor: pointer;
    transition: border-color 0.15s, color 0.15s, background 0.15s;
  }
  #aiChatWindow .ai-chip:hover {
    border-color: #2563eb;
    color: #1d4ed8;
    background: #eff6ff;
  }
  #aiChatWindow .ai-typing { display: flex; align-items: center; gap: 4px; }
  #aiChatWindow .ai-typing span {
    width: 6px; height: 6px; background: #94a3b8; border-radius: 50%;
    animation: ai-bounce 1.2s infinite ease-in-out;
  }
  #aiChatWindow .ai-typing span:nth-child(2) { animation-delay: 0.15s; }
  #aiChatWindow .ai-typing span:nth-child(3) { animation-delay: 0.30s; }
  @keyframes ai-bounce {
    0%,80%,100% { transform: scale(0.7); opacity: 0.5; }
    40% { transform: scale(1); opacity: 1; }
  }
  #aiChatWindow .ai-footer {
    padding: 10px 12px;
    background: #ffffff;
    border-top: 1px solid #e2e8f0;
  }
  #aiChatWindow .ai-form { display: flex; gap: 8px; margin: 0; }
  #aiChatWindow .ai-input {
    flex: 1;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    padding: 8px 12px;
    font-size: 13px;
    outline: none;
    background: #f8fafc;
    color: #0f172a;
    transition: border-color 0.15s, background 0.15s;
  }
  #aiChatWindow .ai-input:focus {
    border-color: #2563eb;
    background: #ffffff;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
  }
  #aiChatWindow .ai-send {
    background: #2563eb;
    color: #ffffff;
    border: none;
    border-radius: 10px;
    padding: 8px 14px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.15s;
  }
  #aiChatWindow .ai-send:hover { background: #1d4ed8; }
</style>

<div id="aiChatWrapper">
  <button type="button" id="aiChatLauncher" class="ai-launcher" title="Trợ lý AI hỗ trợ nhanh" aria-label="Trợ lý AI hỗ trợ nhanh">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <rect x="3" y="8" width="18" height="12" rx="3" fill="none" stroke="white" stroke-width="2"/>
      <circle cx="9" cy="13.5" r="1.5" fill="white"/>
      <circle cx="15" cy="13.5" r="1.5" fill="white"/>
      <path d="M9.5 17h5" stroke="white" stroke-width="1.8" stroke-linecap="round"/>
      <line x1="12" y1="2" x2="12" y2="8" stroke="white" stroke-width="2"/>
      <circle cx="12" cy="2" r="1.5" fill="white"/>
      <line x1="1" y1="13" x2="3" y2="13" stroke="white" stroke-width="2" stroke-linecap="round"/>
      <line x1="21" y1="13" x2="23" y2="13" stroke="white" stroke-width="2" stroke-linecap="round"/>
    </svg>
    <span class="ai-launcher-tooltip">Trợ lý AI hỗ trợ nhanh</span>
  </button>

  <div id="aiChatWindow" class="ai-window d-none">
    <div class="ai-header">
      <div>
        <div class="ai-header-title">Trợ lý AI hỗ trợ nhanh</div>
        <div class="ai-header-sub">Được hỗ trợ bởi Google Gemini AI</div>
      </div>
      <div class="ai-header-actions">
        <button type="button" id="aiBtnClear">Mới</button>
        <button type="button" id="aiBtnClose">✕</button>
      </div>
    </div>

    <div class="ai-body" id="aiChatBody">
      <div class="ai-msg ai-msg-bot">
        <div class="ai-bubble">Xin chào! Bạn cần hỗ trợ nhanh về tìm việc làm, viết CV, phỏng vấn hay tuyển dụng?</div>
      </div>

      <div class="ai-chips" id="aiQuickChips">
        @if (Auth::check() && Auth::user()->role === 'employer')
          <button type="button" class="ai-chip" onclick="sendQuickPrompt('Cách viết mô tả công việc (JD) thu hút ứng viên chất lượng?')">Cách viết JD thu hút</button>
          <button type="button" class="ai-chip" onclick="sendQuickPrompt('Gợi ý bộ câu hỏi phỏng vấn đánh giá năng lực ứng viên')">Câu hỏi phỏng vấn ứng viên</button>
          <button type="button" class="ai-chip" onclick="sendQuickPrompt('Mẹo sàng lọc CV nhanh và hiệu quả cho vị trí IT')">Mẹo sàng lọc CV nhanh</button>
        @else
          <button type="button" class="ai-chip" onclick="sendQuickPrompt('Tìm việc làm Lập trình viên PHP Laravel')">Tìm việc Laravel</button>
          <button type="button" class="ai-chip" onclick="sendQuickPrompt('Cách viết CV chuẩn không bị sáo rỗng?')">Viết CV hiệu quả</button>
          <button type="button" class="ai-chip" onclick="sendQuickPrompt('Câu hỏi phỏng vấn IT thường gặp và cách trả lời?')">Câu hỏi phỏng vấn</button>
          <button type="button" class="ai-chip" onclick="sendQuickPrompt('Cách đàm phán lương khi nhận offer mới?')">Đàm phán lương</button>
        @endif
      </div>

      <div class="ai-msg ai-msg-bot d-none" id="aiTypingIndicator">
        <div class="ai-bubble ai-typing">
          <span></span><span></span><span></span>
        </div>
      </div>
    </div>

    <div class="ai-footer">
      <form id="aiChatForm" class="ai-form">
        <input type="text" id="aiChatInput" class="ai-input" placeholder="Nhập câu hỏi cần AI hỗ trợ..." autocomplete="off">
        <button type="submit" class="ai-send">Gửi</button>
      </form>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  var aiHistory = [];
  var lastMsgId = 0;

  // Lấy hoặc tạo session_id cố định trong localStorage cho khách
  var cskhSessionId = localStorage.getItem('tw_cskh_session_id');
  if (!cskhSessionId) {
    cskhSessionId = 'cskh_' + Date.now() + '_' + Math.random().toString(36).substring(2, 10);
    localStorage.setItem('tw_cskh_session_id', cskhSessionId);
  }

  // Tải lịch sử hội thoại trước đó (nếu có)
  function loadHistory() {
    $.get('{{ route('ai.history') }}?session_id=' + cskhSessionId, function(res) {
      if (res.status && res.messages && res.messages.length > 0) {
        $('#aiQuickChips').addClass('d-none');
        res.messages.forEach(function(m) {
          lastMsgId = Math.max(lastMsgId, m.id);
          if (m.sender_type === 'user') {
            $('#aiTypingIndicator').before(
              '<div class="ai-msg ai-msg-user"><div class="ai-bubble">' + esc(m.message) + '</div></div>'
            );
          } else if (m.sender_type === 'admin') {
            $('#aiTypingIndicator').before(
              '<div class="ai-msg ai-msg-admin" style="display:flex;flex-direction:column;align-items:flex-start;margin-bottom:8px;">'
              + '<div class="ai-bubble" style="background:#00b14f;color:#fff;border-radius:12px;border-bottom-left-radius:2px;max-width:85%;padding:8px 12px;font-size:13px;">'
              + '<div style="font-size:11px;font-weight:bold;margin-bottom:2px;opacity:0.9;">' + esc(m.sender_name) + ' (CSKH):</div>'
              + esc(m.message)
              + '</div></div>'
            );
          } else {
            $('#aiTypingIndicator').before(
              '<div class="ai-msg ai-msg-bot"><div class="ai-bubble">' + fmt(m.message) + '</div></div>'
            );
          }
        });
        scrollBot();
      }
    });
  }
  loadHistory();

  $('#aiChatLauncher').click(function() {
    var win = $('#aiChatWindow');
    if (win.hasClass('d-none')) {
      if ($('#twChatWidget').is(':visible')) {
        $('#twChatWidget').fadeOut(150);
      }
      win.removeClass('d-none');
      $('#aiChatInput').focus();
      scrollBot();
    } else {
      win.addClass('d-none');
    }
  });

  $('#aiBtnClose').click(function() {
    $('#aiChatWindow').addClass('d-none');
  });

  $('#aiBtnClear').click(function() {
    $('#aiChatBody').find('.ai-msg-user, .ai-msg-bot:not(:first-child), .ai-msg-admin').remove();
    $('#aiQuickChips').removeClass('d-none');
    aiHistory = [];
    lastMsgId = 0;
    cskhSessionId = 'cskh_' + Date.now() + '_' + Math.random().toString(36).substring(2, 10);
    localStorage.setItem('tw_cskh_session_id', cskhSessionId);
  });

  $('#aiChatForm').submit(function(e) {
    e.preventDefault();
    var msg = $('#aiChatInput').val().trim();
    if (!msg) return;
    sendMsg(msg);
    $('#aiChatInput').val('');
  });

  window.sendQuickPrompt = function(text) {
    $('#aiQuickChips').addClass('d-none');
    sendMsg(text);
  };

  function sendMsg(text) {
    $('#aiTypingIndicator').before(
      '<div class="ai-msg ai-msg-user"><div class="ai-bubble">' + esc(text) + '</div></div>'
    );
    $('#aiTypingIndicator').removeClass('d-none');
    scrollBot();

    $.ajax({
      url: '{{ route('ai.chat') }}',
      type: 'POST',
      data: {
        message: text,
        session_id: cskhSessionId,
        history: JSON.stringify(aiHistory),
        _token: '{{ csrf_token() }}'
      },
      dataType: 'json',
      success: function(res) {
        $('#aiTypingIndicator').addClass('d-none');
        if (res.user_message_id) {
          lastMsgId = Math.max(lastMsgId, res.user_message_id);
        }
        if (res.ai_message_id) {
          lastMsgId = Math.max(lastMsgId, res.ai_message_id);
        }
        if (res.status && res.reply) {
          aiHistory.push({ role: 'user', text: text });
          aiHistory.push({ role: 'model', text: res.reply });
          $('#aiTypingIndicator').before(
            '<div class="ai-msg ai-msg-bot"><div class="ai-bubble">' + fmt(res.reply) + '</div></div>'
          );
        } else {
          showErr(res.reply || 'Có lỗi xảy ra, thử lại nhé!');
        }
        scrollBot();
      },
      error: function() {
        $('#aiTypingIndicator').addClass('d-none');
        showErr('Không kết nối được lúc này, thử lại sau nhé!');
        scrollBot();
      }
    });
  }

  function showErr(msg) {
    $('#aiTypingIndicator').before(
      '<div class="ai-msg ai-msg-bot"><div class="ai-bubble" style="color:#dc2626;">' + esc(msg) + '</div></div>'
    );
  }

  function fmt(text) {
    return esc(text)
      .replace(/^#{1,3}\s+(.+)$/gm, '<strong>$1</strong>')
      .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
      .replace(/\*(.*?)\*/g, '<em>$1</em>')
      .replace(/\[([^\]]+)\]\(([^)]+)\)/g, '<a href="$2" target="_blank">$1</a>')
      .replace(/^[\-•]\s+(.+)$/gm, '<li>$1</li>')
      .replace(/(<li>[\s\S]*?<\/li>)/g, function(m){ return '<ul>' + m + '</ul>'; })
      .replace(/\n\n/g, '<br><br>')
      .replace(/\n/g, '<br>');
  }

  function esc(t) { var d = document.createElement('div'); d.textContent = t; return d.innerHTML; }
  function scrollBot() { var b = document.getElementById('aiChatBody'); if (b) b.scrollTop = b.scrollHeight; }
});
</script>
