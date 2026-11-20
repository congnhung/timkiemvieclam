# -*- coding: utf-8 -*-
import json
import os
import docx
from docx import Document
from docx.shared import Inches, Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT, WD_ALIGN_VERTICAL
from docx.oxml import parse_xml
from docx.oxml.ns import nsdecls

with open('scratch/full_db_metadata.json', 'r', encoding='utf-8') as f:
    db_meta = json.load(f)

# Explicit FK mappings
EXPLICIT_FK = {
    'companies': {'user_id': 'users.id'},
    'jobs': {
        'user_id': 'users.id',
        'company_id': 'companies.id',
        'job_type_id': 'job_types.id',
        'career_id': 'careers.id',
    },
    'job_applications': {
        'job_id': 'jobs.id',
        'user_id': 'users.id',
        'employer_id': 'users.id',
        'resume_id': 'resumes.id',
    },
    'resumes': {'user_id': 'users.id'},
    'saved_jobs': {
        'job_id': 'jobs.id',
        'user_id': 'users.id',
    },
    'company_followers': {
        'company_id': 'companies.id',
        'user_id': 'users.id',
    },
    'interviews': {
        'job_id': 'jobs.id',
        'application_id': 'job_applications.id',
        'candidate_id': 'users.id',
        'employer_id': 'users.id',
    },
    'job_invitations': {
        'job_id': 'jobs.id',
        'candidate_id': 'users.id',
        'employer_id': 'users.id',
        'resume_id': 'resumes.id',
    },
    'job_reports': {
        'job_id': 'jobs.id',
        'user_id': 'users.id',
    },
    'profile_views': {
        'employer_id': 'users.id',
        'candidate_id': 'users.id',
        'resume_id': 'resumes.id',
    },
    'cv_reviews': {
        'resume_id': 'resumes.id',
        'user_id': 'users.id',
    },
    'mbti_results': {'user_id': 'users.id'},
    'conversations': {
        'job_id': 'jobs.id',
        'candidate_id': 'users.id',
        'employer_id': 'users.id',
    },
    'messages': {
        'conversation_id': 'conversations.id',
        'sender_id': 'users.id',
    },
    'support_conversations': {'user_id': 'users.id'},
    'support_messages': {
        'support_conversation_id': 'support_conversations.id',
        'sender_id': 'users.id',
    },
    'notifications': {'user_id': 'users.id'},
    'notifications_user': {'user_id': 'users.id'},
    'notifications_employer': {'employer_id': 'users.id'},
}

TABLE_INFO = {
    'users': {
        'title': 'Người dùng (users)',
        'desc': 'Lưu trữ thông tin tài khoản xác thực, phân quyền và địa chỉ liên hệ của người dùng trong toàn bộ hệ thống TopWork.',
        'cols': {
            'id': 'Mã định danh duy nhất của người dùng',
            'name': 'Họ và tên hiển thị của người dùng',
            'fullname': 'Họ và tên đầy đủ của người dùng / Người đại diện',
            'email': 'Email đăng nhập hệ thống (Duy nhất)',
            'email_verified_at': 'Thời điểm xác thực email tài khoản',
            'password': 'Mật khẩu đã mã hóa Bcrypt',
            'image': 'Ảnh đại diện cá nhân / Logo doanh nghiệp',
            'designation': 'Chức danh nghề nghiệp / Vị trí công tác',
            'mobile': 'Số điện thoại liên hệ chính',
            'role': 'Phân quyền tài khoản (1: Admin, 2: Employer, 3: Candidate)',
            'status': 'Trạng thái hoạt động (1: Hoạt động, 0: Tạm khóa)',
            'remember_token': 'Token ghi nhớ phiên đăng nhập',
            'created_at': 'Thời điểm tạo tài khoản',
            'updated_at': 'Thời điểm cập nhật tài khoản gần nhất',
            'company_name': 'Tên pháp lý hoặc thương hiệu công ty',
            'province': 'Tỉnh / Thành phố cư trú hoặc trụ sở công ty',
            'district': 'Quận / Huyện cư trú hoặc trụ sở công ty',
            'wards': 'Phường / Xã cư trú hoặc trụ sở công ty',
            'location_detail': 'Địa chỉ chi tiết (Số nhà, tên đường...)',
        }
    },
    'companies': {
        'title': 'Hồ sơ Công ty (companies)',
        'desc': 'Quản lý thông tin chi tiết của doanh nghiệp, quy mô nhân sự, trụ sở và liên kết thương hiệu.',
        'cols': {
            'id': 'Mã định danh duy nhất của doanh nghiệp',
            'user_id': 'Mã tài khoản nhà tuyển dụng sở hữu hồ sơ công ty',
            'name': 'Tên đầy đủ của doanh nghiệp / thương hiệu',
            'slug': 'Đường dẫn định danh thân thiện URL công ty (Duy nhất)',
            'logo': 'Ảnh logo thương hiệu công ty',
            'cover': 'Ảnh bìa trang hồ sơ công ty',
            'website': 'Website chính thức của công ty',
            'scale': 'Quy mô nhân sự của công ty',
            'address': 'Địa chỉ trụ sở chính của doanh nghiệp',
            'description': 'Mô tả chi tiết môi trường làm việc và văn hóa công ty',
            'status': 'Trạng thái duyệt (1: Đã xác thực, 0: Chờ duyệt, -1: Khóa)',
            'created_at': 'Thời điểm tạo hồ sơ doanh nghiệp',
            'updated_at': 'Thời điểm cập nhật hồ sơ gần nhất',
        }
    },
    'jobs': {
        'title': 'Tin tuyển dụng (jobs)',
        'desc': 'Quản lý thông tin đăng tuyển việc làm của nhà tuyển dụng: chức danh, mức lương, kinh nghiệm, địa điểm, trạng thái VIP và hạn nộp.',
        'cols': {
            'id': 'Mã định danh tin tuyển dụng',
            'title': 'Tiêu đề tin tuyển dụng việc làm',
            'career_id': 'Mã ngành nghề chuyên môn của việc làm',
            'job_type_id': 'Mã hình thức làm việc (Full-time, Part-time...)',
            'user_id': 'Mã tài khoản nhà tuyển dụng đăng tin',
            'company_id': 'Mã doanh nghiệp tuyển dụng',
            'vacancy': 'Số lượng nhân sự cần tuyển',
            'salary': 'Mức lương hiển thị tổng quan',
            'salary_min': 'Mức lương tối thiểu (VNĐ) phục vụ lọc',
            'salary_max': 'Mức lương tối đa (VNĐ) phục vụ lọc',
            'location': 'Địa điểm làm việc (Tỉnh / Thành phố)',
            'description': 'Mô tả chi tiết công việc, nhiệm vụ hàng ngày',
            'benefits': 'Quyền lợi, chế độ đãi ngộ, bảo hiểm, thưởng',
            'responsibility': 'Trách nhiệm công việc cụ thể',
            'qualifications': 'Yêu cầu bằng cấp, chuyên môn và kỹ năng cần có',
            'keywords': 'Từ khóa tìm kiếm phục vụ SEO và gợi ý việc làm',
            'experience': 'Số năm kinh nghiệm yêu cầu',
            'company_name': 'Tên thương hiệu doanh nghiệp tuyển dụng',
            'company_location': 'Địa chỉ cụ thể văn phòng làm việc',
            'company_website': 'Website công ty tuyển dụng',
            'status': 'Trạng thái tin (1: Hiển thị, 2: Tạm dừng, 0: Chờ duyệt)',
            'is_featured': 'Đánh dấu việc làm nổi bật trang chủ (1: Có, 0: Không)',
            'is_vip': 'Đánh dấu Tin VIP ưu tiên hàng đầu (1: VIP, 0: Thường)',
            'vip_expires_at': 'Thời hạn hiệu lực gói Tin VIP',
            'deadline': 'Hạn chót tiếp nhận hồ sơ ứng tuyển',
            'created_at': 'Thời điểm đăng tin tuyển dụng',
            'updated_at': 'Thời điểm cập nhật tin tuyển dụng gần nhất',
        }
    },
    'job_types': {
        'title': 'Hình thức làm việc (job_types)',
        'desc': 'Danh mục phân loại hình thức làm việc (Toàn thời gian, Bán thời gian, Làm từ xa, Thực tập).',
        'cols': {
            'id': 'Mã định danh hình thức làm việc',
            'name': 'Tên hình thức làm việc',
            'status': 'Trạng thái hoạt động danh mục (1: Bật, 0: Tắt)',
            'created_at': 'Thời điểm tạo danh mục',
            'updated_at': 'Thời điểm cập nhật danh mục gần nhất',
        }
    },
    'careers': {
        'title': 'Ngành nghề chuyên môn (careers)',
        'desc': 'Danh mục các khối ngành nghề tuyển dụng (CNTT, Kinh doanh, Kế toán, Marketing...).',
        'cols': {
            'id': 'Mã định danh ngành nghề',
            'name': 'Tên ngành nghề chuyên môn',
            'icon': 'Class biểu tượng FontAwesome hiển thị',
            'status': 'Trạng thái hoạt động (1: Kích hoạt, 0: Ẩn)',
            'created_at': 'Thời điểm khởi tạo ngành nghề',
            'updated_at': 'Thời điểm cập nhật ngành nghề gần nhất',
        }
    },
    'job_applications': {
        'title': 'Ứng tuyển việc làm (job_applications)',
        'desc': 'Lưu trữ thông tin các lượt nộp hồ sơ, quy trình tuyển dụng (chờ duyệt, đã xem, phỏng vấn, trúng tuyển), CV và điểm AI Match.',
        'cols': {
            'id': 'Mã định danh đơn ứng tuyển',
            'job_id': 'Mã tin tuyển dụng được nộp hồ sơ',
            'user_id': 'Mã tài khoản ứng viên nộp hồ sơ',
            'employer_id': 'Mã tài khoản nhà tuyển dụng nhận hồ sơ',
            'resume_id': 'Mã bản CV Online TopWork dùng để ứng tuyển',
            'cv_file': 'Đường dẫn file CV đính kèm (PDF/Word)',
            'cover_letter': 'Thư giới thiệu / Lời nhắn gửi cho nhà tuyển dụng',
            'status': 'Trạng thái hồ sơ (applied, viewed, interviewing, hired, rejected)',
            'applied_date': 'Thời điểm ứng viên bấm nộp hồ sơ',
            'match_score': 'Điểm AI đánh giá độ khớp giữa CV và JD (thang 100)',
            'match_analysis': 'Chi tiết phân tích ưu nhược điểm do AI tạo ra',
            'notes': 'Ghi chú nội bộ của nhà tuyển dụng',
            'rejected_reason': 'Lý do từ chối hồ sơ',
            'created_at': 'Thời điểm tạo đơn ứng tuyển',
            'updated_at': 'Thời điểm cập nhật trạng thái gần nhất',
        }
    },
    'resumes': {
        'title': 'Thông tin CV Online (resumes)',
        'desc': 'Lưu trữ thông tin hồ sơ CV trực tuyến: mẫu thiết kế, màu sắc, thông tin cá nhân, kinh nghiệm, học vấn, kỹ năng và chứng chỉ.',
        'cols': {
            'id': 'Mã định danh bản CV Online',
            'user_id': 'Mã tài khoản ứng viên sở hữu bản CV',
            'title': 'Tiêu đề bản CV',
            'template': 'Mã mẫu CV đã chọn (emerald_startup, nordic_slate...)',
            'theme_color': 'Mã màu chủ đạo bản CV (mã HEX)',
            'fullname': 'Họ và tên hiển thị trên bản CV',
            'candidate_title': 'Chức danh nghề nghiệp ứng tuyển',
            'email': 'Email liên hệ trên CV',
            'phone': 'Số điện thoại liên hệ trên CV',
            'birthday': 'Ngày tháng năm sinh của ứng viên',
            'gender': 'Giới tính ứng viên (Nam / Nữ / Khác)',
            'address': 'Địa chỉ nơi ở hiển thị trên CV',
            'website': 'Website cá nhân / Portfolio',
            'avatar': 'Ảnh chân dung đại diện trên CV',
            'objective': 'Mục tiêu nghề nghiệp tóm tắt',
            'experience_data': 'Dữ liệu JSON kinh nghiệm làm việc',
            'education_data': 'Dữ liệu JSON trình độ học vấn',
            'skills_data': 'Dữ liệu JSON kỹ năng chuyên môn và kỹ năng mềm',
            'certifications_data': 'Dữ liệu JSON chứng chỉ, giải thưởng',
            'sections_data': 'Dữ liệu JSON các mục mở rộng (dự án, hoạt động...)',
            'is_public': 'Chế độ tìm việc (1: Bật tìm việc công khai, 0: Ẩn)',
            'created_at': 'Thời điểm tạo bản CV Online',
            'updated_at': 'Thời điểm cập nhật nội dung CV gần nhất',
        }
    },
    'saved_jobs': {
        'title': 'Lưu việc làm (saved_jobs)',
        'desc': 'Lưu danh sách việc làm ứng viên đã bấm lưu để theo dõi và ứng tuyển sau.',
        'cols': {
            'id': 'Mã bản ghi lưu việc làm',
            'job_id': 'Mã tin tuyển dụng được lưu',
            'user_id': 'Mã tài khoản ứng viên đã lưu việc làm',
            'created_at': 'Thời điểm lưu việc làm',
            'updated_at': 'Thời điểm cập nhật bản ghi gần nhất',
        }
    },
    'company_followers': {
        'title': 'Theo dõi Công ty (company_followers)',
        'desc': 'Quản lý danh sách ứng viên theo dõi các doanh nghiệp để cập nhật việc làm mới.',
        'cols': {
            'id': 'Mã bản ghi theo dõi',
            'company_id': 'Mã doanh nghiệp được theo dõi',
            'user_id': 'Mã tài khoản ứng viên bấm theo dõi',
            'created_at': 'Thời điểm bấm theo dõi doanh nghiệp',
            'updated_at': 'Thời điểm cập nhật bản ghi gần nhất',
        }
    },
    'interviews': {
        'title': 'Lịch phỏng vấn (interviews)',
        'desc': 'Quản lý lịch hẹn phỏng vấn 2 chiều: thời gian, hình thức (Online/Offline), địa điểm/link họp, phản hồi ứng viên và kết quả.',
        'cols': {
            'id': 'Mã lịch phỏng vấn',
            'job_id': 'Mã tin tuyển dụng diễn ra phỏng vấn',
            'application_id': 'Mã đơn ứng tuyển tương ứng',
            'employer_id': 'Mã nhà tuyển dụng gửi lịch phỏng vấn',
            'candidate_id': 'Mã ứng viên được mời phỏng vấn',
            'interview_date': 'Thời gian diễn ra buổi phỏng vấn',
            'interview_type': 'Hình thức phỏng vấn (online, offline)',
            'location_or_link': 'Địa chỉ phòng họp trực tiếp hoặc link họp trực tuyến',
            'note': 'Ghi chú, hướng dẫn chuẩn bị cho ứng viên',
            'candidate_response': 'Phản hồi ứng viên (pending, accepted, reschedule_requested)',
            'candidate_note': 'Ghi chú của ứng viên khi xin dời lịch',
            'status': 'Trạng thái quy trình (scheduled, completed, cancelled)',
            'result': 'Kết quả đánh giá phỏng vấn (passed, failed, pending)',
            'created_at': 'Thời điểm tạo lịch hẹn phỏng vấn',
            'updated_at': 'Thời điểm cập nhật lịch hẹn gần nhất',
        }
    },
    'job_invitations': {
        'title': 'Lời mời ứng tuyển (job_invitations)',
        'desc': 'Ghi nhận lời mời ứng tuyển do Nhà tuyển dụng gửi trực tiếp cho ứng viên khi tìm kiếm trong Kho CV.',
        'cols': {
            'id': 'Mã lời mời ứng tuyển',
            'job_id': 'Mã việc làm đề xuất ứng tuyển',
            'candidate_id': 'Mã tài khoản ứng viên nhận lời mời',
            'employer_id': 'Mã nhà tuyển dụng gửi lời mời',
            'resume_id': 'Mã bản CV của ứng viên được tham khảo',
            'message': 'Lời nhắn gửi kèm theo lời mời ứng tuyển',
            'status': 'Trạng thái phản hồi (pending, accepted, declined)',
            'declined_reason': 'Lý do ứng viên từ chối lời mời',
            'created_at': 'Thời điểm gửi lời mời ứng tuyển',
            'updated_at': 'Thời điểm cập nhật trạng thái gần nhất',
        }
    },
    'job_reports': {
        'title': 'Báo cáo vi phạm (job_reports)',
        'desc': 'Lưu trữ phản ánh khiếu nại của ứng viên về tin tuyển dụng lừa đảo, sai sự thật để Quản trị viên xử lý.',
        'cols': {
            'id': 'Mã bản ghi báo cáo vi phạm',
            'job_id': 'Mã tin tuyển dụng bị báo cáo',
            'user_id': 'Mã tài khoản người gửi báo cáo',
            'reason': 'Lý do báo cáo (scam, incorrect_info, inappropriate, other)',
            'description': 'Mô tả chi tiết nội dung vi phạm',
            'evidence_file': 'File ảnh hoặc tài liệu bằng chứng đính kèm',
            'status': 'Trạng thái xử lý của Admin (pending, resolved, rejected)',
            'admin_note': 'Ghi chú phản hồi xử lý của Quản trị viên',
            'created_at': 'Thời điểm gửi báo cáo vi phạm',
            'updated_at': 'Thời điểm cập nhật xử lý gần nhất',
        }
    },
    'profile_views': {
        'title': 'Xem hồ sơ ứng viên (profile_views)',
        'desc': 'Ghi nhận mỗi lượt Nhà tuyển dụng mở xem CV Online hoặc hồ sơ của Ứng viên.',
        'cols': {
            'id': 'Mã lượt xem hồ sơ',
            'employer_id': 'Mã tài khoản nhà tuyển dụng đã xem hồ sơ',
            'candidate_id': 'Mã tài khoản ứng viên có hồ sơ được xem',
            'resume_id': 'Mã bản CV Online đã được xem',
            'viewed_at': 'Thời điểm chính xác diễn ra lượt xem',
            'created_at': 'Thời điểm tạo bản ghi lượt xem',
            'updated_at': 'Thời điểm cập nhật bản ghi gần nhất',
        }
    },
    'cv_reviews': {
        'title': 'AI Đánh giá CV (cv_reviews)',
        'desc': 'Lưu trữ kết quả phân tích chất lượng CV bằng AI: thang điểm 100, chỉ số KPI, điểm mạnh, lỗi và gợi ý cải thiện.',
        'cols': {
            'id': 'Mã đánh giá CV',
            'resume_id': 'Mã bản CV Online được chấm điểm',
            'user_id': 'Mã tài khoản ứng viên yêu cầu đánh giá',
            'score': 'Điểm chất lượng CV tổng thể (thang điểm 100)',
            'kpi_score': 'Điểm số mức độ định lượng số liệu thành tích / KPI',
            'content_score': 'Điểm số độ chặt chẽ nội dung và câu từ',
            'format_score': 'Điểm số định dạng, bố cục và tính chuyên nghiệp',
            'summary': 'Nhận xét tổng quan ưu điểm bản CV',
            'strengths': 'Dữ liệu JSON danh sách điểm mạnh của CV',
            'improvements': 'Dữ liệu JSON danh sách điểm cần bổ sung',
            'suggestions': 'Gợi ý cụ thể cách viết lại câu chữ chuyên nghiệp hơn',
            'created_at': 'Thời điểm AI hoàn tất chấm điểm CV',
            'updated_at': 'Thời điểm cập nhật kết quả gần nhất',
        }
    },
    'mbti_results': {
        'title': 'Trắc nghiệm MBTI (mbti_results)',
        'desc': 'Lưu trữ kết quả bài trắc nghiệm tính cách nghề nghiệp MBTI, phân tích điểm mạnh và danh sách việc làm phù hợp.',
        'cols': {
            'id': 'Mã kết quả trắc nghiệm MBTI',
            'user_id': 'Mã tài khoản người thực hiện trắc nghiệm',
            'mbti_type': 'Mã nhóm tính cách 4 chữ cái (INTJ, ENFP...)',
            'mbti_title': 'Tên gọi nhóm tính cách',
            'scores': 'Dữ liệu JSON tỷ lệ % các cặp đối lập (E-I, S-N, T-F, J-P)',
            'traits_summary': 'Tóm tắt đặc trưng tính cách và phong cách làm việc',
            'career_recommendations': 'Dữ liệu JSON danh sách ngành nghề việc làm phù hợp nhất',
            'created_at': 'Thời điểm hoàn thành bài trắc nghiệm',
            'updated_at': 'Thời điểm cập nhật gần nhất',
        }
    },
    'banners': {
        'title': 'Banner quảng cáo (banners)',
        'desc': 'Quản lý hình ảnh banner hiển thị trên Carousel trang chủ TopWork, liên kết chuyển hướng và thứ tự.',
        'cols': {
            'id': 'Mã định danh banner',
            'title': 'Tiêu đề chiến dịch banner',
            'image': 'Tên file hình ảnh banner',
            'link': 'Đường dẫn liên kết khi nhấp vào banner',
            'order': 'Thứ tự ưu tiên hiển thị trên slider',
            'status': 'Trạng thái hiển thị (1: Hiển thị, 0: Ẩn)',
            'created_at': 'Thời điểm tải lên banner',
            'updated_at': 'Thời điểm cập nhật banner gần nhất',
        }
    },
    'articles': {
        'title': 'Cẩm nang nghề nghiệp (articles)',
        'desc': 'Quản lý các bài viết tin tức, bí quyết phỏng vấn, hướng dẫn viết CV và cẩm nang lương thưởng.',
        'cols': {
            'id': 'Mã bài viết cẩm nang',
            'slug': 'Đường dẫn định danh thân thiện URL bài viết (Duy nhất)',
            'title': 'Tiêu đề bài viết cẩm nang nghề nghiệp',
            'category': 'Chuyên mục bài viết (cv_tips, interview, career_path, salary)',
            'badge': 'Huy hiệu nổi bật (HOT, MỚI...)',
            'read_time': 'Thời lượng ước tính đọc bài viết',
            'excerpt': 'Đoạn tóm tắt ngắn giới thiệu nội dung bài viết',
            'content': 'Nội dung chi tiết đầy đủ của bài viết (HTML)',
            'author_name': 'Tên tác giả hoặc ban biên tập',
            'author_role': 'Chức danh chuyên môn tác giả',
            'author_avatar': 'Ảnh đại diện tác giả',
            'featured_image': 'Ảnh đại diện chính của bài viết',
            'views_count': 'Tổng số lượt đọc bài viết',
            'is_featured': 'Đánh dấu bài viết tiêu biểu lên đầu trang (1: Có, 0: Không)',
            'status': 'Trạng thái phát hành (1: Đã xuất bản, 0: Bản nháp)',
            'published_at': 'Thời điểm bài viết chính thức xuất bản',
            'created_at': 'Thời điểm khởi tạo bài viết',
            'updated_at': 'Thời điểm chỉnh sửa bài viết gần nhất',
        }
    },
    'conversations': {
        'title': 'Cuộc trò chuyện (conversations)',
        'desc': 'Quản lý phòng chat trực tuyến 2 chiều giữa Ứng viên và Nhà tuyển dụng gắn liền với từng vị trí công việc.',
        'cols': {
            'id': 'Mã cuộc trò chuyện',
            'job_id': 'Mã tin tuyển dụng việc làm trao đổi',
            'candidate_id': 'Mã tài khoản ứng viên tham gia',
            'employer_id': 'Mã tài khoản nhà tuyển dụng tham gia',
            'last_message_at': 'Thời điểm tin nhắn cuối cùng được gửi',
            'created_at': 'Thời điểm bắt đầu cuộc trò chuyện',
            'updated_at': 'Thời điểm cập nhật cuộc trò chuyện gần nhất',
        }
    },
    'messages': {
        'title': 'Tin nhắn chi tiết (messages)',
        'desc': 'Lưu trữ từng tin nhắn văn bản, file tài liệu trao đổi giữa các bên trong cuộc trò chuyện.',
        'cols': {
            'id': 'Mã tin nhắn',
            'conversation_id': 'Mã cuộc trò chuyện chứa tin nhắn này',
            'sender_id': 'Mã tài khoản của người gửi tin nhắn',
            'message': 'Nội dung văn bản tin nhắn gửi đi',
            'attachment': 'Đường dẫn file tài liệu đính kèm',
            'is_read': 'Trạng thái đã đọc (1: Đã xem, 0: Chưa xem)',
            'created_at': 'Thời điểm gửi tin nhắn',
            'updated_at': 'Thời điểm cập nhật bản ghi tin nhắn gần nhất',
        }
    },
    'support_conversations': {
        'title': 'Hỗ trợ khách hàng (support_conversations)',
        'desc': 'Quản lý phiên hỗ trợ kỹ thuật trực tuyến giữa người dùng và đội ngũ Chăm sóc khách hàng.',
        'cols': {
            'id': 'Mã phiên hỗ trợ kỹ thuật',
            'user_id': 'Mã tài khoản người dùng gửi yêu cầu trợ giúp',
            'session_id': 'Mã phiên làm việc trình duyệt đối với khách chưa đăng nhập',
            'user_name': 'Họ tên người gửi yêu cầu hỗ trợ',
            'user_email': 'Địa chỉ email nhận phản hồi',
            'subject': 'Tiêu đề tóm tắt sự cố cần trợ giúp',
            'status': 'Trạng thái phiên hỗ trợ (open, resolved, closed)',
            'unread_user': 'Số tin nhắn mới Admin phản hồi mà người dùng chưa đọc',
            'unread_admin': 'Số tin nhắn mới người dùng gửi mà Admin chưa đọc',
            'created_at': 'Thời điểm mở phiên yêu cầu hỗ trợ',
            'updated_at': 'Thời điểm cập nhật phiên hỗ trợ gần nhất',
        }
    },
    'support_messages': {
        'title': 'Tin nhắn hỗ trợ (support_messages)',
        'desc': 'Lưu trữ từng lượt tin nhắn phản hồi qua lại trong phiên hỗ trợ kỹ thuật khách hàng.',
        'cols': {
            'id': 'Mã tin nhắn hỗ trợ',
            'support_conversation_id': 'Mã phiên hội thoại hỗ trợ tương ứng',
            'sender_type': 'Đối tượng gửi tin nhắn (user, admin)',
            'sender_id': 'Mã tài khoản người gửi (nếu đã đăng nhập)',
            'sender_name': 'Tên người gửi tin nhắn hỗ trợ',
            'message': 'Nội dung trao đổi hỗ trợ kỹ thuật',
            'is_read': 'Trạng thái xem (1: Đã đọc, 0: Chưa đọc)',
            'created_at': 'Thời điểm gửi tin nhắn hỗ trợ',
            'updated_at': 'Thời điểm cập nhật bản ghi gần nhất',
        }
    },
    'notifications': {
        'title': 'Thông báo hệ thống (notifications)',
        'desc': 'Bảng lưu trữ các thông báo chung và sự kiện hệ thống liên quan đến tài khoản người dùng.',
        'cols': {
            'id': 'Mã thông báo',
            'user_id': 'Mã tài khoản người dùng nhận thông báo',
            'type': 'Phân loại thông báo hệ thống',
            'title': 'Tiêu đề thông báo',
            'message': 'Nội dung chi tiết thông báo',
            'link': 'Đường dẫn liên kết khi người dùng nhấp vào thông báo',
            'is_read': 'Trạng thái đọc (1: Đã đọc, 0: Chưa đọc)',
            'created_at': 'Thời điểm phát sinh thông báo',
            'updated_at': 'Thời điểm cập nhật trạng thái gần nhất',
        }
    },
    'notifications_user': {
        'title': 'Thông báo ứng viên (notifications_user)',
        'desc': 'Lưu trữ các thông báo nghiệp vụ tuyển dụng gửi tới Ứng viên (kết quả duyệt hồ sơ, lời mời phỏng vấn, NTD xem CV...).',
        'cols': {
            'id': 'Mã thông báo ứng viên',
            'user_id': 'Mã tài khoản ứng viên nhận thông báo',
            'type': 'Loại thông báo (interview_invite, job_invite, application_status...)',
            'title': 'Tiêu đề thông báo ứng viên',
            'message': 'Nội dung thông báo hướng dẫn cho ứng viên',
            'link': 'Đường dẫn chuyển tiếp nhanh tới trang hành động liên quan',
            'is_read': 'Trạng thái xem (1: Đã đọc, 0: Chưa đọc)',
            'created_at': 'Thời điểm gửi thông báo ứng viên',
            'updated_at': 'Thời điểm cập nhật gần nhất',
        }
    },
    'notifications_employer': {
        'title': 'Thông báo nhà tuyển dụng (notifications_employer)',
        'desc': 'Lưu trữ các thông báo gửi tới Nhà tuyển dụng (hồ sơ mới nộp, phản hồi lịch phỏng vấn, tin hết hạn...).',
        'cols': {
            'id': 'Mã thông báo nhà tuyển dụng',
            'employer_id': 'Mã tài khoản nhà tuyển dụng nhận thông báo',
            'type': 'Loại thông báo (new_application, candidate_confirm, job_expire...)',
            'title': 'Tiêu đề thông báo nhà tuyển dụng',
            'message': 'Nội dung chi tiết thông báo cho HR',
            'link': 'Đường dẫn mở thẳng danh sách ứng viên hoặc lịch phỏng vấn',
            'is_read': 'Trạng thái xem (1: Đã đọc, 0: Chưa đọc)',
            'created_at': 'Thời điểm phát sinh thông báo nhà tuyển dụng',
            'updated_at': 'Thời điểm cập nhật gần nhất',
        }
    },
    'password_reset_tokens': {
        'title': 'Mã đặt lại mật khẩu (password_reset_tokens)',
        'desc': 'Lưu trữ chuỗi mã bí mật tạm thời (token) phục vụ quy trình xác thực email khi quên mật khẩu.',
        'cols': {
            'email': 'Email tài khoản yêu cầu cấp lại mật khẩu mới',
            'token': 'Mã token bí mật một lần đã băm bảo mật',
            'created_at': 'Thời điểm hệ thống tạo mã token đặt lại mật khẩu',
        }
    },
    'migrations': {
        'title': 'Lịch sử migration (migrations)',
        'desc': 'Bảng hệ thống của Laravel Framework lưu trữ nhật ký thực thi các file migration đồng bộ cấu trúc CSDL.',
        'cols': {
            'id': 'Mã bản ghi migration',
            'migration': 'Tên file migration đã thực thi',
            'batch': 'Số thứ tự đợt chạy lệnh artisan migrate',
        }
    },
}

def format_cell_borders(cell):
    """Set thin solid black borders matching the thesis document tables"""
    tcPr = cell._tc.get_or_add_tcPr()
    tcBorders = parse_xml(r'''
        <w:tcBorders %s>
            <w:top w:val="single" w:sz="4" w:space="0" w:color="000000"/>
            <w:left w:val="single" w:sz="4" w:space="0" w:color="000000"/>
            <w:bottom w:val="single" w:sz="4" w:space="0" w:color="000000"/>
            <w:right w:val="single" w:sz="4" w:space="0" w:color="000000"/>
        </w:tcBorders>
    ''' % nsdecls('w'))
    tcPr.append(tcBorders)

def set_cell_margins(cell, top=100, bottom=100, left=120, right=120):
    """Set internal cell padding so text has breathing room"""
    tcPr = cell._tc.get_or_add_tcPr()
    tcMar = parse_xml(r'''
        <w:tcMar %s>
            <w:top w:w="%d" w:type="dxa"/>
            <w:bottom w:w="%d" w:type="dxa"/>
            <w:left w:w="%d" w:type="dxa"/>
            <w:right w:w="%d" w:type="dxa"/>
        </w:tcMar>
    ''' % (nsdecls('w'), top, bottom, left, right))
    tcPr.append(tcMar)

def generate_pro_document(font_size=13.0, suffix="Chuan_Photocopy"):
    """
    Generates academic thesis table format like a master print shop:
    - Never uses Justify in table cells (strictly LEFT alignment to eliminate giant word spaces!)
    - Perfectly proportioned columns so descriptions and constraints fit naturally
    - Vertically centered text
    - Header rows repeated on every page
    """
    doc = Document()

    # Section Margins: Exactly 1.0 inch all sides (from user's thesis file)
    for s in doc.sections:
        s.top_margin = Inches(1.0)
        s.bottom_margin = Inches(1.0)
        s.left_margin = Inches(1.0)
        s.right_margin = Inches(1.0)
        s.page_width = Inches(8.27)
        s.page_height = Inches(11.69)

    # Section Heading matching thesis: "2.3. Thiết kế cơ sở dữ liệu"
    p_sec = doc.add_paragraph()
    p_sec.paragraph_format.space_before = Pt(12)
    p_sec.paragraph_format.space_after = Pt(4)
    r_sec = p_sec.add_run("2.3. Thiết kế cơ sở dữ liệu")
    r_sec.font.name = "Times New Roman"
    r_sec.font.size = Pt(14)
    r_sec.font.bold = True
    r_sec.font.color.rgb = RGBColor(0, 0, 0)

    # Subtitle matching thesis
    p_sub = doc.add_paragraph()
    p_sub.paragraph_format.space_before = Pt(0)
    p_sub.paragraph_format.space_after = Pt(10)
    r_sub = p_sub.add_run("(Cơ sở dữ liệu: 36_laravel_job | Chuẩn hóa 3NF | Tổng số: 26 bảng)")
    r_sub.font.name = "Times New Roman"
    r_sub.font.size = Pt(font_size)
    r_sub.font.italic = True
    r_sub.font.color.rgb = RGBColor(0, 0, 0)

    table_order = [
        'users', 'companies', 'jobs', 'job_types', 'careers',
        'job_applications', 'resumes', 'saved_jobs', 'company_followers',
        'interviews', 'job_invitations', 'job_reports', 'profile_views',
        'cv_reviews', 'mbti_results', 'banners', 'articles',
        'conversations', 'messages', 'support_conversations', 'support_messages',
        'notifications', 'notifications_user', 'notifications_employer',
        'password_reset_tokens', 'migrations'
    ]

    # Total width = 6.27 inches (100% of text margin)
    # Master print proportions:
    # 1. Tên trường: 1.15 in (18%)
    # 2. Kiểu dữ liệu: 1.10 in (17%)
    # 3. Ràng buộc: 1.45 in (23%)
    # 4. Mô tả ý nghĩa: 2.57 in (41%) -> MAXIMUM space for description! Fits 'Mật khẩu đã mã hóa Bcrypt' on 1 line!
    col_widths = [Inches(1.15), Inches(1.10), Inches(1.45), Inches(2.57)]

    for idx, t_name in enumerate(table_order, start=1):
        if t_name not in db_meta:
            continue

        info = TABLE_INFO.get(t_name, {})
        t_title = info.get('title', f"Bảng {t_name}")
        t_desc = info.get('desc', '')
        col_dict = info.get('cols', {})

        # Caption: "Bảng 1. Bảng users (Người dùng)"
        p_cap = doc.add_paragraph()
        p_cap.paragraph_format.space_before = Pt(12)
        p_cap.paragraph_format.space_after = Pt(2)
        r_cap = p_cap.add_run(f"Bảng {idx}. Bảng {t_title}")
        r_cap.font.name = "Times New Roman"
        r_cap.font.size = Pt(font_size)
        r_cap.font.bold = True
        r_cap.font.color.rgb = RGBColor(0, 0, 0)

        # Purpose line
        if t_desc:
            p_desc = doc.add_paragraph()
            p_desc.paragraph_format.space_before = Pt(0)
            p_desc.paragraph_format.space_after = Pt(5)
            r_desc = p_desc.add_run(f"Mục đích: {t_desc}")
            r_desc.font.name = "Times New Roman"
            r_desc.font.size = Pt(font_size)
            r_desc.font.italic = True
            r_desc.font.color.rgb = RGBColor(0, 0, 0)

        # 4-Column Table: Left aligned, 100% AutoFit to Window width
        tbl = doc.add_table(rows=1, cols=4)
        tbl.alignment = WD_TABLE_ALIGNMENT.LEFT
        tbl.autofit = False

        # Set Table Width to 100% of text margin (5000 pct in OOXML)
        tblPr = tbl._tbl.tblPr
        tblW = parse_xml(r'<w:tblW %s w:w="5000" w:type="pct"/>' % nsdecls('w'))
        tblPr.append(tblW)

        # Header Row
        hdr_cells = tbl.rows[0].cells
        headers = ["Tên trường", "Kiểu dữ liệu", "Ràng buộc", "Mô tả ý nghĩa"]
        for i, text in enumerate(headers):
            cell = hdr_cells[i]
            cell.width = col_widths[i]
            cell.vertical_alignment = WD_ALIGN_VERTICAL.CENTER
            format_cell_borders(cell)
            set_cell_margins(cell, top=100, bottom=100, left=90, right=90)
            p = cell.paragraphs[0]
            # Center headers for neat presentation
            p.alignment = WD_ALIGN_PARAGRAPH.CENTER
            p.paragraph_format.space_before = Pt(2)
            p.paragraph_format.space_after = Pt(2)
            p.paragraph_format.line_spacing = 1.05
            r = p.add_run(text)
            r.font.name = "Times New Roman"
            r.font.size = Pt(font_size)
            r.font.bold = True
            r.font.color.rgb = RGBColor(0, 0, 0)

        # Repeat header and prevent row split
        hdr_tr = tbl.rows[0]._tr.get_or_add_trPr()
        hdr_tr.append(parse_xml(r'<w:tblHeader %s/>' % nsdecls('w')))
        hdr_tr.append(parse_xml(r'<w:cantSplit %s/>' % nsdecls('w')))

        # Data Rows
        columns_data = db_meta[t_name]
        for c in columns_data:
            c_name = c['name']
            c_type = c['type']

            # Crisp, concise constraints
            c_constraints = []
            if c.get('is_pk'):
                c_constraints.append("Khóa chính (PK)")
                if 'auto_increment' in c.get('constraints', '').lower():
                    c_constraints.append("tự tăng")
            elif t_name in EXPLICIT_FK and c_name in EXPLICIT_FK[t_name]:
                target = EXPLICIT_FK[t_name][c_name]
                c_constraints.append(f"FK -> {target}")
            elif 'Unique' in c.get('constraints', ''):
                c_constraints.append("Unique")

            if not c.get('is_pk'):
                if 'NOT NULL' in c.get('constraints', ''):
                    c_constraints.append("NOT NULL")
                elif 'Nullable' in c.get('constraints', ''):
                    c_constraints.append("Nullable")

                if 'Mặc định' in c.get('constraints', ''):
                    parts = c['constraints'].split(',')
                    for part in parts:
                        if 'Mặc định:' in part:
                            val = part.replace('Mặc định:', '').strip()
                            if val not in ["NULL", ""]:
                                c_constraints.append(f"Mặc định: {val}")

            constraints_str = ", ".join(c_constraints) if c_constraints else "Không"
            c_desc = col_dict.get(c_name, f"Trường {c_name} của bảng {t_name}")

            row = tbl.add_row()
            trPr = row._tr.get_or_add_trPr()
            trPr.append(parse_xml(r'<w:cantSplit %s/>' % nsdecls('w')))

            row_cells = row.cells
            for i in range(4):
                row_cells[i].width = col_widths[i]
                row_cells[i].vertical_alignment = WD_ALIGN_VERTICAL.CENTER
                format_cell_borders(row_cells[i])
                set_cell_margins(row_cells[i], top=90, bottom=90, left=90, right=90)

            row_data = [c_name, c_type, constraints_str, c_desc]
            
            # MASTER TYPESETTING ALIGNMENT:
            # Col 1: Left
            # Col 2: Center
            # Col 3: Left
            # Col 4: Left (STRICTLY LEFT ALIGNED - NEVER JUSTIFY!)
            alignments = [
                WD_ALIGN_PARAGRAPH.LEFT,
                WD_ALIGN_PARAGRAPH.CENTER,
                WD_ALIGN_PARAGRAPH.LEFT,
                WD_ALIGN_PARAGRAPH.LEFT
            ]

            for i, val in enumerate(row_data):
                p = row_cells[i].paragraphs[0]
                p.alignment = alignments[i]
                # Force explicit LEFT alignment XML to prevent inheriting Justify from Normal style
                pPr = p._p.get_or_add_pPr()
                jc_val = "center" if alignments[i] == WD_ALIGN_PARAGRAPH.CENTER else "left"
                jc = parse_xml(r'<w:jc %s w:val="%s"/>' % (nsdecls('w'), jc_val))
                pPr.append(jc)

                p.paragraph_format.space_before = Pt(2.5)
                p.paragraph_format.space_after = Pt(2.5)
                p.paragraph_format.line_spacing = 1.05
                r = p.add_run(val)
                r.font.name = "Times New Roman"
                r.font.size = Pt(font_size)
                r.font.color.rgb = RGBColor(0, 0, 0)

        # Space after table
        p_sp = doc.add_paragraph()
        p_sp.paragraph_format.space_before = Pt(0)
        p_sp.paragraph_format.space_after = Pt(8)

    # Save to desktop and project folder
    file_name = f"CSDL_TopWork_{suffix}.docx"
    destinations = [
        os.path.join(r"C:\Users\Admin\Desktop", file_name),
        os.path.join(r"d:\ảnh dồ ánnnn", file_name),
        os.path.join(r"c:\Congnhung\TUYENDUNGVC\TUYENDUNGVIECLAM", file_name),
    ]

    for dest in destinations:
        try:
            doc.save(dest)
            print(f"SUCCESS: Saved to {dest}")
        except Exception as e:
            print(f"FAILED saving to {dest}: {e}")

if __name__ == '__main__':
    # 1. Generate size 13pt (standard academic table size that fits descriptions on 1 line perfectly)
    generate_pro_document(font_size=13.0, suffix="Chuan_Photocopy_13pt")
    # 2. Generate size 14pt (strictly left aligned, explicit w:jc left to eliminate giant spaces)
    generate_pro_document(font_size=14.0, suffix="Chuan_Photocopy_14pt")
