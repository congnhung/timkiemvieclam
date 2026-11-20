<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đăng ký - TopWork - Việc làm hàng đầu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/user/css/toastr.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/user/css/registration_style.css') }}?v={{ time() }}">
</head>

<body>
    <div class="form-wrapper">
        <main class="form-side">
            {{-- Logo TopWork chuẩn nhận diện, cố định góc trái sắc nét --}}
            <a href="{{ route('home') }}" title="Trang chủ TopWork">
                <img src="{{ asset('assets/user/images/logo_web.jpg') }}" alt="TopWork Logo" class="logo">
            </a>

            {{-- 1. Form Đăng ký tài khoản --}}
            <div id="formSection" style="width: 100%; max-width: 26rem;">
                <div class="form-welcome-row">
                    <h1 id="formHeading">Đăng ký</h1>
                </div>

                {{-- Chọn vai trò: Người tìm việc / Nhà tuyển dụng --}}
                <div class="role-selector">
                    <button type="button" class="role-tab-btn active" data-role="user" id="tabUser">
                        Người tìm việc
                    </button>
                    <button type="button" class="role-tab-btn" data-role="employer" id="tabEmployer">
                        Nhà tuyển dụng
                    </button>
                </div>

                <form class="my-form" name="registrationForm" id="registrationForm" autocomplete="off">
                    @csrf
                    <input type="hidden" name="role" id="roleInput" value="user">

                    {{-- Trường riêng cho Nhà tuyển dụng --}}
                    <div id="employerFields" style="display: none; display: flex; flex-direction: column; gap: 1.15rem;">
                        <div class="text-field">
                            <label for="company_name">Tên công ty / Doanh nghiệp <span style="color: red">*</span></label>
                            <input type="text" 
                                   name="company_name" 
                                   id="company_name" 
                                   placeholder="Ví dụ: Công ty Cổ phần Công nghệ FPT">
                            <p class="invalid-feedback"></p>
                        </div>

                        <div class="text-field">
                            <label for="mobile">Số điện thoại liên hệ <span style="color: red">*</span></label>
                            <input type="text" 
                                   name="mobile" 
                                   id="mobile" 
                                   placeholder="Ví dụ: 0912345678">
                            <p class="invalid-feedback"></p>
                        </div>

                        <div class="text-field">
                            <label for="location_detail">Địa chỉ trụ sở công ty <span style="color: red">*</span></label>
                            <input type="text" 
                                   name="location_detail" 
                                   id="location_detail" 
                                   placeholder="Ví dụ: Tòa nhà FPT Tower, Số 10 Phạm Văn Bạch, Cầu Giấy, Hà Nội">
                            <p class="invalid-feedback"></p>
                        </div>

                        <div class="text-field">
                            <label for="company_website">Website công ty (nếu có)</label>
                            <input type="text" 
                                   name="company_website" 
                                   id="company_website" 
                                   placeholder="Ví dụ: https://fptsoftware.com">
                            <p class="invalid-feedback"></p>
                        </div>
                    </div>

                    {{-- Trường chung --}}
                    <div class="text-field">
                        <label for="name" id="nameLabel">Họ và tên <span style="color: red">*</span></label>
                        <input type="text" 
                               name="name" 
                               id="name" 
                               placeholder="Ví dụ: Nguyễn Văn A">
                        <p class="invalid-feedback"></p>
                    </div>

                    <div class="text-field">
                        <label for="email">Email <span style="color: red">*</span></label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               autocomplete="off" 
                               value="{{ old('email') }}" 
                               placeholder="Ví dụ: you@example.com">
                        <p class="invalid-feedback"></p>
                    </div>

                    <div class="text-field">
                        <label for="password">Mật khẩu <span style="color: red">*</span></label>
                        <input id="password" 
                               type="password" 
                               name="password" 
                               placeholder="Nhập mật khẩu...">
                        <p class="invalid-feedback"></p>
                    </div>

                    <div class="text-field">
                        <label for="confirm_password">Xác nhận mật khẩu <span style="color: red">*</span></label>
                        <input id="confirm_password" 
                               type="password" 
                               name="confirm_password" 
                               placeholder="Nhập lại mật khẩu...">
                        <p class="invalid-feedback"></p>
                    </div>

                    <button class="my-form__button" type="submit" id="submitBtn">
                        Đăng ký
                    </button>

                    <div class="my-form__actions">
                        <div class="my-form__row">
                            <span>Bạn đã có tài khoản?</span>
                            <a href="{{ route('account.login') }}">
                                Đăng nhập ngay
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            {{-- 2. Màn hình "Admin đang xem xét" (Khi Nhà tuyển dụng đăng ký thành công) --}}
            <div id="pendingReviewCard" class="pending-card" style="display: none;">
                <h2 class="pending-title">Đăng ký thành công!</h2>
                <div class="status-badge">
                    Trạng thái: Đang chờ Quản trị viên xem xét
                </div>
                <p class="pending-desc">
                    Hồ sơ của <strong><span id="reviewCompanyName">Doanh nghiệp</span></strong> đã được gửi đến Ban Quản Trị TopWork để xem xét và kích hoạt tài khoản.
                </p>

                <div class="summary-box">
                    <div class="summary-row">
                        <span class="summary-label">Tên công ty:</span>
                        <strong class="summary-value" id="infoCompanyName">...</strong>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Người liên hệ:</span>
                        <strong class="summary-value" id="infoFullname">...</strong>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Email:</span>
                        <strong class="summary-value" id="infoEmail">...</strong>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Số điện thoại:</span>
                        <strong class="summary-value" id="infoMobile">...</strong>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Địa chỉ:</span>
                        <strong class="summary-value" id="infoAddress">...</strong>
                    </div>
                    <div class="summary-row" id="infoWebsiteRow">
                        <span class="summary-label">Website:</span>
                        <strong class="summary-value" id="infoWebsite">...</strong>
                    </div>
                </div>

                <div class="pending-buttons">
                    <a href="{{ route('home') }}" class="pending-btn-outline">
                        Về trang chủ
                    </a>
                    <a href="{{ route('account.login') }}" class="pending-btn-primary">
                        Đến trang Đăng nhập
                    </a>
                </div>
            </div>
        </main>

        {{-- Cột bên phải y hệt trang đăng nhập --}}
        <aside class="info-side">
            <div class="blockquote-wrapper">
                <h1 id="bannerTitle">
                    &#128079; Chào mừng bạn đến với website tìm kiếm việc làm - <span style="color: red">TopWork</span>
                </h1>
            </div>
        </aside>
    </div>

    {{-- Scripts --}}
    <script src="{{ asset('assets/user/js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('assets/user/js/toastr.min.js') }}"></script>

    <script>
        $(document).ready(function () {
            const urlParams = new URLSearchParams(window.location.search);
            const initialRole = '{{ $defaultRole ?? "" }}' || urlParams.get('role') || 'user';

            // Hàm chuyển đổi form giữa Ứng viên & Nhà tuyển dụng
            function setRole(role) {
                $('#roleInput').val(role);
                $('.role-tab-btn').removeClass('active');

                if (role === 'employer') {
                    $('#tabEmployer').addClass('active');
                    $('#employerFields').slideDown(200);
                    $('#formHeading').text('Đăng ký Nhà Tuyển Dụng');
                    $('#nameLabel').html('Họ và tên người đại diện <span style="color: red">*</span>');
                    $('#name').attr('placeholder', 'Ví dụ: Nguyễn Văn A (Trưởng phòng Tuyển dụng)');
                    $('#bannerTitle').html('Chào mừng Nhà tuyển dụng đến với <span style="color: red">TopWork</span>');
                } else {
                    $('#tabUser').addClass('active');
                    $('#employerFields').slideUp(200);
                    $('#formHeading').text('Đăng ký');
                    $('#nameLabel').html('Họ và tên <span style="color: red">*</span>');
                    $('#name').attr('placeholder', 'Ví dụ: Nguyễn Văn A');
                    $('#bannerTitle').html('&#128079; Chào mừng bạn đến với website tìm kiếm việc làm - <span style="color: red">TopWork</span>');
                }
            }

            // Kích hoạt tab ban đầu
            setRole(initialRole);

            // Bấm đổi tab
            $('.role-tab-btn').click(function () {
                const targetRole = $(this).data('role');
                setRole(targetRole);
            });

            // Xử lý gửi Form Đăng ký AJAX
            $("#registrationForm").submit(function (e) {
                e.preventDefault();

                const submitBtn = $('#submitBtn');
                submitBtn.prop('disabled', true).text('Đang xử lý...');

                $.ajax({
                    url: '{{ route("account.processRegistration") }}',
                    type: 'post',
                    data: $('#registrationForm').serialize(),
                    dataType: 'json',
                    success: function (response) {
                        submitBtn.prop('disabled', false).text('Đăng ký');

                        // Xóa các lỗi cũ
                        const allFields = ['name', 'email', 'password', 'confirm_password', 'company_name', 'mobile', 'location_detail', 'company_website'];
                        allFields.forEach(function (field) {
                            $("#" + field).removeClass('is-invalid');
                            $("#" + field).closest('.text-field').find('.invalid-feedback').html('');
                        });

                        if (response.status === false) {
                            $.each(response.errors, function (field, message) {
                                const input = $("#" + field);
                                input.addClass('is-invalid');
                                input.closest('.text-field').find('.invalid-feedback').html(message);
                            });
                        } else {
                            if (response.is_employer) {
                                $('#formSection').hide();

                                const data = response.data || {};
                                $('#reviewCompanyName').text(data.company_name || 'Doanh nghiệp');
                                $('#infoCompanyName').text(data.company_name || '---');
                                $('#infoFullname').text(data.fullname || '---');
                                $('#infoEmail').text(data.email || '---');
                                $('#infoMobile').text(data.mobile || '---');
                                $('#infoAddress').text(data.location_detail || '---');

                                if (data.company_website) {
                                    $('#infoWebsite').text(data.company_website);
                                    $('#infoWebsiteRow').show();
                                } else {
                                    $('#infoWebsiteRow').hide();
                                }

                                $('#pendingReviewCard').fadeIn(350);
                                window.scrollTo({ top: 0, behavior: 'smooth' });
                            } else {
                                if (typeof toastr !== 'undefined') {
                                    toastr.success('Đăng ký tài khoản thành công!');
                                }
                                setTimeout(function () {
                                    window.location.href = '{{ route("account.login") }}';
                                }, 400);
                            }
                        }
                    },
                    error: function () {
                        submitBtn.prop('disabled', false).text('Đăng ký');
                        alert('Có lỗi xảy ra trong quá trình đăng ký, vui lòng thử lại!');
                    }
                });
            });
        });
    </script>
</body>

</html>
