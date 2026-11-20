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

# Clean Vietnamese titles and descriptions
TABLE_INFO = {
    'users': {
        'title': 'Quản lý tài khoản người dùng',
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
        'title': 'Hồ sơ Doanh nghiệp / Nhà tuyển dụng',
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
        'title': 'Tin tuyển dụng việc làm',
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
        'title': 'Hình thức làm việc',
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
        'title': 'Ngành nghề chuyên môn',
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
        'title': 'Hồ sơ ứng tuyển của ứng viên',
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
        'title': 'Bản CV Online tạo trên hệ thống',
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
        'title': 'Việc làm đã lưu',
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
        'title': 'Theo dõi Doanh nghiệp',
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
        'title': 'Lịch hẹn phỏng vấn tuyển dụng',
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
        'title': 'Lời mời ứng tuyển từ Nhà tuyển dụng',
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
        'title': 'Báo cáo vi phạm tin tuyển dụng',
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
        'title': 'Lịch sử xem hồ sơ ứng viên',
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
        'title': 'AI Chấm điểm & Đánh giá CV',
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
        'title': 'Kết quả Trắc nghiệm tính cách MBTI',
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
        'title': 'Banner Quảng cáo trang chủ',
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
        'title': 'Bài viết Cẩm nang nghề nghiệp',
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
        'title': 'Cuộc trò chuyện giữa Ứng viên & NTD',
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
        'title': 'Tin nhắn chi tiết cuộc trò chuyện',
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
        'title': 'Hội thoại hỗ trợ khách hàng CSKH',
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
        'title': 'Tin nhắn chi tiết phiên hỗ trợ CSKH',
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
        'title': 'Thông báo hệ thống chung',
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
        'title': 'Thông báo dành riêng cho Ứng viên',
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
        'title': 'Thông báo dành cho Nhà tuyển dụng',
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
        'title': 'Token xác thực đặt lại mật khẩu',
        'desc': 'Lưu trữ chuỗi mã bí mật tạm thời (token) phục vụ quy trình xác thực email khi quên mật khẩu.',
        'cols': {
            'email': 'Email tài khoản yêu cầu cấp lại mật khẩu mới',
            'token': 'Mã token bí mật một lần đã băm bảo mật',
            'created_at': 'Thời điểm hệ thống tạo mã token đặt lại mật khẩu',
        }
    },
    'migrations': {
        'title': 'Lịch sử phiên bản CSDL Laravel',
        'desc': 'Bảng hệ thống của Laravel Framework lưu trữ nhật ký thực thi các file migration đồng bộ cấu trúc CSDL.',
        'cols': {
            'id': 'Mã bản ghi migration',
            'migration': 'Tên file migration đã thực thi',
            'batch': 'Số thứ tự đợt chạy lệnh artisan migrate',
        }
    },
}

def format_cell_borders(cell):
    """Set standard thin black borders for cell matching Image 1"""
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

def create_clean_document():
    doc = Document()

    # Standard page margins: 0.75 in
    for s in doc.sections:
        s.top_margin = Inches(0.75)
        s.bottom_margin = Inches(0.75)
        s.left_margin = Inches(0.75)
        s.right_margin = Inches(0.75)

    # Subtitle at top matching Image 1
    p_top = doc.add_paragraph()
    p_top.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_top.paragraph_format.space_before = Pt(0)
    p_top.paragraph_format.space_after = Pt(14)
    r_top = p_top.add_run("(Cơ sở dữ liệu: 36_laravel_job | Chuẩn hóa 3NF | Tổng số: 26 bảng)")
    r_top.font.name = "Times New Roman"
    r_top.font.size = Pt(12)
    r_top.font.italic = True
    r_top.font.color.rgb = RGBColor(0, 0, 0)

    # Table ordering list
    table_order = [
        'users', 'companies', 'jobs', 'job_types', 'careers',
        'job_applications', 'resumes', 'saved_jobs', 'company_followers',
        'interviews', 'job_invitations', 'job_reports', 'profile_views',
        'cv_reviews', 'mbti_results', 'banners', 'articles',
        'conversations', 'messages', 'support_conversations', 'support_messages',
        'notifications', 'notifications_user', 'notifications_employer',
        'password_reset_tokens', 'migrations'
    ]

    col_widths = [Inches(1.4), Inches(1.3), Inches(1.7), Inches(2.6)]

    for idx, t_name in enumerate(table_order, start=1):
        if t_name not in db_meta:
            continue

        info = TABLE_INFO.get(t_name, {})
        t_title = info.get('title', f"Bảng {t_name}")
        t_desc = info.get('desc', '')
        col_dict = info.get('cols', {})

        # Heading matching Image 1: "Bảng 1: Bảng users (Quản lý tài khoản người dùng)"
        p_head = doc.add_paragraph()
        p_head.paragraph_format.space_before = Pt(12)
        p_head.paragraph_format.space_after = Pt(2)
        r_head = p_head.add_run(f"Bảng {idx}: Bảng {t_name} ({t_title})")
        r_head.font.name = "Times New Roman"
        r_head.font.size = Pt(12.5)
        r_head.font.bold = True
        r_head.font.color.rgb = RGBColor(0, 0, 0)

        # Purpose line matching Image 1: "Mục đích: Lưu trữ thông tin..."
        if t_desc:
            p_desc = doc.add_paragraph()
            p_desc.paragraph_format.space_before = Pt(0)
            p_desc.paragraph_format.space_after = Pt(6)
            r_desc = p_desc.add_run(f"Mục đích: {t_desc}")
            r_desc.font.name = "Times New Roman"
            r_desc.font.size = Pt(11)
            r_desc.font.italic = True
            r_desc.font.color.rgb = RGBColor(0, 0, 0)

        # 4-Column Table with 100% AutoFit Window width
        tbl = doc.add_table(rows=1, cols=4)
        tbl.alignment = WD_TABLE_ALIGNMENT.LEFT
        tbl.autofit = True

        # Set Table Width = 100% (5000 in pct)
        tblPr = tbl._tbl.tblPr
        tblW = parse_xml(r'<w:tblW %s w:w="5000" w:type="pct"/>' % nsdecls('w'))
        tblPr.append(tblW)

        # Header Row
        hdr_cells = tbl.rows[0].cells
        headers = ["Tên thuộc tính", "Kiểu dữ liệu", "Ràng buộc", "Diễn giải / Ý nghĩa"]
        for i, text in enumerate(headers):
            cell = hdr_cells[i]
            cell.width = col_widths[i]
            cell.vertical_alignment = WD_ALIGN_VERTICAL.CENTER
            format_cell_borders(cell)
            p = cell.paragraphs[0]
            p.alignment = WD_ALIGN_PARAGRAPH.LEFT
            p.paragraph_format.space_before = Pt(4)
            p.paragraph_format.space_after = Pt(4)
            r = p.add_run(text)
            r.font.name = "Times New Roman"
            r.font.size = Pt(11)
            r.font.bold = True
            r.font.color.rgb = RGBColor(0, 0, 0)

        # Data Rows
        columns_data = db_meta[t_name]
        for c in columns_data:
            c_name = c['name']
            c_type = c['type']

            # Constraint text
            c_constraints = []
            if c.get('is_pk'):
                c_constraints.append("Khóa chính (PK)")
                if 'auto_increment' in c.get('constraints', '').lower():
                    c_constraints.append("tự tăng")
            elif t_name in EXPLICIT_FK and c_name in EXPLICIT_FK[t_name]:
                target = EXPLICIT_FK[t_name][c_name]
                c_constraints.append(f"Khóa ngoại (FK -> {target})")
            elif 'Unique' in c.get('constraints', ''):
                c_constraints.append("Duy nhất (Unique)")

            if not c.get('is_pk'):
                if 'NOT NULL' in c.get('constraints', ''):
                    c_constraints.append("NOT NULL")
                elif 'Nullable' in c.get('constraints', ''):
                    c_constraints.append("Nullable")

                if 'Mặc định' in c.get('constraints', ''):
                    parts = c['constraints'].split(',')
                    for part in parts:
                        if 'Mặc định:' in part:
                            c_constraints.append(part.strip())

            constraints_str = ", ".join(c_constraints) if c_constraints else "Không"
            c_desc = col_dict.get(c_name, f"Trường {c_name} của bảng {t_name}")

            row_cells = tbl.add_row().cells
            for i in range(4):
                row_cells[i].width = col_widths[i]
                row_cells[i].vertical_alignment = WD_ALIGN_VERTICAL.CENTER
                format_cell_borders(row_cells[i])

            # Cell 1: Tên thuộc tính
            p0 = row_cells[0].paragraphs[0]
            p0.paragraph_format.space_before = Pt(4)
            p0.paragraph_format.space_after = Pt(4)
            r0 = p0.add_run(c_name)
            r0.font.name = "Times New Roman"
            r0.font.size = Pt(11)
            r0.font.color.rgb = RGBColor(0, 0, 0)

            # Cell 2: Kiểu dữ liệu
            p1 = row_cells[1].paragraphs[0]
            p1.paragraph_format.space_before = Pt(4)
            p1.paragraph_format.space_after = Pt(4)
            r1 = p1.add_run(c_type)
            r1.font.name = "Times New Roman"
            r1.font.size = Pt(11)
            r1.font.color.rgb = RGBColor(0, 0, 0)

            # Cell 3: Ràng buộc
            p2 = row_cells[2].paragraphs[0]
            p2.paragraph_format.space_before = Pt(4)
            p2.paragraph_format.space_after = Pt(4)
            r2 = p2.add_run(constraints_str)
            r2.font.name = "Times New Roman"
            r2.font.size = Pt(11)
            r2.font.color.rgb = RGBColor(0, 0, 0)

            # Cell 4: Diễn giải / Ý nghĩa
            p3 = row_cells[3].paragraphs[0]
            p3.paragraph_format.space_before = Pt(4)
            p3.paragraph_format.space_after = Pt(4)
            r3 = p3.add_run(c_desc)
            r3.font.name = "Times New Roman"
            r3.font.size = Pt(11)
            r3.font.color.rgb = RGBColor(0, 0, 0)

        # Space after table
        p_sp = doc.add_paragraph()
        p_sp.paragraph_format.space_before = Pt(0)
        p_sp.paragraph_format.space_after = Pt(6)

    # Save destinations
    workspace_path = r"c:\Congnhung\TUYENDUNGVC\TUYENDUNGVIECLAM\Bang_Dac_Ta_CSDL_TopWork.docx"
    desktop_clean_path = r"C:\Users\Admin\Desktop\Bang_Dac_Ta_CSDL_TopWork_Chuan.docx"
    desktop_original_path = r"C:\Users\Admin\Desktop\Bang_Dac_Ta_CSDL_TopWork.docx"

    doc.save(workspace_path)
    print(f"Saved to workspace: {workspace_path}")

    try:
        doc.save(desktop_clean_path)
        print(f"Saved to Desktop: {desktop_clean_path}")
    except Exception as e:
        print(f"Error saving desktop clean path: {e}")

    try:
        doc.save(desktop_original_path)
        print(f"Saved to Desktop original path: {desktop_original_path}")
    except Exception as e:
        print(f"Original path on Desktop locked by Word: {e}")

if __name__ == '__main__':
    create_clean_document()
