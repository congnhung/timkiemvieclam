@extends('front.layouts.app')

@section('main')
<style>
  .tw-mbti-wrap span { font-size: inherit; }
  .tw-mbti-wrap h1, .tw-mbti-wrap h2, .tw-mbti-wrap h3, .tw-mbti-wrap h4 { padding-bottom: 0; }
  .tw-mbti-wrap h2::after { display: none !important; }
  .mbti-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 28px;
    box-shadow: 0 6px 24px rgba(15, 23, 42, 0.05);
  }
  .mbti-opt {
    display: flex;
    align-items: center;
    gap: 14px;
    width: 100%;
    text-align: left;
    padding: 15px 18px;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    background: #fff;
    color: #1e293b;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.18s;
  }
  .mbti-opt:hover {
    border-color: #00b14f;
    background: #f0fdf4;
    transform: translateY(-1px);
  }
  .mbti-opt.selected {
    border-color: #00b14f;
    background: #ecfdf5;
    color: #065f46;
    font-weight: 700;
    box-shadow: 0 0 0 3px rgba(0, 177, 79, 0.12);
  }
  .mbti-opt-letter {
    width: 30px; height: 30px; border-radius: 50%;
    background: #f1f5f9; color: #475569;
    display: inline-flex; align-items: center; justify-content: center;
    font-weight: 800; font-size: 13px; flex-shrink: 0;
  }
  .mbti-opt.selected .mbti-opt-letter {
    background: #00b14f; color: #fff;
  }
  .mbti-badge-code {
    display: inline-block;
    font-size: 36px;
    font-weight: 900;
    letter-spacing: 3px;
    color: #00b14f;
    background: #ecfdf5;
    border: 2px solid #86efac;
    padding: 6px 22px;
    border-radius: 14px;
  }
</style>

<section class="tw-section tw-section-alt tw-mbti-wrap" style="padding-top: var(--sp-6); padding-bottom: 60px;">
  <div class="container" style="max-width: 980px;">
    <nav aria-label="breadcrumb" class="mb-3">
      <ol class="breadcrumb mb-0" style="font-size: 13px;">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Trang chủ</a></li>
        <li class="breadcrumb-item active text-dark fw-medium">Trắc nghiệm nghề nghiệp MBTI</li>
      </ol>
    </nav>

    {{-- Hero Banner --}}
    <div class="mbti-card mb-4" style="background: linear-gradient(135deg, #0f172a 0%, #065f46 100%); color: #fff; border: none;">
      <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div>
          <span class="badge rounded-pill mb-2" style="background: rgba(74, 222, 128, 0.2); color: #86efac; font-size: 11.5px; padding: 5px 12px;">
            <i class="fa fa-compass me-1"></i> Công cụ định hướng nghề nghiệp TopWork
          </span>
          <h1 class="fw-bold mb-1 text-white" style="font-size: 24px;">Trắc nghiệm tính cách nghề nghiệp MBTI</h1>
          <p class="mb-0" style="font-size: 13.5px; color: #cbd5e1; max-width: 600px;">
            Hoàn thành 16 câu hỏi nhanh (2 phút) để khám phá 1 trong 16 nhóm tính cách MBTI, thế mạnh bản thân và nhận gợi ý việc làm phù hợp ngay trên TopWork.
          </p>
        </div>
        @if ($latestResult)
          <div class="p-3 rounded-3 text-center flex-shrink-0" style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); min-width: 210px;">
            <div style="font-size: 11px; color: #cbd5e1;">Kết quả gần nhất của bạn</div>
            <div class="fw-bold" style="font-size: 24px; color: #4ade80; letter-spacing: 2px;">{{ $latestResult->mbti_type }}</div>
            <div style="font-size: 12px; color: #f8fafc;">{{ $latestResult->personality_name }}</div>
            <button type="button" class="btn btn-sm btn-light rounded-pill mt-2 px-3 fw-semibold" style="font-size:11.5px;"
              onclick="showSavedResult('{{ $latestResult->mbti_type }}', @json($latestResult->scores_json ?? []))">
              Xem lại kết quả
            </button>
          </div>
        @endif
      </div>
    </div>

    {{-- Quiz Stage --}}
    <div class="mbti-card" id="mbtiQuizCard">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="fw-bold text-dark" style="font-size: 13.5px;" id="mbtiStepText">Câu hỏi 1 / 16</span>
        <span class="badge rounded-pill" style="background:#ecfdf5; color:#047857; font-size:12px;" id="mbtiPctText">6%</span>
      </div>
      <div class="progress mb-4" style="height: 8px; border-radius: 99px; background: #e2e8f0;">
        <div class="progress-bar" id="mbtiProgressBar" style="width: 6%; background: #00b14f; transition: width 0.25s;"></div>
      </div>

      <h3 class="fw-bold text-dark mb-4" id="mbtiQuestionText" style="font-size: 18px; line-height: 1.5;"></h3>

      <div class="d-flex flex-column gap-3 mb-4" id="mbtiOptionsWrap"></div>

      <div class="d-flex justify-content-between align-items-center pt-3 border-top">
        <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold" id="btnPrevQ" onclick="prevQuestion()" disabled style="font-size:13px;">
          <i class="fa fa-arrow-left me-1"></i> Câu trước
        </button>
        <button type="button" class="btn btn-success rounded-pill px-4 fw-semibold" id="btnNextQ" onclick="nextQuestion()" disabled style="background:#00b14f; border-color:#00b14f; font-size:13px;">
          Câu tiếp theo <i class="fa fa-arrow-right ms-1"></i>
        </button>
      </div>
    </div>

    {{-- Result Stage --}}
    <div id="mbtiResultSection" class="d-none">
      <div class="mbti-card mb-4">
        <div class="row g-4 align-items-center">
          <div class="col-md-5 text-center border-end">
            <div class="text-muted small mb-2">Nhóm tính cách MBTI của bạn là</div>
            <div class="mbti-badge-code mb-2" id="resCode">INTJ</div>
            <h4 class="fw-bold text-dark mb-1" id="resName" style="font-size: 19px;">Nhà Chiến Lược</h4>
            <p class="text-muted small mb-3" id="resDesc"></p>
            <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold" onclick="restartMbti()">
              <i class="fa fa-refresh me-1"></i> Làm lại trắc nghiệm
            </button>
          </div>
          <div class="col-md-7">
            <h6 class="fw-bold text-dark mb-3" style="font-size: 14.5px;">Biểu đồ 4 xu hướng tính cách</h6>
            <div id="resAxesBars" class="d-flex flex-column gap-3 mb-3"></div>
            <div class="p-3 rounded-3" style="background:#f0fdf4; border:1px solid #bbf7d0;">
              <div class="fw-bold text-success mb-1" id="resCareersLabel" style="font-size: 13px;"><i class="fa fa-star me-1"></i> Ngành nghề phù hợp nhất:</div>
              <div id="resCareersTags" class="d-flex flex-wrap gap-1.5" style="gap:6px;"></div>
            </div>
          </div>
        </div>
      </div>

      {{-- Personalized AI Career Analysis Card --}}
      <div class="mbti-card mb-4" style="background: linear-gradient(135deg, #f0fdf4 0%, #f0f9ff 100%); border-color: #bbf7d0;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom">
          <div class="d-flex align-items-center gap-2">
            <span class="d-inline-flex align-items-center justify-content-center rounded-circle text-white" style="width: 34px; height: 34px; background: #00b14f;">
              <i class="fa fa-magic"></i>
            </span>
            <div>
              <h5 class="fw-bold text-dark mb-0" style="font-size: 15.5px;">Phân tích hướng nghiệp cá nhân hóa bằng AI</h5>
              <div class="text-muted" style="font-size: 12px;">Kết hợp 4 trục điểm MBTI, kỹ năng CV của bạn và danh mục ngành nghề đang tuyển</div>
            </div>
          </div>
          <span id="resAiSourceBadge" class="badge rounded-pill" style="background: #dcfce7; color: #047857; font-size: 11.5px; padding: 5px 12px;">
            Đang phân tích...
          </span>
        </div>
        <div id="resAiAnalysisBox" class="text-dark" style="font-size: 13.8px; line-height: 1.7; white-space: pre-line;">
          <div class="d-flex align-items-center gap-2 text-muted py-2">
            <span class="spinner-border spinner-border-sm text-success"></span>
            <span>Google Gemini AI đang phân tích hồ sơ tính cách và định hướng nghề nghiệp thực tế cho bạn...</span>
          </div>
        </div>
      </div>

      {{-- Matched Real Jobs --}}
      <div class="mbti-card">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom">
          <div>
            <h5 class="fw-bold text-dark mb-0" style="font-size: 16.5px;">
              <i class="fa fa-briefcase text-success me-1"></i> Việc làm gợi ý cho nhóm <span id="resCodeJobs" class="text-success"></span>
            </h5>
            <div class="text-muted" id="resJobsSubtitle" style="font-size: 12.5px;">Đang lọc tự động từ toàn bộ danh sách tin tuyển dụng đang mở trên hệ thống...</div>
          </div>
          <a href="{{ route('jobs') }}" id="resViewAllJobsBtn" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold" style="font-size:12px;">
            Xem tất cả việc làm &rarr;
          </a>
        </div>
        <div class="row g-3" id="resMatchedJobs">
          <div class="col-12 text-center py-4 text-muted">Đang tìm việc làm phù hợp...</div>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
const DB_QUESTIONS = @json($dbQuestions ?? []);
const DEFAULT_QUESTIONS = [
  // E vs I (4)
  { axis: 'EI', q: 'Sau một tuần làm việc hoặc học tập căng thẳng, bạn nạp lại năng lượng bằng cách nào?', a: { v: 'E', t: 'Gặp gỡ bạn bè, đi cà phê, tham gia hoạt động tập thể sôi nổi.' }, b: { v: 'I', t: 'Ở một mình, đọc sách, nghe nhạc hoặc làm điều mình thích trong không gian yên tĩnh.' } },
  { axis: 'EI', q: 'Trong các buổi họp nhóm hay thuyết trình dự án, bạn thường:', a: { v: 'E', t: 'Chủ động phát biểu ý kiến đầu tiên, thích trao đổi qua lại liên tục.' }, b: { v: 'I', t: 'Lắng nghe, suy ngẫm kỹ lưỡng rồi mới trình bày quan điểm chốt lại.' } },
  { axis: 'EI', q: 'Khi bước vào một môi trường công ty mới, bạn sẽ:', a: { v: 'E', t: 'Nhanh chóng làm quen, bắt chuyện với nhiều đồng nghiệp ở các phòng ban khác.' }, b: { v: 'I', t: 'Quan sát trước và ưu tiên xây dựng mối quan hệ sâu sắc với vài đồng nghiệp gần gũi.' } },
  { axis: 'EI', q: 'Môi trường làm việc lý tưởng giúp bạn đạt hiệu suất cao nhất là:', a: { v: 'E', t: 'Năng động, nhiều tương tác khách hàng / đối tác và thảo luận nhóm.' }, b: { v: 'I', t: 'Tập trung chuyên sâu, ít bị gián đoạn để nghiên cứu và giải quyết bài toán độc lập.' } },

  // S vs N (4)
  { axis: 'SN', q: 'Khi tiếp nhận một công việc hay dự án mới, bạn chú trọng điều gì trước tiên?', a: { v: 'S', t: 'Số liệu thực tế, quy trình cụ thể, các bước triển khai rõ ràng từng phần.' }, b: { v: 'N', t: 'Bức tranh tổng thể, tầm nhìn dài hạn và các ý tưởng đột phá mới mẻ.' } },
  { axis: 'SN', q: 'Bạn tin tưởng loại thông tin nào hơn khi ra quyết định công việc?', a: { v: 'S', t: 'Kinh nghiệm thực tiễn đã được kiểm chứng và bằng chứng đo lường được.' }, b: { v: 'N', t: 'Trực giác, xu hướng tương lai và các khả năng tiềm ẩn chưa ai khai phá.' } },
  { axis: 'SN', q: 'Khi học một kỹ năng mới, bạn thấy dễ tiếp thu hơn khi:', a: { v: 'S', t: 'Thực hành ngay theo hướng dẫn từng bước và ví dụ thực tế.' }, b: { v: 'N', t: 'Hiểu bản chất lý thuyết, nguyên lý cốt lõi rồi tự sáng tạo cách áp dụng.' } },
  { axis: 'SN', q: 'Trong công việc hàng ngày, bạn thường được đồng nghiệp khen là người:', a: { v: 'S', t: 'Cẩn thận, chỉn chu, bám sát chi tiết và ít khi sai sót.' }, b: { v: 'N', t: 'Sáng tạo, nhiều ý tưởng mới và giỏi kết nối các vấn đề phức tạp.' } },

  // T vs F (4)
  { axis: 'TF', q: 'Khi nhóm xảy ra bất đồng quan điểm về phương án làm việc, bạn ưu tiên:', a: { v: 'T', t: 'Phân tích logic, chi phí – lợi ích và chọn phương án tối ưu nhất bất kể ai đề xuất.' }, b: { v: 'F', t: 'Lắng nghe cảm xúc của mọi người để giữ hòa khí và tìm điểm dung hòa tốt nhất.' } },
  { axis: 'TF', q: 'Bạn thích nhận phản hồi (feedback) từ sếp theo kiểu nào?', a: { v: 'T', t: 'Thẳng thắn, chỉ rõ điểm sai và số liệu cần cải thiện ngay.' }, b: { v: 'F', t: 'Khéo léo, ghi nhận nỗ lực trước rồi góp ý nhẹ nhàng mang tính động viên.' } },
  { axis: 'TF', q: 'Điều gì khiến bạn tự hào nhất khi hoàn thành một dự án?', a: { v: 'T', t: 'Giải quyết trọn vẹn bài toán khó và vượt chỉ tiêu KPI đề ra.' }, b: { v: 'F', t: 'Mang lại giá trị tích cực cho khách hàng và gắn kết cả tập thể.' } },
  { axis: 'TF', q: 'Khi đánh giá một cơ hội nghề nghiệp, yếu tố quyết định với bạn là:', a: { v: 'T', t: 'Mức lương thưởng minh bạch, lộ trình thăng tiến và bài toán chuyên môn xứng tầm.' }, b: { v: 'F', t: 'Văn hóa doanh nghiệp tử tế, đồng nghiệp thân thiện và công việc có ý nghĩa xã hội.' } },

  // J vs P (4)
  { axis: 'JP', q: 'Phong cách quản lý deadline và lịch trình của bạn là:', a: { v: 'J', t: 'Lập kế hoạch chi tiết từ sớm và cố gắng hoàn thành trước hạn để yên tâm.' }, b: { v: 'P', t: 'Linh hoạt điều chỉnh theo tình huống và thường bùng nổ năng lượng sát deadline.' } },
  { axis: 'JP', q: 'Khi kế hoạch công việc đột ngột thay đổi vào phút chót, bạn cảm thấy:', a: { v: 'J', t: 'Khá khó chịu vì phá vỡ lịch trình đã sắp xếp khoa học từ trước.' }, b: { v: 'P', t: 'Thoải mái ứng biến, coi đó là thử thách thú vị để tìm hướng đi mới.' } },
  { axis: 'JP', q: 'Không gian làm việc / bàn máy tính của bạn thường trông như thế nào?', a: { v: 'J', t: 'Ngăn nắp, thư mục phân loại rõ ràng, có danh sách to-do list mỗi ngày.' }, b: { v: 'P', t: 'Hơi ngẫu hứng nhưng bạn vẫn biết chính xác thứ mình cần nằm ở đâu.' } },
  { axis: 'JP', q: 'Bạn thích mô tả công việc (JD) có tính chất như thế nào?', a: { v: 'J', t: 'Rõ ràng mục tiêu, tiêu chuẩn đánh giá cụ thể và quy trình bài bản.' }, b: { v: 'P', t: 'Đa dạng nhiệm vụ, tự do sáng tạo và không bị gò bó khuôn mẫu.' } }
];

const MBTI_QUESTIONS = (Array.isArray(DB_QUESTIONS) && DB_QUESTIONS.length > 0) ? DB_QUESTIONS : DEFAULT_QUESTIONS;

const MBTI_PROFILES = {
  INTJ: { name: 'Nhà Chiến Lược (Architect)', desc: 'Tư duy hệ thống sắc bén, độc lập, giỏi lập kế hoạch dài hạn và giải quyết vấn đề phức tạp.', careers: ['Lập trình viên Backend / Fullstack', 'Kiến trúc sư Hệ thống', 'Phân tích Dữ liệu (Data Analyst)', 'Quản lý Sản phẩm (PM)'], keywords: ['Lập trình', 'Developer', 'IT', 'Data', 'Kỹ sư'] },
  INTP: { name: 'Nhà Tư Duy (Logician)', desc: 'Yêu thích khám phá tri thức, phân tích logic chuyên sâu và sáng tạo giải pháp công nghệ mới.', careers: ['Kỹ sư AI / Machine Learning', 'Lập trình viên Phần mềm', 'Nghiên cứu & Phát triển (R&D)', 'Kiểm thử phần mềm (QA)'], keywords: ['Lập trình', 'PHP', 'Laravel', 'IT', 'AI', 'React'] },
  ENTJ: { name: 'Nhà Điều Hành (Commander)', desc: 'Quyết đoán, tầm nhìn lãnh đạo mạnh mẽ, giỏi tổ chức đội nhóm và chinh phục mục tiêu lớn.', careers: ['Trưởng nhóm Kinh doanh', 'Quản lý Dự án (Project Manager)', 'Phát triển Kinh doanh (BD)', 'Giám đốc Điều hành'], keywords: ['Trưởng nhóm', 'Quản lý', 'Kinh doanh', 'Leader', 'Manager'] },
  ENTP: { name: 'Người Tranh Biện (Debater)', desc: 'Thông minh, hoạt ngôn, thích thử thách tư duy cũ và cực nhạy bén với cơ hội thị trường.', careers: ['Digital Marketing', 'Tư vấn Giải pháp B2B', 'Product Owner', 'Khởi nghiệp & Đổi mới'], keywords: ['Marketing', 'Kinh doanh', 'Sales', 'B2B', 'Product'] },
  INFJ: { name: 'Người Che Chở (Advocate)', desc: 'Sâu sắc, thấu cảm và có tầm nhìn nhân văn, giỏi định hướng con người và xây dựng nội dung giá trị.', careers: ['Chuyên viên Nhân sự (HR)', 'Content Creator / Copywriter', 'Thiết kế UI/UX', 'Đào tạo & Phát triển (L&D)'], keywords: ['Nhân sự', 'HR', 'Marketing', 'Content', 'Design'] },
  INFP: { name: 'Người Hòa Giải (Mediator)', desc: 'Giàu trí tưởng tượng, tinh tế về thẩm mỹ và luôn tìm kiếm công việc mang lại ý nghĩa tích cực.', careers: ['UI/UX Designer', 'Thiết kế Đồ họa', 'Content Marketing', 'Chăm sóc Khách hàng'], keywords: ['Thiết kế', 'Design', 'Content', 'Marketing', 'UI/UX'] },
  ENFJ: { name: 'Người Chỉ Dẫn (Protagonist)', desc: 'Lôi cuốn, truyền cảm hứng mạnh mẽ, giỏi kết nối con người và dẫn dắt đội ngũ.', careers: ['Trưởng phòng Nhân sự / Tuyển dụng', 'Quản lý Thương hiệu / PR', 'Đào tạo & Giảng dạy', 'Chăm sóc Khách hàng VIP'], keywords: ['Nhân sự', 'Tuyển dụng', 'Marketing', 'Kinh doanh', 'Quản lý'] },
  ENFP: { name: 'Người Truyền Cảm Hứng (Campaigner)', desc: 'Nhiệt huyết, sáng tạo bùng nổ, giao tiếp tự nhiên và lan tỏa năng lượng tích cực.', careers: ['Social Media / Brand Marketing', 'Tổ chức Sự kiện', 'Kinh doanh Sáng tạo', 'PR & Truyền thông'], keywords: ['Marketing', 'Truyền thông', 'Content', 'Sales', 'Kinh doanh'] },
  ISTJ: { name: 'Người Trách Nhiệm (Logistician)', desc: 'Cẩn trọng, trung thực, tuân thủ chuẩn mực và đáng tin cậy tuyệt đối với số liệu & quy trình.', careers: ['Kế toán Tổng hợp / Thuế', 'Kiểm toán & Tài chính', 'Quản trị Hệ thống / Vận hành', 'Pháp chế Doanh nghiệp'], keywords: ['Kế toán', 'Tài chính', 'Kiểm toán', 'Hành chính'] },
  ISFJ: { name: 'Người Nuôi Dưỡng (Defender)', desc: 'Tận tâm, chu đáo, ghi nhớ chi tiết tốt và luôn hỗ trợ đồng nghiệp, khách hàng hết mình.', careers: ['Hành chính Nhân sự (C&B)', 'Kế toán Nội bộ', 'Chăm sóc Khách hàng', 'Điều phối Dự án'], keywords: ['Kế toán', 'Nhân sự', 'Hành chính', 'Chăm sóc'] },
  ESTJ: { name: 'Người Giám Hộ (Executive)', desc: 'Thực tế, tổ chức kỷ luật cao, giỏi điều phối nguồn lực và đảm bảo tiến độ công việc.', careers: ['Quản lý Vận hành', 'Trưởng phòng Kinh doanh', 'Tài chính Ngân hàng', 'Quản lý Chuỗi cung ứng'], keywords: ['Quản lý', 'Kinh doanh', 'Kế toán', 'Trưởng nhóm'] },
  ESFJ: { name: 'Người Quan Tâm (Consul)', desc: 'Hòa đồng, tinh tế trong giao tiếp và cực giỏi tạo dựng trải nghiệm khách hàng xuất sắc.', careers: ['Chuyên viên Tuyển dụng (HR)', 'Tư vấn Bán hàng / Account', 'Quan hệ Khách hàng Ngân hàng', 'Quản lý Dịch vụ'], keywords: ['Kinh doanh', 'Sales', 'Nhân sự', 'Tư vấn'] },
  ISTP: { name: 'Nhà Kỹ Thuật (Virtuoso)', desc: 'Thực tế, bình tĩnh xử lý sự cố nhanh và yêu thích làm chủ công cụ, kỹ thuật chuyên sâu.', careers: ['Lập trình viên Hệ thống / DevOps', 'Kỹ sư Phần mềm / Mobile', 'Kỹ sư Cơ khí / Điện tử', 'An ninh Mạng'], keywords: ['Lập trình', 'Developer', 'Kỹ sư', 'IT', 'Fullstack'] },
  ISFP: { name: 'Nghệ Sĩ (Adventurer)', desc: 'Nhạy bén với cái đẹp, linh hoạt và tạo ra những sản phẩm trực quan tinh tế.', careers: ['Thiết kế Đồ họa / UI Designer', 'Dựng phim / Media Editor', 'Marketing Sáng tạo', 'Nhiếp ảnh & Thời trang'], keywords: ['Thiết kế', 'Design', 'Marketing', 'Media', 'Content'] },
  ESTP: { name: 'Người Thực Thi (Entrepreneur)', desc: 'Năng động, nhạy bén thực tế, giỏi đàm phán chốt deal và xoay xở cực nhanh trong tình huống nóng.', careers: ['Chuyên viên Kinh doanh B2B / BĐS', 'Business Development', 'Quản lý Sự kiện', 'Trade Marketing'], keywords: ['Kinh doanh', 'Sales', 'B2B', 'Marketing'] },
  ESFP: { name: 'Người Trình Diễn (Entertainer)', desc: 'Hoạt bát, thu hút đám đông và biến mọi tương tác khách hàng thành trải nghiệm đáng nhớ.', careers: ['Sales & Tư vấn Khách hàng', 'PR / Livestream / KOL Manager', 'Du lịch & Khách sạn', 'Tổ chức Sự kiện'], keywords: ['Sales', 'Kinh doanh', 'Marketing', 'Tư vấn'] }
};

let currentIdx = 0;
let answers = {};

function renderQuestion() {
  const item = MBTI_QUESTIONS[currentIdx];
  const total = MBTI_QUESTIONS.length;
  const pct = Math.round(((currentIdx + 1) / total) * 100);

  document.getElementById('mbtiStepText').textContent = `Câu hỏi ${currentIdx + 1} / ${total}`;
  document.getElementById('mbtiPctText').textContent = `${pct}%`;
  document.getElementById('mbtiProgressBar').style.width = `${pct}%`;
  document.getElementById('mbtiQuestionText').textContent = item.q;

  const picked = answers[currentIdx] || null;
  document.getElementById('mbtiOptionsWrap').innerHTML = `
    <button type="button" class="mbti-opt ${picked === item.a.v ? 'selected' : ''}" onclick="pickAnswer('${item.a.v}')">
      <span class="mbti-opt-letter">A</span>
      <span>${item.a.t}</span>
    </button>
    <button type="button" class="mbti-opt ${picked === item.b.v ? 'selected' : ''}" onclick="pickAnswer('${item.b.v}')">
      <span class="mbti-opt-letter">B</span>
      <span>${item.b.t}</span>
    </button>
  `;

  document.getElementById('btnPrevQ').disabled = (currentIdx === 0);
  const nextBtn = document.getElementById('btnNextQ');
  nextBtn.disabled = !picked;
  nextBtn.innerHTML = (currentIdx === total - 1)
    ? '<i class="fa fa-check-circle me-1"></i> Xem kết quả MBTI'
    : 'Câu tiếp theo <i class="fa fa-arrow-right ms-1"></i>';
}

function pickAnswer(val) {
  answers[currentIdx] = val;
  renderQuestion();
  setTimeout(() => {
    if (currentIdx < MBTI_QUESTIONS.length - 1) {
      currentIdx++;
      renderQuestion();
    }
  }, 180);
}

function prevQuestion() {
  if (currentIdx > 0) { currentIdx--; renderQuestion(); }
}

function nextQuestion() {
  if (!answers[currentIdx]) return;
  if (currentIdx < MBTI_QUESTIONS.length - 1) {
    currentIdx++;
    renderQuestion();
  } else {
    finishMbti();
  }
}

function finishMbti() {
  const counts = { E:0, I:0, S:0, N:0, T:0, F:0, J:0, P:0 };
  Object.values(answers).forEach(v => { if (counts[v] !== undefined) counts[v]++; });

  const code = (counts.E >= counts.I ? 'E' : 'I')
    + (counts.S >= counts.N ? 'S' : 'N')
    + (counts.T >= counts.F ? 'T' : 'F')
    + (counts.J >= counts.P ? 'J' : 'P');

  const totalEI = (counts.E + counts.I) || 1;
  const totalSN = (counts.S + counts.N) || 1;
  const totalTF = (counts.T + counts.F) || 1;
  const totalJP = (counts.J + counts.P) || 1;

  const pctE = Math.round((counts.E / totalEI) * 100);
  const pctS = Math.round((counts.S / totalSN) * 100);
  const pctT = Math.round((counts.T / totalTF) * 100);
  const pctJ = Math.round((counts.J / totalJP) * 100);

  const scores = {
    E: pctE,
    I: 100 - pctE,
    S: pctS,
    N: 100 - pctS,
    T: pctT,
    F: 100 - pctT,
    J: pctJ,
    P: 100 - pctJ
  };

  showResultUI(code, scores, true);
}

function showSavedResult(code, scores) {
  const safeScores = (scores && scores.E !== undefined)
    ? scores
    : { E: 50, I: 50, S: 50, N: 50, T: 50, F: 50, J: 50, P: 50 };
  showResultUI(code, safeScores, false);
}

function escapeHtml(str) {
  return String(str ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
}

function showResultUI(code, scores, shouldSave) {
  const prof = MBTI_PROFILES[code] || MBTI_PROFILES.INTJ;

  document.getElementById('mbtiQuizCard').classList.add('d-none');
  document.getElementById('mbtiResultSection').classList.remove('d-none');

  document.getElementById('resCode').textContent = code;
  document.getElementById('resCodeJobs').textContent = code;
  document.getElementById('resName').textContent = prof.name;
  document.getElementById('resDesc').textContent = prof.desc;

  const axes = [
    { left: 'Hướng ngoại (E)', right: 'Hướng nội (I)', lv: scores.E ?? 50, rv: scores.I ?? 50, color: '#00b14f' },
    { left: 'Thực tế (S)', right: 'Trực giác (N)', lv: scores.S ?? 50, rv: scores.N ?? 50, color: '#0284c7' },
    { left: 'Lý trí (T)', right: 'Cảm xúc (F)', lv: scores.T ?? 50, rv: scores.F ?? 50, color: '#7c3aed' },
    { left: 'Nguyên tắc (J)', right: 'Linh hoạt (P)', lv: scores.J ?? 50, rv: scores.P ?? 50, color: '#ea580c' }
  ];

  document.getElementById('resAxesBars').innerHTML = axes.map(ax => `
    <div>
      <div class="d-flex justify-content-between small fw-semibold mb-1">
        <span>${ax.left} (${ax.lv}%)</span>
        <span>${ax.right} (${ax.rv}%)</span>
      </div>
      <div style="height: 8px; background: #e2e8f0; border-radius: 99px; overflow: hidden;">
        <div style="width: ${ax.lv}%; height: 100%; background: ${ax.color};"></div>
      </div>
    </div>
  `).join('');

  const careersLabel = document.getElementById('resCareersLabel');
  if (careersLabel) careersLabel.innerHTML = '<i class="fa fa-star me-1"></i> Ngành nghề phù hợp nhất:';
  document.getElementById('resCareersTags').innerHTML = prof.careers.map(c =>
    `<span class="badge bg-white text-dark border fw-semibold" style="font-size:12px; padding:6px 10px;">${escapeHtml(c)}</span>`
  ).join('');

  // Reset AI analysis & matched jobs loading states
  const aiBox = document.getElementById('resAiAnalysisBox');
  const aiBadge = document.getElementById('resAiSourceBadge');
  const jobsSub = document.getElementById('resJobsSubtitle');
  const viewAllBtn = document.getElementById('resViewAllJobsBtn');
  const wrap = document.getElementById('resMatchedJobs');

  if (aiBadge) aiBadge.textContent = 'Đang phân tích...';
  if (aiBox) {
    aiBox.innerHTML = '<div class="d-flex align-items-center gap-2 text-muted py-2"><span class="spinner-border spinner-border-sm text-success"></span><span>Google Gemini AI đang phân tích hồ sơ tính cách và đối chiếu danh mục ngành nghề thực tế...</span></div>';
  }
  if (jobsSub) jobsSub.textContent = 'Đang lọc tự động từ toàn bộ danh sách tin tuyển dụng đang mở trên hệ thống...';
  if (viewAllBtn) {
    viewAllBtn.href = '{{ route('jobs') }}';
    viewAllBtn.innerHTML = 'Xem tất cả việc làm &rarr;';
  }
  if (wrap) {
    wrap.innerHTML = '<div class="col-12 text-center py-4 text-muted"><span class="spinner-border spinner-border-sm text-success me-2"></span>Đang tìm việc làm phù hợp...</div>';
  }

  // Fetch dynamic AI career matching + ranked real jobs (and persist result when taking new test)
  fetch('{{ route('tools.mbtiSubmit') }}', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': '{{ csrf_token() }}',
      'Accept': 'application/json'
    },
    body: JSON.stringify({
      mbti_type: code,
      personality_name: prof.name,
      scores: scores,
      careers: prof.careers,
      keywords: prof.keywords,
      save: !!shouldSave
    })
  })
  .then(r => r.json())
  .then(res => {
    // Cập nhật thẻ ngành nghề thật từ bảng `careers` do AI đề xuất (bấm được sang trang lọc việc làm)
    if (Array.isArray(res.matched_careers) && res.matched_careers.length > 0) {
      if (careersLabel) {
        careersLabel.innerHTML = '<i class="fa fa-star me-1"></i> Nhóm ngành nghề phù hợp trên hệ thống (bấm để xem việc):';
      }
      document.getElementById('resCareersTags').innerHTML = res.matched_careers.map(c => {
        const countTag = (typeof c.jobs_count === 'number' && c.jobs_count > 0)
          ? ` <span style="color:#047857; font-weight:700;">(${c.jobs_count} tin)</span>`
          : '';
        return `<a href="${escapeHtml(c.url)}" class="badge bg-white text-dark border fw-semibold text-decoration-none" style="font-size:12px; padding:6px 11px; border-color:#86efac !important;">${escapeHtml(c.name)}${countTag}</a>`;
      }).join('');
    }

    if (aiBox && res.ai_analysis) {
      aiBox.textContent = res.ai_analysis;
    }
    if (aiBadge) {
      aiBadge.textContent = (res.ai_source === 'gemini')
        ? 'Google Gemini AI'
        : 'AI Định hướng nghề nghiệp';
    }

    const totalMatched = Number(res.total_matched_jobs || 0);
    const shownCount = (res.jobs && res.jobs.length) ? res.jobs.length : 0;

    if (jobsSub) {
      if (totalMatched > 0) {
        const rankNote = res.has_cv ? ', đã xếp hạng theo độ khớp CV của bạn' : '';
        jobsSub.textContent = `Tìm thấy ${totalMatched} việc làm phù hợp trên toàn hệ thống (hiển thị ${shownCount} tin ưu tiên hàng đầu${rankNote})`;
      } else {
        jobsSub.textContent = 'Gợi ý các tin tuyển dụng mới nổi bật đang mở trên hệ thống';
      }
    }

    if (viewAllBtn) {
      viewAllBtn.href = res.view_all_url || '{{ route('jobs') }}';
      viewAllBtn.innerHTML = totalMatched > 0
        ? `Xem tất cả ${totalMatched} việc làm phù hợp &rarr;`
        : 'Xem tất cả việc làm &rarr;';
    }

    if (res.status && res.jobs && res.jobs.length) {
      wrap.innerHTML = res.jobs.map(j => {
        let matchBadge = '';
        if (j.match_score !== null && j.match_score !== undefined) {
          const sc = Number(j.match_score);
          const style = sc >= 75
            ? 'background:#dcfce7; color:#047857; border:1px solid #86efac;'
            : (sc >= 55 ? 'background:#e0f2fe; color:#0369a1; border:1px solid #bae6fd;' : 'background:#f1f5f9; color:#475569; border:1px solid #cbd5e1;');
          matchBadge = `<span class="badge rounded-pill flex-shrink-0" style="${style} font-size:11px; padding:4px 9px; font-weight:700;">Khớp CV: ${sc}%</span>`;
        }
        const careerBadge = j.career_name
          ? `<span class="badge" style="background:#eef2ff; color:#3730a3; font-size:11px;">${escapeHtml(j.career_name)}</span>`
          : '';
        const expiredBadge = j.is_expired
          ? `<span class="badge" style="background:#fee2e2; color:#b91c1c; font-size:11px;">Đã hết hạn</span>`
          : '';

        return `
        <div class="col-md-6">
          <div class="p-3 rounded-3 border h-100 d-flex flex-column justify-content-between" style="background:#f8fafc;">
            <div>
              <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                <a href="${escapeHtml(j.url)}" class="fw-bold text-dark text-decoration-none" style="font-size:14.5px; line-height:1.35;">${escapeHtml(j.title)}</a>
                ${matchBadge}
              </div>
              <div class="text-muted small mb-2">${escapeHtml(j.company_name)}</div>
              <div class="d-flex flex-wrap gap-1.5 mb-2" style="gap:6px;">
                <span class="badge" style="background:#fef3c7; color:#92400e; font-size:11px;">${escapeHtml(j.salary)}</span>
                <span class="badge bg-white text-secondary border" style="font-size:11px;">${escapeHtml(j.province)}</span>
                <span class="badge" style="background:#ecfdf5; color:#047857; font-size:11px;">${escapeHtml(j.job_type)}</span>
                ${careerBadge}
                ${expiredBadge}
              </div>
            </div>
            <a href="${escapeHtml(j.url)}" class="btn btn-sm btn-success rounded-pill fw-semibold align-self-start px-3" style="background:#00b14f; border-color:#00b14f; font-size:12px;">
              Xem chi tiết &amp; Ứng tuyển &rarr;
            </a>
          </div>
        </div>`;
      }).join('');
    } else {
      wrap.innerHTML = '<div class="col-12 text-center text-muted py-3">Hiện chưa có việc làm khớp hoàn toàn, bạn hãy khám phá thêm tại trang Việc làm!</div>';
    }
    if (shouldSave && res.saved && typeof toastr !== 'undefined') {
      toastr.success('Đã lưu kết quả MBTI (' + code + ') vào hồ sơ của bạn!');
    }
  })
  .catch(() => {
    if (aiBox) aiBox.textContent = 'Không thể kết nối máy chủ phân tích ngay lúc này. Bạn vui lòng thử lại sau giây lát.';
    if (aiBadge) aiBadge.textContent = 'Tạm gián đoạn';
    if (wrap) wrap.innerHTML = '<div class="col-12 text-center text-muted py-3">Không tải được danh sách việc làm gợi ý. Hãy thử làm mới trang.</div>';
  });
}

function restartMbti() {
  currentIdx = 0;
  answers = {};
  document.getElementById('mbtiResultSection').classList.add('d-none');
  document.getElementById('mbtiQuizCard').classList.remove('d-none');
  renderQuestion();
}

renderQuestion();
</script>
@endsection
