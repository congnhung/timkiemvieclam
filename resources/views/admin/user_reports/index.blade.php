@extends('admin.admin_master')

@section('content')
  <div class="page-title-head d-flex align-items-sm-center flex-sm-row flex-column gap-2 mb-3">
    <div class="flex-grow-1">
      <h4 class="fs-18 fw-semibold mb-1">CSKH & Tiếp nhận phản ánh người dùng</h4>
      <p class="text-muted fs-12 mb-0">Theo dõi, kiểm duyệt và phản hồi các báo cáo vi phạm, sự cố hoặc khiếu nại từ người dùng hệ thống TopWork.</p>
    </div>

    <form action="{{ route('admin.userReports') }}" method="GET" class="row row-cols-lg-auto g-2 align-items-center">
      @if (request()->filled('status') && request('status') !== 'all')
        <input type="hidden" name="status" value="{{ request('status') }}">
      @endif
      <div class="col">
        <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="all">-- Tất cả loại phản ánh --</option>
          @foreach ($types as $key => $label)
            <option value="{{ $key }}" {{ request('type') === $key ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
      </div>
      <div class="col">
        <input type="text" class="form-control form-control-sm" name="keyword"
          placeholder="Tìm tiêu đề, nội dung, người gửi..."
          value="{{ request('keyword') }}" style="min-width: 220px;">
      </div>
      <div class="col">
        <button type="submit" class="btn btn-sm btn-success">
          <i class="ti ti-search me-1"></i>Tìm
        </button>
      </div>
      @if (request()->filled('keyword') || (request()->filled('status') && request('status') !== 'all') || (request()->filled('type') && request('type') !== 'all'))
        <div class="col">
          <a href="{{ route('admin.userReports') }}" class="btn btn-sm btn-outline-secondary">Xóa lọc</a>
        </div>
      @endif
    </form>
  </div>

  {{-- Tabs lọc trạng thái --}}
  @php
    $currentStatus = request('status', 'all') ?: 'all';
  @endphp
  <div class="row mb-3">
    <div class="col-12">
      <div class="d-flex flex-wrap gap-2 align-items-center">
        <a href="{{ route('admin.userReports', array_merge(request()->except('status', 'page'), ['status' => 'all'])) }}"
          class="btn btn-sm {{ $currentStatus === 'all' ? 'btn-primary' : 'btn-light border' }}">
          Tất cả
          <span class="badge {{ $currentStatus === 'all' ? 'bg-white text-primary' : 'bg-secondary-subtle text-dark' }} ms-1">{{ $counts['all'] }}</span>
        </a>

        <a href="{{ route('admin.userReports', array_merge(request()->except('page'), ['status' => '0'])) }}"
          class="btn btn-sm {{ $currentStatus === '0' ? 'btn-danger' : 'btn-outline-danger' }}">
          Chờ tiếp nhận
          <span class="badge {{ $currentStatus === '0' ? 'bg-white text-danger' : 'bg-danger text-white' }} ms-1">{{ $counts['pending'] }}</span>
        </a>

        <a href="{{ route('admin.userReports', array_merge(request()->except('page'), ['status' => '1'])) }}"
          class="btn btn-sm {{ $currentStatus === '1' ? 'btn-warning text-dark' : 'btn-outline-warning' }}">
          Đang xử lý
          <span class="badge {{ $currentStatus === '1' ? 'bg-white text-dark' : 'bg-warning text-dark' }} ms-1">{{ $counts['processing'] }}</span>
        </a>

        <a href="{{ route('admin.userReports', array_merge(request()->except('page'), ['status' => '2'])) }}"
          class="btn btn-sm {{ $currentStatus === '2' ? 'btn-success' : 'btn-outline-success' }}">
          Đã giải quyết
          <span class="badge {{ $currentStatus === '2' ? 'bg-white text-success' : 'bg-success text-white' }} ms-1">{{ $counts['resolved'] }}</span>
        </a>

        <a href="{{ route('admin.userReports', array_merge(request()->except('page'), ['status' => '3'])) }}"
          class="btn btn-sm {{ $currentStatus === '3' ? 'btn-secondary' : 'btn-outline-secondary' }}">
          Từ chối / Đóng
          <span class="badge {{ $currentStatus === '3' ? 'bg-white text-dark' : 'bg-secondary text-white' }} ms-1">{{ $counts['rejected'] }}</span>
        </a>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-12">
      <div class="card border-0 shadow-sm">
        <div class="card-header border-bottom border-dashed d-flex align-items-center justify-content-between">
          <h4 class="header-title mb-0">Danh sách phản ánh CSKH</h4>
          @if ($counts['pending'] > 0)
            <span class="badge bg-danger-subtle text-danger fs-12 px-2.5 py-1 rounded-pill fw-semibold">
              <i class="ti ti-alert-triangle me-1"></i>Có {{ $counts['pending'] }} phản ánh chưa xử lý
            </span>
          @endif
        </div>

        <div class="card-body p-0">
          <div class="table-responsive">
            @if ($reports->isNotEmpty())
              <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th class="ps-3" style="width: 40px;">#</th>
                    <th>Loại & Tiêu đề</th>
                    <th>Người phản ánh</th>
                    <th style="width: 1%;">Đính kèm</th>
                    <th style="width: 1%;">Trạng thái</th>
                    <th style="width: 1%;">Thời gian</th>
                    <th class="text-end pe-3" style="width: 1%;">Thao tác</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($reports as $idx => $r)
                    <tr>
                      <td class="ps-3 text-muted fs-12">{{ $reports->firstItem() + $idx }}</td>
                      <td>
                        <div class="badge bg-info-subtle text-info border border-info-subtle mb-1">
                          {{ $r->type_text }}
                        </div>
                        <div class="fw-semibold text-dark fs-13 text-truncate" style="max-width: 240px;" title="{{ $r->title }}">
                          {{ $r->title }}
                        </div>
                        <div class="text-muted fs-12 text-truncate" style="max-width: 240px;">
                          {{ Str::limit($r->content, 65) }}
                        </div>
                      </td>
                      <td>
                        <div class="fw-semibold text-dark fs-13">{{ $r->reporter_name }}</div>
                        @if ($r->reporter_email)
                          <div class="text-muted fs-12 text-nowrap"><i class="ti ti-mail me-1"></i>{{ $r->reporter_email }}</div>
                        @endif
                        @if ($r->reporter_phone)
                          <div class="text-muted fs-12 text-nowrap"><i class="ti ti-phone me-1"></i>{{ $r->reporter_phone }}</div>
                        @endif
                        @if ($r->user_id)
                          <span class="badge bg-success-subtle text-success mt-1">Đã có tài khoản (ID: {{ $r->user_id }})</span>
                        @endif
                      </td>
                      <td class="text-nowrap">
                        @if ($r->attachment)
                          <a href="{{ asset($r->attachment) }}" target="_blank" class="btn btn-sm btn-outline-primary py-1 px-2 text-nowrap">
                            <i class="ti ti-paperclip me-1"></i>Xem tệp
                          </a>
                        @else
                          <span class="text-muted fs-12">-</span>
                        @endif
                      </td>
                      <td class="text-nowrap">
                        {!! $r->status_badge !!}
                        @if ($r->resolved_by && $r->resolver)
                          <div class="text-muted fs-11 mt-1">Bởi: {{ $r->resolver->fullname ?: $r->resolver->name }}</div>
                        @endif
                      </td>
                      <td class="fs-12 text-muted text-nowrap">
                        <div>{{ $r->created_at->format('d/m/Y') }}</div>
                        <div>{{ $r->created_at->format('H:i') }}</div>
                      </td>
                      <td class="text-end pe-3 text-nowrap">
                        <div class="d-inline-flex align-items-center gap-1">
                          <button type="button" class="btn btn-sm btn-primary py-1 px-2 text-nowrap btn-handle-report"
                            data-id="{{ $r->id }}" title="Xem chi tiết & Xử lý">
                            <i class="ti ti-edit me-1"></i>Xử lý
                          </button>
                          <form action="{{ route('admin.userReports.destroy', $r->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa bản ghi phản ánh này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2" title="Xóa">
                              <i class="ti ti-trash"></i>
                            </button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            @else
              <div class="text-center py-5">
                <i class="ti ti-message-check text-muted" style="font-size: 42px;"></i>
                <div class="text-muted mt-2">Chưa có phản ánh nào từ người dùng trong mục này.</div>
              </div>
            @endif
          </div>
        </div>

        @if ($reports->hasPages())
          <div class="card-footer bg-white border-top py-2.5">
            {{ $reports->links() }}
          </div>
        @endif
      </div>
    </div>
  </div>

  {{-- Modal xử lý phản ánh CSKH --}}
  <div class="modal fade" id="modalHandleUserReport" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content border-0 shadow">
        <div class="modal-header bg-light">
          <h5 class="modal-title fw-bold" id="mReportTitle">Chi tiết phản ánh CSKH</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label text-muted fs-12 mb-0">Loại phản ánh:</label>
              <div class="fw-semibold text-primary" id="mReportType">-</div>
            </div>
            <div class="col-md-6">
              <label class="form-label text-muted fs-12 mb-0">Thời gian gửi:</label>
              <div class="fw-medium text-dark" id="mReportTime">-</div>
            </div>
            <div class="col-md-12">
              <label class="form-label text-muted fs-12 mb-0">Người gửi:</label>
              <div class="p-2 bg-light rounded border fs-13" id="mReportSender">-</div>
            </div>
            <div class="col-md-12">
              <label class="form-label text-muted fs-12 mb-0">Tiêu đề:</label>
              <div class="fw-bold fs-15 text-dark" id="mReportSubject">-</div>
            </div>
            <div class="col-md-12">
              <label class="form-label text-muted fs-12 mb-0">Nội dung phản ánh:</label>
              <div class="p-3 bg-light rounded border fs-13 text-dark" id="mReportContent" style="white-space: pre-wrap; max-height: 200px; overflow-y: auto;">-</div>
            </div>
            <div class="col-md-12" id="mReportAttachmentWrap">
              <label class="form-label text-muted fs-12 mb-0">Tệp minh chứng đính kèm:</label>
              <div class="mt-1" id="mReportAttachmentContent"></div>
            </div>

            <hr class="my-2">

            {{-- Form cập nhật của Admin --}}
            <form id="formUpdateUserReport" class="col-12">
              <input type="hidden" id="mReportId" name="report_id">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label fw-semibold fs-13">Cập nhật trạng thái xử lý: <span class="text-danger">*</span></label>
                  <select class="form-select form-select-sm" id="mReportStatusSelect" name="status">
                    <option value="0">Chờ tiếp nhận</option>
                    <option value="1">Đang xử lý / Đang xác minh</option>
                    <option value="2">Đã giải quyết / Đã phản hồi</option>
                    <option value="3">Từ chối / Đóng yêu cầu</option>
                  </select>
                </div>
                <div class="col-md-6" id="mResolvedInfo">
                  <label class="form-label text-muted fs-12 mb-0">Người giải quyết:</label>
                  <div class="fs-13 text-success fw-medium" id="mResolverName">-</div>
                </div>
                <div class="col-md-12">
                  <label class="form-label fw-semibold fs-13">Ghi chú nội bộ của Quản trị viên:</label>
                  <textarea class="form-control fs-13" id="mAdminNotes" name="admin_notes" rows="3" placeholder="Nhập ghi chú xử lý, lý do đóng hoặc kết quả xác minh..."></textarea>
                </div>
              </div>
            </form>
          </div>
        </div>
        <div class="modal-footer bg-light py-2">
          <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Đóng</button>
          <button type="button" class="btn btn-sm btn-success px-3" id="btnSaveReportStatus">
            <i class="ti ti-device-floppy me-1"></i>Lưu trạng thái
          </button>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('customJs')
<script>
$(document).ready(function() {
  $('.btn-handle-report').on('click', function() {
    var id = $(this).data('id');
    $('#btnSaveReportStatus').prop('disabled', true);

    $.get('{{ url("admin/user-reports") }}/' + id, function(res) {
      if (res.status && res.data) {
        var d = res.data;
        $('#mReportId').val(d.id);
        $('#mReportType').text(d.type_text);
        $('#mReportTime').text(d.created_at);
        $('#mReportSubject').text(d.title);
        $('#mReportContent').text(d.content);
        
        var senderStr = d.reporter_name;
        if (d.reporter_email) senderStr += ' · ' + d.reporter_email;
        if (d.reporter_phone) senderStr += ' · ' + d.reporter_phone;
        $('#mReportSender').text(senderStr);

        if (d.attachment) {
          $('#mReportAttachmentWrap').show();
          $('#mReportAttachmentContent').html('<a href="' + d.attachment + '" target="_blank" class="btn btn-sm btn-outline-primary"><i class="ti ti-external-link me-1"></i>Mở tệp đính kèm (' + d.attachment_name + ')</a>');
        } else {
          $('#mReportAttachmentWrap').hide();
        }

        $('#mReportStatusSelect').val(d.status);
        $('#mAdminNotes').val(d.admin_notes || '');

        if (d.resolver_name) {
          $('#mResolvedInfo').show();
          $('#mResolverName').text(d.resolver_name + (d.resolved_at ? ' (' + d.resolved_at + ')' : ''));
        } else {
          $('#mResolvedInfo').hide();
        }

        $('#btnSaveReportStatus').prop('disabled', false);
        $('#modalHandleUserReport').modal('show');
      }
    });
  });

  $('#btnSaveReportStatus').on('click', function() {
    var id = $('#mReportId').val();
    var status = $('#mReportStatusSelect').val();
    var admin_notes = $('#mAdminNotes').val();
    var btn = $(this);
    btn.prop('disabled', true).html('<i class="ti ti-loader fa-spin me-1"></i>Đang lưu...');

    $.ajax({
      url: '{{ url("admin/user-reports") }}/' + id + '/status',
      type: 'POST',
      data: {
        _token: '{{ csrf_token() }}',
        status: status,
        admin_notes: admin_notes
      },
      success: function(res) {
        if (res.status) {
          alert('Cập nhật trạng thái thành công!');
          location.reload();
        } else {
          alert(res.message || 'Có lỗi xảy ra');
          btn.prop('disabled', false).html('<i class="ti ti-device-floppy me-1"></i>Lưu trạng thái');
        }
      },
      error: function() {
        alert('Không thể kết nối máy chủ.');
        btn.prop('disabled', false).html('<i class="ti ti-device-floppy me-1"></i>Lưu trạng thái');
      }
    });
  });
});
</script>
@endsection
