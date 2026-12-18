@extends((Auth::check() && Auth::user()->role === 'employer') ? 'front.layouts.employer' : 'front.layouts.app')

@section('page_title', 'Hộp thư Trao đổi với Ứng viên')

@section('main')
<style>
  /* 1. Khóa thanh cuộn trình duyệt toàn trang - không để trang ngoài bị trôi/chạy theo */
  html, body {
    height: 100% !important;
    max-height: 100vh !important;
    overflow: hidden !important;
  }
  
  /* 2. Ẩn Footer, AI Chatbot và Chat Widget nổi trên trang tin nhắn để dành trọn vẹn màn hình */
  footer.tw-footer,
  .tw-footer,
  #aiChatWrapper,
  #twChatWidget {
    display: none !important;
  }

  @if (Auth::check() && Auth::user()->role === 'employer')
  .tw-emp-content {
    height: calc(100vh - 64px) !important;
    max-height: calc(100vh - 64px) !important;
    padding: 14px 20px !important;
    overflow: hidden !important;
  }
  .tw-messages-section {
    background: transparent !important;
    height: 100% !important;
    max-height: 100% !important;
    padding: 0 !important;
    overflow: hidden !important;
  }
  @else
  /* 3. Section bao ngoài khít chiều cao cửa sổ hiển thị (trừ 57px navbar) */
  .tw-messages-section {
    background: var(--c-gray-50, #f8fafc);
    height: calc(100vh - 57px) !important;
    max-height: calc(100vh - 57px) !important;
    padding: 8px 0 10px 0 !important;
    overflow: hidden !important;
    box-sizing: border-box !important;
  }
  @endif

  /* 4. Card chat 2 cột */
  .tw-messages-card {
    height: 100% !important;
    border-radius: 12px;
    background: #ffffff;
    overflow: hidden !important;
    display: flex;
    flex-direction: column;
  }

  /* 5. Cột trái và phải */
  .tw-col-pane {
    height: 100% !important;
    max-height: 100% !important;
    display: flex;
    flex-direction: column;
    overflow: hidden !important;
  }

  /* 6. Header (Thanh thông tin cá nhân & tiêu đề) ĐỨNG YÊN TUYỆT ĐỐI */
  .tw-pane-header {
    flex-shrink: 0 !important;
    background: #ffffff;
    z-index: 10;
  }

  /* 7. Footer nhập tin nhắn ĐỨNG YÊN TUYỆT ĐỐI */
  .tw-pane-footer {
    flex-shrink: 0 !important;
    background: #ffffff;
    z-index: 10;
  }

  /* 8. Vùng cuộn tin nhắn & danh sách - vuốt bao nhiêu cũng được, không ảnh hưởng trang ngoài */
  .tw-pane-scroll {
    flex: 1 1 0 !important;
    min-height: 0 !important;
    overflow-y: auto !important;
    overflow-x: hidden !important;
    overscroll-behavior: contain !important;
    -webkit-overflow-scrolling: touch;
  }

  /* 9. Nút xóa tin nhắn khi hover */
  .tw-msg-item .btn-delete-single-msg {
    opacity: 0;
    transition: opacity 0.2s ease, transform 0.15s ease;
    line-height: 1;
    padding: 4px !important;
    font-size: 12px;
    text-decoration: none;
  }
  .tw-msg-item:hover .btn-delete-single-msg {
    opacity: 0.6;
  }
  .tw-msg-item .btn-delete-single-msg:hover {
    opacity: 1 !important;
    transform: scale(1.15);
  }
</style>

<section class="tw-messages-section">
  <div class="{{ (Auth::check() && Auth::user()->role === 'employer') ? 'container-fluid px-0' : 'container' }} h-100 d-flex flex-column" style="padding-bottom: 0;">
    
    @if (!(Auth::check() && Auth::user()->role === 'employer'))
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-2 flex-shrink-0">
      <ol class="breadcrumb mb-0" style="font-size: 13px;">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Trang chủ</a></li>
        <li class="breadcrumb-item"><a href="{{ route('account.profile') }}" class="text-decoration-none text-muted">Tài khoản</a></li>
        <li class="breadcrumb-item active text-dark fw-medium" aria-current="page">Tin nhắn</li>
      </ol>
    </nav>
    @endif

    <!-- Chat Card -->
    <div class="tw-messages-card shadow-sm border" style="flex: 1 1 0; min-height: 0;">
      <div class="row g-0 h-100 flex-nowrap" style="height: 100%;">
        
        <!-- LEFT: CONVERSATIONS LIST -->
        <div class="col-md-5 col-lg-4 border-end tw-col-pane" style="background: #fbfcfe;">
          <!-- Left Header (ĐỨNG YÊN) -->
          <div class="p-3 border-bottom d-flex align-items-center justify-content-between tw-pane-header">
            <h5 class="fw-bold mb-0 text-dark" style="font-size: 15px;">
              <i class="fa fa-comments me-2" style="color: #00b14f;"></i>Hộp thư trao đổi
            </h5>
            <span class="badge bg-light text-dark border">{{ $conversations->count() }} cuộc trò chuyện</span>
          </div>

          <!-- Left Conversations List (CUỘN THOẢI MÁI) -->
          <div class="tw-pane-scroll">
            @if ($conversations->isNotEmpty())
              <div class="list-group list-group-flush">
                @foreach ($conversations as $conv)
                  @php
                    $isActive = ($activeConversation && $activeConversation->id == $conv->id);
                    $other = $conv->other_user;
                  @endphp
                  <a href="{{ route('account.messages', ['conversation_id' => $conv->id]) }}" 
                     class="list-group-item list-group-item-action p-3 border-0 border-bottom d-flex align-items-start gap-3 {{ $isActive ? 'bg-light' : '' }}"
                     style="{{ $isActive ? 'border-left: 3px solid #00b14f !important;' : '' }}">
                    <div class="position-relative flex-shrink-0">
                      <img src="{{ !empty($other->image) ? asset('assets/user/profile_picture/thumb/'.$other->image) : asset('assets/user/images/avatar7.png') }}" 
                           alt="{{ $other->fullname ?? 'User' }}" class="rounded-circle border" style="width: 44px; height: 44px; object-fit: cover;">
                      <span class="position-absolute bottom-0 end-0 bg-success border border-white rounded-circle" style="width: 10px; height: 10px;"></span>
                    </div>

                    <div class="flex-grow-1 overflow-hidden">
                      <div class="d-flex justify-content-between align-items-baseline mb-1">
                        <strong class="text-dark text-truncate d-block" style="font-size: 14px;">{{ $other->fullname ?? 'Người dùng' }}</strong>
                        <small class="text-muted" style="font-size: 11px;">
                          {{ $conv->last_message_at ? $conv->last_message_at->diffForHumans() : '' }}
                        </small>
                      </div>

                      @if ($conv->job)
                        <div class="text-muted text-truncate mb-1" style="font-size: 11px;">
                          <i class="fa fa-briefcase me-1"></i>{{ $conv->job->title }}
                        </div>
                      @endif

                      <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted text-truncate small d-inline-block" style="max-width: 170px; font-size: 12px;">
                          {{ $conv->latestMessage ? $conv->latestMessage->message : 'Chưa có tin nhắn' }}
                        </span>
                        <div class="d-flex align-items-center gap-1">
                          @if ($conv->unread_count > 0)
                            <span class="badge rounded-pill bg-danger" style="font-size: 11px;">{{ $conv->unread_count }}</span>
                          @endif
                          <button type="button" class="btn btn-sm text-muted p-0 btn-delete-conv-item" 
                                  data-id="{{ $conv->id }}" title="Xóa cuộc trò chuyện này"
                                  style="width: 24px; height: 24px; line-height: 1; opacity: 0.5; transition: all 0.15s; background: none; border: none;"
                                  onmouseover="this.style.opacity='1'; this.style.color='#dc3545';" 
                                  onmouseout="this.style.opacity='0.5'; this.style.color='#6c757d';">
                            <i class="fa fa-trash" style="font-size: 12px;"></i>
                          </button>
                        </div>
                      </div>
                    </div>
                  </a>
                @endforeach
              </div>
            @else
              <div class="p-4 text-center text-muted">
                <i class="fa fa-commenting-o fa-3x mb-3 text-muted" style="opacity: 0.3;"></i>
                <p class="small mb-0">Bạn chưa có cuộc trò chuyện nào.<br>Khi ứng viên hoặc nhà tuyển dụng nhắn tin, danh sách sẽ hiển thị ở đây.</p>
              </div>
            @endif
          </div>
        </div>

        <!-- RIGHT: ACTIVE CHAT BOX -->
        <div class="col-md-7 col-lg-8 tw-col-pane">
          @if ($activeConversation)
            @php
              $otherUser = $activeConversation->getOtherParticipant(Auth::id());
            @endphp
            <!-- Chat Header: THANH TRÀN CÁ NHÂN (ĐỨNG YÊN TUYỆT ĐỐI) -->
            <div class="p-3 border-bottom d-flex align-items-center justify-content-between tw-pane-header">
              <div class="d-flex align-items-center gap-3">
                <img src="{{ !empty($otherUser->image) ? asset('assets/user/profile_picture/thumb/'.$otherUser->image) : asset('assets/user/images/avatar7.png') }}" 
                     alt="{{ $otherUser->fullname ?? 'User' }}" class="rounded-circle border" style="width: 42px; height: 42px; object-fit: cover;">
                <div>
                  <h6 class="fw-bold mb-0 text-dark">{{ $otherUser->fullname ?? 'Người dùng' }}</h6>
                  @if ($activeConversation->job)
                    <small class="text-muted">
                      Vị trí: 
                      @if (Auth::user()->role === 'employer')
                        <a href="{{ route('JobDetail_employer', $activeConversation->job->id) }}" class="text-decoration-underline" style="color: #00b14f;">
                          {{ $activeConversation->job->title }}
                        </a>
                      @else
                        <a href="{{ route('jobDetail', $activeConversation->job->id) }}" class="text-decoration-underline" style="color: #00b14f;">
                          {{ $activeConversation->job->title }}
                        </a>
                      @endif
                    </small>
                  @endif
                </div>
              </div>

              <div class="d-flex align-items-center gap-2">
                <span class="badge bg-light text-success border">
                  <i class="fa fa-circle text-success me-1" style="font-size: 8px;"></i>Trực tuyến
                </span>
                <button type="button" class="btn btn-sm btn-outline-danger btn-delete-conversation d-flex align-items-center gap-1" 
                        data-id="{{ $activeConversation->id }}" title="Xóa toàn bộ cuộc trò chuyện này"
                        style="font-size: 12.5px; padding: 4px 10px; border-radius: 6px;">
                  <i class="fa fa-trash"></i>
                  <span class="d-none d-sm-inline">Xóa hội thoại</span>
                </button>
              </div>
            </div>

            <!-- Messages List: PHẦN TIN NHẮN (VUỐT BAO NHIÊU CŨNG ĐƯỢC) -->
            <div id="fullChatMessages" class="tw-pane-scroll p-3" 
                 style="background: #f8fafc; display: flex; flex-direction: column; gap: 10px;">
              @forelse ($activeMessages as $msg)
                @php
                  $isMe = ($msg->sender_id == Auth::id());
                @endphp
                <div class="tw-msg-item" style="display: flex; flex-shrink: 0; width: 100%; align-items: flex-end; justify-content: {{ $isMe ? 'flex-end' : 'flex-start' }}; gap: 6px;" data-msg-id="{{ $msg->id }}">
                  @if (!$isMe)
                    <img src="{{ !empty($msg->sender->image) ? asset('assets/user/profile_picture/thumb/'.$msg->sender->image) : asset('assets/user/images/avatar7.png') }}" 
                         alt="" class="rounded-circle border flex-shrink-0" style="width: 30px; height: 30px; object-fit: cover;">
                  @endif

                  @if ($isMe)
                    <button type="button" class="btn-delete-single-msg btn btn-link text-muted p-0" data-id="{{ $msg->id }}" title="Xóa tin nhắn này">
                      <i class="fa fa-trash text-danger"></i>
                    </button>
                  @endif

                  <div style="max-width: 65%; padding: 9px 13px; border-radius: 14px; word-break: break-word; font-size: 13.5px; line-height: 1.45; display: inline-block;
                              {{ $isMe ? 'background: #00b14f; color: white; border-bottom-right-radius: 3px;' : 'background: white; color: #1e293b; border: 1px solid #e2e8f0; border-bottom-left-radius: 3px; box-shadow: 0 1px 3px rgba(0,0,0,.06);' }}">
                    <div>{{ $msg->message }}</div>
                    <small style="display: block; margin-top: 3px; text-align: right; font-size: 10px; opacity: 0.75; {{ $isMe ? 'color: rgba(255,255,255,0.85);' : 'color: #94a3b8;' }}">
                      {{ $msg->created_at->format('H:i - d/m/Y') }}
                    </small>
                  </div>

                  @if (!$isMe)
                    <button type="button" class="btn-delete-single-msg btn btn-link text-muted p-0" data-id="{{ $msg->id }}" title="Xóa tin nhắn này">
                      <i class="fa fa-trash text-danger"></i>
                    </button>
                  @endif
                </div>
              @empty
                <div class="text-center text-muted py-5 my-auto" id="emptyChatNotice">
                  <i class="fa fa-paper-plane-o fa-2x mb-2" style="opacity: 0.4;"></i>
                  <p class="small mb-0">Chưa có tin nhắn nào.<br>Hãy bắt đầu cuộc trò chuyện!</p>
                </div>
              @endforelse
            </div>

            <!-- Quick Reply Bar (Trả lời nhanh 1 chạm) -->
            @php
              $fullQuickReplies = (Auth::user()->role === 'employer')
                ? [
                    'Cảm ơn bạn đã quan tâm! Bên mình đang xem xét hồ sơ của bạn.',
                    'Vị trí này vẫn đang tuyển, bạn gửi thêm SĐT để HR liên hệ nhanh nhé!',
                    'Hồ sơ của bạn rất phù hợp, bạn sắp xếp phỏng vấn thời gian nào được?',
                    'Bên mình sẽ gửi thư mời phỏng vấn chi tiết qua email cho bạn nhé.',
                  ]
                : [
                    'Chào anh/chị, em rất quan tâm vị trí này và muốn tìm hiểu thêm ạ.',
                    'Em đã nộp hồ sơ, rất mong nhận được phản hồi từ Quý công ty ạ.',
                    'Vị trí này hiện còn nhận hồ sơ ứng tuyển không ạ?',
                    'Em có thể sắp xếp tham gia phỏng vấn theo lịch của công ty ạ.',
                  ];
            @endphp
            <div class="px-3 pt-2 pb-1 bg-white border-top d-flex flex-wrap gap-1.5" id="fullChatQuickReplies">
              <span class="text-muted align-self-center me-1" style="font-size: 11.5px; font-weight: 600;">
                <i class="fa fa-bolt text-success me-1"></i>Trả lời nhanh:
              </span>
              @foreach ($fullQuickReplies as $qr)
                <button type="button" class="btn btn-sm py-0.5 px-2.5 rounded-pill full-quick-reply-chip"
                  data-text="{{ $qr }}"
                  style="font-size: 11.5px; background: #f0fdf4; color: #047857; border: 1px solid #bbf7d0;">
                  {{ \Illuminate\Support\Str::limit($qr, 42) }}
                </button>
              @endforeach
            </div>

            <!-- Input Form: THANH NHẬP TIN NHẮN (ĐỨNG YÊN TUYỆT ĐỐI) -->
            <div class="p-3 pt-2 tw-pane-footer">
              <form id="fullChatForm" class="d-flex align-items-center gap-2 m-0">
                <input type="text" id="fullChatInput" class="form-control" 
                       placeholder="Nhập tin nhắn phản hồi..." autocomplete="off" style="border-radius: 20px; font-size: 14px;">
                <button type="submit" id="fullChatBtnSend" class="btn text-white rounded-pill px-4" 
                        style="background: #00b14f; font-weight: 500;">
                  <i class="fa fa-paper-plane me-1"></i> Gửi
                </button>
              </form>
            </div>
          @else
            <!-- No Conversation Selected -->
            <div class="h-100 d-flex flex-column align-items-center justify-content-center text-center p-5 text-muted my-auto">
              <div class="p-4 rounded-circle bg-light mb-3">
                <i class="fa fa-comments-o fa-4x text-muted" style="opacity: 0.3;"></i>
              </div>
              <h5 class="fw-bold text-dark mb-2">Chưa chọn cuộc trò chuyện</h5>
              @if (Auth::check() && Auth::user()->role === 'employer')
                <p class="small mb-3" style="max-width: 420px;">
                  Chọn một cuộc trò chuyện ở danh sách bên trái, hoặc bấm nút <strong>Nhắn tin</strong> ngay cạnh nút <strong>CV Online</strong> trong trang <em>Quản lý CV ứng tuyển</em>, <em>Lịch phỏng vấn</em> hoặc <em>Tìm ứng viên</em> để bắt đầu trao đổi với ứng viên.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                  <a href="{{ route('employer.candidates') }}" class="btn btn-sm text-white px-3" style="background: #00b14f;">
                    <i class="fa fa-address-card-o me-1"></i> Quản lý CV ứng tuyển
                  </a>
                  <a href="{{ route('employer.findCandidates') }}" class="btn btn-sm btn-outline-success px-3">
                    <i class="fa fa-search me-1"></i> Tìm ứng viên (Kho CV)
                  </a>
                </div>
              @else
                <p class="small mb-0" style="max-width: 380px;">Chọn một cuộc trò chuyện ở danh sách bên trái hoặc bấm "Chat với nhà tuyển dụng" từ trang tin tuyển dụng.</p>
              @endif
            </div>
          @endif
        </div>

      </div>
    </div>

  </div>
</section>
@endsection

@section('customJs')
<script>
$(document).ready(function() {
  // Xóa cuộc trò chuyện
  $(document).on('click', '.btn-delete-conversation, .btn-delete-conv-item', function(e) {
    e.preventDefault();
    e.stopPropagation();
    var convId = $(this).data('id');
    if (!convId) return;

    if (!confirm('Bạn có chắc chắn muốn xóa cuộc trò chuyện này? Toàn bộ tin nhắn trao đổi sẽ bị xóa vĩnh viễn.')) {
      return;
    }

    var $btn = $(this);
    $btn.prop('disabled', true);

    $.ajax({
      url: '/account/chat/conversation/delete/' + convId,
      type: 'POST',
      data: {
        _token: '{{ csrf_token() }}'
      },
      success: function(res) {
        if (res.status) {
          if (typeof toastr !== 'undefined') {
            toastr.success(res.message);
          } else {
            alert(res.message);
          }
          setTimeout(function() {
            window.location.href = "{{ route('account.messages') }}";
          }, 350);
        }
      },
      error: function(xhr) {
        $btn.prop('disabled', false);
        var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Không thể xóa cuộc trò chuyện.';
        if (typeof toastr !== 'undefined') toastr.error(msg); else alert(msg);
      }
    });
  });

  // Xóa từng tin nhắn
  $(document).on('click', '.btn-delete-single-msg', function(e) {
    e.preventDefault();
    var msgId = $(this).data('id');
    if (!msgId) return;

    if (!confirm('Bạn có muốn xóa tin nhắn này?')) {
      return;
    }

    var $msgRow = $(this).closest('[data-msg-id]');

    $.ajax({
      url: '/account/chat/message/delete/' + msgId,
      type: 'POST',
      data: {
        _token: '{{ csrf_token() }}'
      },
      success: function(res) {
        if (res.status) {
          $msgRow.fadeOut(200, function() {
            $(this).remove();
            if ($('#fullChatMessages').find('[data-msg-id]').length === 0) {
              $('#fullChatMessages').html('<div class="text-center text-muted py-5 my-auto" id="emptyChatNotice"><i class="fa fa-paper-plane-o fa-2x mb-2" style="opacity: 0.4;"></i><p class="small mb-0">Chưa có tin nhắn nào.<br>Hãy bắt đầu cuộc trò chuyện!</p></div>');
            }
          });
          if (typeof toastr !== 'undefined') toastr.success(res.message);
        }
      },
      error: function(xhr) {
        var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Không thể xóa tin nhắn.';
        if (typeof toastr !== 'undefined') toastr.error(msg); else alert(msg);
      }
    });
  });
});
</script>

@if ($activeConversation)
<script>
$(document).ready(function() {
  var activeConvId = {{ $activeConversation->id }};
  window.__activeChatConvId = activeConvId;
  var currentUserId = {{ Auth::id() }};
  var lastMsgId = {{ $activeMessages->last()->id ?? 0 }};

  function scrollFullChat() {
    var el = document.getElementById('fullChatMessages');
    if (el) el.scrollTop = el.scrollHeight;
  }
  scrollFullChat();

  // Dùng chung kết nối Pusher WebSocket toàn cục (bất đồng bộ sau khi trang tải xong)
  var wsConnected = false;

  function bindFullChatPusher(pusher) {
    if (!pusher) return;
    try {
      var channel = pusher.subscribe('private-chat.' + activeConvId);
      channel.bind('pusher:subscription_succeeded', function() {
        wsConnected = true;
      });
      channel.bind('message.sent', function(data) {
        var isNewOther = (data && data.id > lastMsgId && data.sender_id != currentUserId);
        appendIncomingMsg(data);
        if (isNewOther) playFullChatPing();
      });
    } catch(e) {
      console.warn("Pusher in full chat:", e);
    }
  }

  if (window.__appPusher) {
    bindFullChatPusher(window.__appPusher);
  } else {
    window.addEventListener('app:pusher-ready', function(e) {
      if (e.detail && e.detail.pusher) bindFullChatPusher(e.detail.pusher);
    }, { once: true });
  }

  function playFullChatPing() {
    try {
      var AudioCtx = window.AudioContext || window.webkitAudioContext;
      if (!AudioCtx) return;
      var ctx = new AudioCtx();
      var osc = ctx.createOscillator();
      var gain = ctx.createGain();
      osc.type = 'sine';
      osc.frequency.setValueAtTime(880, ctx.currentTime);
      gain.gain.setValueAtTime(0.05, ctx.currentTime);
      gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.16);
      osc.connect(gain);
      gain.connect(ctx.destination);
      osc.start();
      osc.stop(ctx.currentTime + 0.16);
    } catch (e) {}
  }

  // Cơ chế đồng bộ dự phòng (chỉ quét chậm 15s khi WebSocket đang chạy, hoặc 3s nếu WS đứt)
  var fullPollBusy = false;
  var pollTicks = 0;
  setInterval(function() {
    pollTicks++;
    if (wsConnected && (pollTicks % 5 !== 0)) return;
    if (document.hidden || fullPollBusy) return;
    fullPollBusy = true;
    var url = "/account/chat/messages/" + activeConvId + (lastMsgId > 0 ? ("?after_id=" + lastMsgId) : "");
    $.ajax({
      url: url,
      type: "GET",
      success: function(res) {
        if (res.status && res.messages && res.messages.length > 0) {
          var hasOther = false;
          res.messages.forEach(function(m) {
            if (m.id > lastMsgId) {
              if (m.sender_id != currentUserId) hasOther = true;
              appendIncomingMsg(m);
            }
          });
          if (hasOther) playFullChatPing();
        }
      },
      complete: function() {
        fullPollBusy = false;
      }
    });
  }, 3000);

  function appendIncomingMsg(msg) {
    if (msg.id <= lastMsgId) return;
    lastMsgId = Math.max(lastMsgId, msg.id);

    $('#emptyChatNotice').remove();
    var isMe = (msg.sender_id == currentUserId);
    var safeText = $('<div>').text(msg.message).html();
    var flexDir = isMe ? 'flex-end' : 'flex-start';
    var bubbleStyle = isMe
      ? 'background:#00b14f;color:white;border-bottom-right-radius:3px;'
      : 'background:white;color:#1e293b;border:1px solid #e2e8f0;border-bottom-left-radius:3px;box-shadow:0 1px 3px rgba(0,0,0,.06);';
    var timeColor = isMe ? 'color:rgba(255,255,255,0.85);' : 'color:#94a3b8;';

    var delBtn = '<button type="button" class="btn-delete-single-msg btn btn-link text-muted p-0" data-id="' + msg.id + '" title="Xóa tin nhắn này"><i class="fa fa-trash text-danger"></i></button>';

    var html = '<div class="tw-msg-item" style="display:flex;flex-shrink:0;width:100%;align-items:flex-end;justify-content:' + flexDir + ';gap:6px;" data-msg-id="' + msg.id + '">';
    if (!isMe) {
      html += '<img src="' + (msg.sender_avatar || '/assets/user/images/avatar7.png') + '" class="rounded-circle border flex-shrink-0" style="width:30px;height:30px;object-fit:cover;">';
    } else {
      html += delBtn;
    }
    html += '<div style="max-width:65%;padding:9px 13px;border-radius:14px;word-break:break-word;font-size:13.5px;line-height:1.45;display:inline-block;' + bubbleStyle + '">'
          + '<div>' + safeText + '</div>'
          + '<small style="display:block;margin-top:3px;text-align:right;font-size:10px;opacity:0.75;' + timeColor + '">' + (msg.created_at || 'Vừa xong') + '</small>'
          + '</div>';
    if (!isMe) {
      html += delBtn;
    }
    html += '</div>';

    $('#fullChatMessages').append(html);
    scrollFullChat();
  }

  // Bấm chip Trả lời nhanh 1 chạm
  $(document).on('click', '.full-quick-reply-chip', function() {
    var txt = $(this).data('text');
    if (!txt) return;
    $('#fullChatInput').val(txt);
    $('#fullChatForm').trigger('submit');
  });

  // Gửi tin nhắn (Optimistic UI: hiển thị ngay lập tức 0ms không chờ Pusher round-trip)
  $('#fullChatForm').on('submit', function(e) {
    e.preventDefault();
    var msg = $('#fullChatInput').val().trim();
    if (!msg) return;

    $('#fullChatInput').val('').focus();
    $('#emptyChatNotice').remove();

    var tempId = 'temp_' + Date.now() + '_' + Math.floor(Math.random() * 1000);
    var safeText = $('<div>').text(msg).html();
    var tempHtml = '<div id="' + tempId + '" class="d-flex align-items-end gap-2 full-chat-msg-row" style="justify-content:flex-end;opacity:0.82;">'
      + '<div style="max-width:65%;padding:9px 13px;border-radius:14px;word-break:break-word;font-size:13.5px;line-height:1.45;display:inline-block;background:#00b14f;color:white;border-bottom-right-radius:3px;">'
      + '<div>' + safeText + '</div>'
      + '<small style="display:block;margin-top:3px;text-align:right;font-size:10px;opacity:0.85;color:rgba(255,255,255,0.85);">Vừa xong</small>'
      + '</div></div>';
    $('#fullChatMessages').append(tempHtml);
    scrollFullChat();

    $.ajax({
      url: "/account/chat/send/" + activeConvId,
      type: "POST",
      data: {
        message: msg,
        _token: "{{ csrf_token() }}"
      },
      success: function(res) {
        $('#' + tempId).remove();
        if (res.status && res.message) {
          appendIncomingMsg(res.message);
        }
      },
      error: function(xhr) {
        $('#' + tempId).remove();
        $('#fullChatInput').val(msg).focus();
        var err = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Không gửi được tin nhắn.';
        if (typeof toastr !== 'undefined') toastr.error(err);
      }
    });
  });
});
</script>
@endif
@endsection

