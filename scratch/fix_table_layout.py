# -*- coding: utf-8 -*-
import json
import os
import docx
from docx import Document
from docx.shared import Inches, Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT, WD_ALIGN_VERTICAL
from docx.oxml import parse_xml
from docx.oxml.ns import nsdecls, qn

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
    'user_reports': {'user_id': 'users.id', 'resolved_by': 'users.id'},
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
            'province': 'Tỉnh / Thành phố cư trú hoặc trụ sở công ty',
            'district': 'Quận / Huyện cư trú hoặc trụ sở công ty',
            'wards': 'Phường / Xã cư trú hoặc trụ sở công ty',
            'location_detail': 'Địa chỉ chi tiết (Số nhà, tên đường...)',
            'is_open_to_work': 'Trạng thái sẵn sàng tìm việc (1: Bật, 0: Tắt)',
            'created_at': 'Thời điểm khởi tạo bản ghi dữ liệu',
            'updated_at': 'Thời điểm cập nhật bản ghi gần nhất',
        }
    },
    'companies': {
        'title': 'Hồ sơ doanh nghiệp & Nhà tuyển dụng (companies)',
        'desc': 'Lưu trữ hồ sơ pháp nhân, thông tin liên hệ, quy mô, địa chỉ và tài nguyên số của nhà tuyển dụng.',
        'cols': {
            'id': 'Mã định danh duy nhất của công ty',
            'user_id': 'Tài khoản người dùng sở hữu công ty (Khóa ngoại)',
            'company_name': 'Tên chính thức của doanh nghiệp',
            'company_email': 'Email liên hệ tuyển dụng của công ty',
            'company_phone': 'Số điện thoại liên hệ doanh nghiệp',
            'company_address': 'Địa chỉ trụ sở chính của công ty',
            'company_website': 'Trang web chính thức của công ty',
            'company_facebook': 'Đường dẫn fanpage Facebook doanh nghiệp',
            'company_description': 'Mô tả chi tiết về lịch sử và định hướng',
            'company_logo': 'Ảnh đại diện / Logo của công ty',
            'company_banner': 'Ảnh bìa thương hiệu hiển thị trang chủ',
            'company_size': 'Quy mô nhân sự (VD: 50-100 nhân viên)',
            'company_industry': 'Lĩnh vực hoạt động kinh doanh chính',
            'founded_year': 'Năm thành lập doanh nghiệp',
            'is_verified': 'Trạng thái xác thực hồ sơ (1: Đã xác thực)',
            'is_featured': 'Đánh dấu công ty nổi bật (1: Nổi bật)',
            'view_count': 'Số lượt xem trang hồ sơ doanh nghiệp',
            'status': 'Trạng thái hiển thị (1: Hoạt động, 0: Khóa)',
            'created_at': 'Thời điểm tạo hồ sơ doanh nghiệp',
            'updated_at': 'Thời điểm cập nhật hồ sơ gần nhất',
        }
    },
    'jobs': {
        'title': 'Tin tuyển dụng việc làm (jobs)',
        'desc': 'Lưu trữ toàn bộ thông tin đăng tuyển việc làm, mức lương, yêu cầu kỹ năng và quyền lợi.',
        'cols': {
            'id': 'Mã định danh duy nhất của tin tuyển dụng',
            'user_id': 'Nhà tuyển dụng đăng tin (Khóa ngoại)',
            'company_id': 'Doanh nghiệp tuyển dụng (Khóa ngoại)',
            'title': 'Tiêu đề vị trí công việc cần tuyển',
            'job_type_id': 'Hình thức làm việc (Khóa ngoại)',
            'career_id': 'Ngành nghề / Lĩnh vực tuyển dụng (Khóa ngoại)',
            'vacancy': 'Số lượng nhân sự cần tuyển dụng',
            'salary_min': 'Mức lương tối thiểu (VNĐ)',
            'salary_max': 'Mức lương tối đa (VNĐ)',
            'salary_type': 'Loại thỏa thuận lương (VND, USD, Thỏa thuận)',
            'experience': 'Yêu cầu số năm kinh nghiệm làm việc',
            'gender': 'Yêu cầu giới tính ứng viên (Nam, Nữ, Không)',
            'qualification': 'Yêu cầu trình độ bằng cấp (Đại học, Cao đẳng...)',
            'deadline': 'Hạn chót tiếp nhận hồ sơ ứng tuyển',
            'description': 'Mô tả chi tiết trách nhiệm công việc',
            'benefits': 'Quyền lợi, chế độ đãi ngộ và bảo hiểm',
            'requirements': 'Yêu cầu về kỹ năng và kinh nghiệm ứng viên',
            'location': 'Địa chỉ hoặc khu vực làm việc thực tế',
            'is_featured': 'Đánh dấu tin tuyển dụng nổi bật / Ưu tiên',
            'status': 'Trạng thái tin tuyển (1: Đang tuyển, 0: Đóng)',
            'view_count': 'Tổng số lượt người dùng xem tin việc làm',
            'created_at': 'Thời điểm đăng tin tuyển dụng',
            'updated_at': 'Thời điểm cập nhật tin tuyển dụng',
        }
    },
    'job_types': {
        'title': 'Hình thức việc làm (job_types)',
        'desc': 'Danh mục phân loại hình thức làm việc trong hệ thống.',
        'cols': {
            'id': 'Mã định danh hình thức làm việc',
            'name': 'Tên hình thức (Toàn thời gian, Bán thời gian...)',
            'status': 'Trạng thái hoạt động (1: Kích hoạt, 0: Ẩn)',
            'created_at': 'Thời điểm khởi tạo danh mục',
            'updated_at': 'Thời điểm cập nhật danh mục gần nhất',
        }
    },
    'careers': {
        'title': 'Danh mục ngành nghề (careers)',
        'desc': 'Danh mục phân loại các ngành nghề chuyên môn trong hệ thống.',
        'cols': {
            'id': 'Mã định danh ngành nghề chuyên môn',
            'name': 'Tên ngành nghề (VD: Công nghệ thông tin, Kế toán...)',
            'status': 'Trạng thái hiển thị (1: Kích hoạt, 0: Ẩn)',
            'created_at': 'Thời điểm tạo danh mục',
            'updated_at': 'Thời điểm cập nhật danh mục',
        }
    },
    'job_applications': {
        'title': 'Đơn ứng tuyển việc làm (job_applications)',
        'desc': 'Quản lý toàn bộ hồ sơ nộp đơn ứng tuyển của người tìm việc vào các tin tuyển dụng.',
        'cols': {
            'id': 'Mã định danh duy nhất của hồ sơ ứng tuyển',
            'job_id': 'Công việc được nộp hồ sơ (Khóa ngoại)',
            'user_id': 'Ứng viên nộp hồ sơ ứng tuyển (Khóa ngoại)',
            'employer_id': 'Nhà tuyển dụng tiếp nhận hồ sơ (Khóa ngoại)',
            'resume_id': 'Hồ sơ CV ứng viên dùng để ứng tuyển (Khóa ngoại)',
            'applied_date': 'Thời điểm ứng viên hoàn tất nộp hồ sơ',
            'status': 'Trạng thái xét duyệt (Đã nộp, Đã xem, Mời phỏng vấn...)',
            'cover_letter': 'Thư giới thiệu bản thân / Nguyện vọng ứng tuyển',
            'created_at': 'Thời điểm hệ thống ghi nhận hồ sơ',
            'updated_at': 'Thời điểm cập nhật tiến trình xét duyệt',
        }
    },
    'resumes': {
        'title': 'Hồ sơ năng lực & CV ứng viên (resumes)',
        'desc': 'Lưu trữ thông tin CV được tạo trực tuyến hoặc tải lên từ tệp tin đính kèm.',
        'cols': {
            'id': 'Mã định danh hồ sơ năng lực / CV',
            'user_id': 'Ứng viên sở hữu CV (Khóa ngoại)',
            'title': 'Tiêu đề hồ sơ CV (VD: CV Lập trình viên PHP)',
            'file_path': 'Đường dẫn tệp CV tải lên hệ thống (PDF/DOCX)',
            'summary': 'Mục tiêu nghề nghiệp và tóm tắt bản thân',
            'skills': 'Kỹ năng chuyên môn và thế mạnh ứng viên',
            'experience': 'Lịch sử kinh nghiệm công tác và dự án',
            'education': 'Trình độ học vấn, trường lớp và văn bằng',
            'certifications_data': 'Dữ liệu chứng chỉ chuyên môn (JSON)',
            'is_default': 'Đánh dấu hồ sơ CV chính của ứng viên (1: Chính)',
            'created_at': 'Thời điểm tạo hồ sơ CV',
            'updated_at': 'Thời điểm chỉnh sửa hồ sơ CV gần nhất',
        }
    },
    'saved_jobs': {
        'title': 'Việc làm đã lưu (saved_jobs)',
        'desc': 'Lưu lại danh sách các việc làm mà ứng viên đánh dấu quan tâm.',
        'cols': {
            'id': 'Mã định danh bản ghi lưu việc làm',
            'job_id': 'Công việc được lưu lại (Khóa ngoại)',
            'user_id': 'Ứng viên lưu tin việc làm (Khóa ngoại)',
            'created_at': 'Thời điểm lưu tin tuyển dụng',
            'updated_at': 'Thời điểm cập nhật bản ghi',
        }
    },
    'company_followers': {
        'title': 'Theo dõi doanh nghiệp (company_followers)',
        'desc': 'Quản lý việc ứng viên theo dõi doanh nghiệp để cập nhật thông báo tin mới.',
        'cols': {
            'id': 'Mã định danh bản ghi theo dõi',
            'company_id': 'Doanh nghiệp được theo dõi (Khóa ngoại)',
            'user_id': 'Ứng viên bấm theo dõi (Khóa ngoại)',
            'created_at': 'Thời điểm bắt đầu theo dõi công ty',
            'updated_at': 'Thời điểm cập nhật trạng thái theo dõi',
        }
    },
    'interviews': {
        'title': 'Lịch phỏng vấn (interviews)',
        'desc': 'Lưu trữ lịch hẹn, hình thức và biên bản đánh giá kết quả phỏng vấn ứng viên.',
        'cols': {
            'id': 'Mã định danh lịch phỏng vấn',
            'job_id': 'Công việc liên quan đến buổi phỏng vấn (Khóa ngoại)',
            'application_id': 'Đơn ứng tuyển liên quan (Khóa ngoại)',
            'candidate_id': 'Ứng viên được mời phỏng vấn (Khóa ngoại)',
            'employer_id': 'Nhà tuyển dụng chủ trì phỏng vấn (Khóa ngoại)',
            'interview_date': 'Ngày diễn ra buổi phỏng vấn',
            'interview_time': 'Thời gian bắt đầu buổi phỏng vấn',
            'interview_type': 'Hình thức phỏng vấn (Trực tiếp, Online qua Zoom/Meet)',
            'interview_location': 'Địa điểm gặp mặt hoặc đường dẫn phòng họp online',
            'notes': 'Ghi chú chuẩn bị hoặc hướng dẫn dành cho ứng viên',
            'status': 'Trạng thái lịch hẹn (Chờ duyệt, Đồng ý, Hoàn thành...)',
            'candidate_response_note': 'Phản hồi hoặc đề xuất dời lịch của ứng viên',
            'created_at': 'Thời điểm lên lịch phỏng vấn',
            'updated_at': 'Thời điểm cập nhật trạng thái phỏng vấn',
        }
    },
    'job_invitations': {
        'title': 'Lời mời ứng tuyển (job_invitations)',
        'desc': 'Ghi nhận lời mời ứng tuyển do nhà tuyển dụng chủ động gửi đến ứng viên tiềm năng.',
        'cols': {
            'id': 'Mã định danh lời mời ứng tuyển',
            'job_id': 'Công việc gửi lời mời ứng tuyển (Khóa ngoại)',
            'candidate_id': 'Ứng viên được gửi lời mời (Khóa ngoại)',
            'employer_id': 'Nhà tuyển dụng gửi lời mời (Khóa ngoại)',
            'resume_id': 'CV ứng viên được nhà tuyển dụng xem (Khóa ngoại)',
            'message': 'Nội dung thư mời và lý do phù hợp',
            'status': 'Trạng thái phản hồi của ứng viên (Chờ, Đồng ý, Từ chối)',
            'created_at': 'Thời điểm gửi lời mời ứng tuyển',
            'updated_at': 'Thời điểm ứng viên phản hồi lời mời',
        }
    },
    'job_reports': {
        'title': 'Báo cáo vi phạm việc làm (job_reports)',
        'desc': 'Tiếp nhận các báo cáo vi phạm, lừa đảo từ người dùng đối với tin tuyển dụng.',
        'cols': {
            'id': 'Mã định danh đơn báo cáo vi phạm',
            'job_id': 'Tin việc làm bị báo cáo (Khóa ngoại)',
            'user_id': 'Người dùng gửi báo cáo vi phạm (Khóa ngoại)',
            'reason': 'Lý do báo cáo (Lừa đảo, Lương ảo, Nội dung phản cảm...)',
            'status': 'Trạng thái xử lý báo cáo của Admin',
            'created_at': 'Thời điểm gửi báo cáo vi phạm',
            'updated_at': 'Thời điểm Admin hoàn tất xử lý',
        }
    },
    'profile_views': {
        'title': 'Lịch sử xem hồ sơ ứng viên (profile_views)',
        'desc': 'Ghi nhận lịch sử nhà tuyển dụng xem hồ sơ của ứng viên.',
        'cols': {
            'id': 'Mã định danh lượt xem hồ sơ',
            'employer_id': 'Nhà tuyển dụng truy cập xem hồ sơ (Khóa ngoại)',
            'candidate_id': 'Ứng viên được xem hồ sơ (Khóa ngoại)',
            'resume_id': 'Hồ sơ CV cụ thể được mở xem (Khóa ngoại)',
            'created_at': 'Thời điểm mở xem hồ sơ ứng viên',
            'updated_at': 'Thời điểm cập nhật lượt xem gần nhất',
        }
    },
    'cv_reviews': {
        'title': 'Đánh giá & Tối ưu hóa CV bằng AI (cv_reviews)',
        'desc': 'Lưu trữ điểm số đánh giá, nhận xét điểm mạnh/yếu và đề xuất cải thiện CV từ AI.',
        'cols': {
            'id': 'Mã định danh phiên đánh giá CV',
            'resume_id': 'Hồ sơ CV được phân tích (Khóa ngoại)',
            'user_id': 'Ứng viên yêu cầu phân tích CV (Khóa ngoại)',
            'score': 'Điểm chất lượng CV tổng thể do AI chấm (Thang 100)',
            'strengths': 'Nhận xét về điểm mạnh vượt trội của CV',
            'weaknesses': 'Chỉ ra các điểm yếu cần khắc phục trong CV',
            'suggestions': 'Đề xuất chi tiết để nâng cấp hồ sơ nổi bật hơn',
            'rewritten_objective': 'Đoạn mục tiêu nghề nghiệp được AI viết lại tối ưu',
            'matched_keywords_json': 'Danh sách từ khóa chuyên môn phù hợp dạng JSON',
            'missing_keywords_json': 'Danh sách từ khóa ngành nghề bị thiếu dạng JSON',
            'improvements_json': 'Kế hoạch hành động cải thiện cụ thể dạng JSON',
            'created_at': 'Thời điểm thực hiện phân tích CV qua AI',
            'updated_at': 'Thời điểm cập nhật kết quả phân tích',
        }
    },
    'mbti_results': {
        'title': 'Kết quả trắc nghiệm tính cách MBTI (mbti_results)',
        'desc': 'Lưu trữ kết quả bài kiểm tra MBTI, nhóm tính cách và định hướng nghề nghiệp.',
        'cols': {
            'id': 'Mã định danh kết quả trắc nghiệm',
            'user_id': 'Người dùng thực hiện bài test (Khóa ngoại)',
            'mbti_type': 'Mã nhóm tính cách 4 chữ cái (VD: INTJ, ENFP...)',
            'personality_name': 'Tên đại diện nhóm tính cách (VD: Nhà kiến tạo)',
            'recommended_careers': 'Danh sách ngành nghề phù hợp với nhóm tính cách',
            'description': 'Mô tả chi tiết về đặc điểm tâm lý và điểm mạnh',
            'strengths': 'Thế mạnh trong phong cách làm việc và tư duy',
            'weaknesses': 'Điểm mù cần lưu ý hoàn thiện bản thân',
            'scores': 'Tỉ lệ phần trăm các cặp đối lập (E-I, S-N, T-F, J-P)',
            'created_at': 'Thời điểm hoàn thành bài trắc nghiệm MBTI',
            'updated_at': 'Thời điểm cập nhật kết quả trắc nghiệm',
        }
    },
    'banners': {
        'title': 'Quảng cáo & Banner trang chủ (banners)',
        'desc': 'Quản lý hình ảnh banner trình chiếu quảng bá trên các trang hệ thống.',
        'cols': {
            'id': 'Mã định danh banner quảng cáo',
            'title': 'Tiêu đề biểu ngữ / Chiến dịch truyền thông',
            'image': 'Đường dẫn tệp hình ảnh banner hiển thị',
            'link': 'Đường dẫn liên kết khi người dùng nhấp vào banner',
            'status': 'Trạng thái hiển thị banner (1: Bật, 0: Tắt)',
            'order': 'Thứ tự ưu tiên sắp xếp hiển thị trên giao diện',
            'created_at': 'Thời điểm khởi tạo banner',
            'updated_at': 'Thời điểm cập nhật banner gần nhất',
        }
    },
    'articles': {
        'title': 'Cẩm nang nghề nghiệp & Tin tức (articles)',
        'desc': 'Lưu trữ bài viết cẩm nang nghề nghiệp, tin tức tuyển dụng và mẹo phỏng vấn.',
        'cols': {
            'id': 'Mã định danh bài viết',
            'title': 'Tiêu đề bài viết tin tức / Cẩm nang',
            'slug': 'Đường dẫn tĩnh thân thiện SEO của bài viết',
            'summary': 'Đoạn tóm tắt nội dung chính hiển thị xem trước',
            'content': 'Toàn bộ nội dung chi tiết bài viết (HTML/Text)',
            'image': 'Ảnh đại diện thumbnail của bài viết',
            'author': 'Tên tác giả hoặc nguồn sưu tầm bài viết',
            'views': 'Tổng lượt độc giả xem bài viết',
            'status': 'Trạng thái xuất bản (1: Công khai, 0: Bản nháp)',
            'created_at': 'Thời điểm đăng tải bài viết',
            'updated_at': 'Thời điểm cập nhật nội dung bài viết',
        }
    },
    'conversations': {
        'title': 'Hộp thoại trao đổi ứng viên - NTD (conversations)',
        'desc': 'Quản lý phiên chat kết nối trực tiếp giữa ứng viên và nhà tuyển dụng.',
        'cols': {
            'id': 'Mã định danh phiên hội thoại trao đổi',
            'job_id': 'Công việc liên quan đến cuộc trao đổi (Khóa ngoại)',
            'candidate_id': 'Ứng viên tham gia hội thoại (Khóa ngoại)',
            'employer_id': 'Nhà tuyển dụng tham gia hội thoại (Khóa ngoại)',
            'created_at': 'Thời điểm khởi tạo phiên chat',
            'updated_at': 'Thời điểm phát sinh tin nhắn mới nhất',
        }
    },
    'messages': {
        'title': 'Tin nhắn trao đổi (messages)',
        'desc': 'Lưu trữ nội dung chi tiết từng tin nhắn văn bản, tệp đính kèm trong hộp thoại.',
        'cols': {
            'id': 'Mã định danh tin nhắn',
            'conversation_id': 'Phiên hội thoại chứa tin nhắn (Khóa ngoại)',
            'sender_id': 'Người gửi tin nhắn (Ứng viên hoặc NTD) (Khóa ngoại)',
            'message': 'Nội dung tin nhắn trao đổi',
            'attachment': 'Đường dẫn tệp tin hoặc ảnh đính kèm tin nhắn',
            'is_read': 'Trạng thái đã đọc (1: Đã đọc, 0: Chưa xem)',
            'created_at': 'Thời điểm gửi tin nhắn',
            'updated_at': 'Thời điểm cập nhật tin nhắn',
        }
    },
    'support_conversations': {
        'title': 'Phiên trợ giúp CSKH & AI Chatbot (support_conversations)',
        'desc': 'Quản lý luồng hỗ trợ khách hàng tự động qua AI và tiếp quản bởi tư vấn viên.',
        'cols': {
            'id': 'Mã định danh phiên hỗ trợ khách hàng',
            'user_id': 'Người dùng yêu cầu hỗ trợ (Khóa ngoại)',
            'subject': 'Chủ đề hoặc vấn đề cần trợ giúp',
            'channel': 'Kênh liên hệ hỗ trợ (Web Chat, Zalo, Email)',
            'assigned_admin_id': 'Quản trị viên được phân công xử lý',
            'status': 'Tiến trình hỗ trợ (AI trả lời, Nhân viên tiếp quản, Hoàn tất)',
            'created_at': 'Thời điểm mở phiên yêu cầu hỗ trợ',
            'updated_at': 'Thời điểm phát sinh phản hồi mới nhất',
        }
    },
    'support_messages': {
        'title': 'Chi tiết tin nhắn hỗ trợ CSKH (support_messages)',
        'desc': 'Lưu trữ chi tiết các câu hỏi của người dùng và câu trả lời từ AI hoặc Admin.',
        'cols': {
            'id': 'Mã định danh tin nhắn hỗ trợ',
            'support_conversation_id': 'Phiên hỗ trợ tương ứng (Khóa ngoại)',
            'sender_id': 'Tài khoản người gửi (Khóa ngoại)',
            'sender_type': 'Loại đối tượng gửi (user: Người dùng, ai: Chatbot, admin: Tư vấn viên)',
            'message': 'Nội dung tin nhắn yêu cầu hoặc tư vấn giải đáp',
            'metadata': 'Thông tin kỹ thuật, ngữ cảnh hội thoại dạng JSON',
            'is_internal': 'Đánh dấu ghi chú nội bộ của nhân viên (1: Nội bộ)',
            'created_at': 'Thời điểm gửi phản hồi hỗ trợ',
            'updated_at': 'Thời điểm cập nhật trạng thái tin nhắn',
        }
    },
    'notifications': {
        'title': 'Thông báo hệ thống chung (notifications)',
        'desc': 'Lưu trữ các thông báo hệ thống được gửi đến tài khoản người dùng.',
        'cols': {
            'id': 'Mã UUID định danh thông báo',
            'type': 'Lớp sự kiện thông báo (JobApplied, InterviewScheduled...)',
            'notifiable_type': 'Mô hình nhận thông báo (App\\Models\\User)',
            'notifiable_id': 'Mã ID của đối tượng nhận thông báo',
            'data': 'Nội dung chi tiết thông báo dạng JSON',
            'read_at': 'Thời điểm người dùng nhấp xem thông báo',
            'created_at': 'Thời điểm phát hành thông báo',
            'updated_at': 'Thời điểm cập nhật trạng thái',
        }
    },
    'notifications_user': {
        'title': 'Thông báo dành riêng cho ứng viên (notifications_user)',
        'desc': 'Quản lý thông báo trạng thái ứng tuyển, lịch phỏng vấn và gợi ý việc làm cho ứng viên.',
        'cols': {
            'id': 'Mã định danh thông báo ứng viên',
            'user_id': 'Ứng viên nhận thông báo (Khóa ngoại)',
            'title': 'Tiêu đề thông báo tóm tắt',
            'message': 'Nội dung chi tiết thông báo gửi đến ứng viên',
            'type': 'Phân loại thông báo (Duyệt hồ sơ, Phỏng vấn, Việc phù hợp)',
            'job_notification_id': 'Liên kết đến tin tuyển dụng liên quan',
            'link': 'Đường dẫn chuyển hướng xem chi tiết khi nhấp',
            'is_read': 'Trạng thái xem thông báo (1: Đã đọc, 0: Chưa đọc)',
            'created_at': 'Thời điểm phát thông báo đến ứng viên',
            'updated_at': 'Thời điểm cập nhật trạng thái thông báo',
        }
    },
    'notifications_employer': {
        'title': 'Thông báo dành cho nhà tuyển dụng (notifications_employer)',
        'desc': 'Quản lý thông báo ứng viên nộp đơn, phản hồi lịch hẹn dành cho nhà tuyển dụng.',
        'cols': {
            'id': 'Mã định danh thông báo nhà tuyển dụng',
            'employer_id': 'Nhà tuyển dụng nhận thông báo (Khóa ngoại)',
            'title': 'Tiêu đề thông báo sự kiện',
            'message': 'Nội dung chi tiết thông báo cho nhà tuyển dụng',
            'type': 'Phân loại thông báo (Ứng viên mới, Phản hồi phỏng vấn...)',
            'job_notification_id': 'Liên kết đến tin tuyển dụng liên quan',
            'link': 'Đường dẫn chuyển hướng đến trang quản lý hồ sơ',
            'is_read': 'Trạng thái đã đọc thông báo (1: Đã đọc, 0: Chưa xem)',
            'created_at': 'Thời điểm phát sinh thông báo tuyển dụng',
            'updated_at': 'Thời điểm cập nhật trạng thái thông báo',
        }
    },
    'password_reset_tokens': {
        'title': 'Mã xác thực đặt lại mật khẩu (password_reset_tokens)',
        'desc': 'Lưu mã token bảo mật và thời hạn khi người dùng yêu cầu cấp lại mật khẩu.',
        'cols': {
            'email': 'Địa chỉ email yêu cầu cấp lại mật khẩu (Khóa chính)',
            'token': 'Chuỗi mã băm bảo mật xác thực đặt lại mật khẩu',
            'created_at': 'Thời điểm tạo yêu cầu đặt lại mật khẩu',
        }
    },
    'migrations': {
        'title': 'Nhật ký phiên bản cấu trúc CSDL (migrations)',
        'desc': 'Quản lý lịch sử thực thi các tập lệnh migration khởi tạo và nâng cấp cơ sở dữ liệu.',
        'cols': {
            'id': 'Mã định danh lần migration (Khóa chính)',
            'migration': 'Tên tệp tin migration đã thực thi',
            'batch': 'Đợt thực thi migration cùng lúc',
        }
    },
    'user_reports': {
        'title': 'Báo cáo vi phạm & Phản ánh CSKH (user_reports)',
        'desc': 'Tiếp nhận các phản ánh vi phạm, khiếu nại dịch vụ và sự cố kỹ thuật từ người dùng gửi đến Ban quản trị TopWork.',
        'cols': {
            'id': 'Mã định danh báo cáo phản ánh',
            'user_id': 'Tài khoản người dùng gửi phản ánh (Khóa ngoại)',
            'report_type': 'Phân loại vi phạm (Lừa đảo, Giả mạo, Lỗi hệ thống...)',
            'title': 'Tiêu đề tóm tắt nội dung phản ánh',
            'content': 'Nội dung chi tiết vụ việc hoặc mô tả sự cố',
            'attachment': 'Đường dẫn tệp tin hoặc hình ảnh bằng chứng đính kèm',
            'reporter_name': 'Họ và tên người gửi phản ánh',
            'reporter_email': 'Địa chỉ email liên hệ nhận phản hồi',
            'reporter_phone': 'Số điện thoại liên hệ của người gửi',
            'status': 'Tiến trình xử lý (0: Chờ tiếp nhận, 1: Đang xử lý, 2: Đã giải quyết, 3: Từ chối)',
            'admin_notes': 'Ghi chú nội bộ hoặc kết quả xác minh của Admin',
            'resolved_by': 'Quản trị viên trực tiếp thụ lý giải quyết (Khóa ngoại)',
            'resolved_at': 'Thời điểm hoàn tất giải quyết phản ánh',
            'created_at': 'Thời điểm người dùng gửi báo cáo lên hệ thống',
            'updated_at': 'Thời điểm cập nhật tiến trình xử lý',
        }
    }
}

def format_cell_borders(cell):
    tcPr = cell._tc.get_or_add_tcPr()
    borders = parse_xml(r'''
        <w:tcBorders %s>
            <w:top w:val="single" w:sz="4" w:space="0" w:color="000000"/>
            <w:left w:val="single" w:sz="4" w:space="0" w:color="000000"/>
            <w:bottom w:val="single" w:sz="4" w:space="0" w:color="000000"/>
            <w:right w:val="single" w:sz="4" w:space="0" w:color="000000"/>
        </w:tcBorders>
    ''' % nsdecls('w'))
    tcPr.append(borders)

def set_cell_margins(cell, top=60, bottom=60, left=50, right=50):
    # Padding: 50 twips = 2.5 pt (~0.035 in)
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

def generate_flawless_document(font_size=13.0, suffix="Chuan_Master"):
    doc = Document()

    # Standard A4 Portrait with 1.0 inch margins
    section = doc.sections[0]
    section.page_width = Inches(8.27)
    section.page_height = Inches(11.69)
    section.left_margin = Inches(1.0)
    section.right_margin = Inches(1.0)
    section.top_margin = Inches(1.0)
    section.bottom_margin = Inches(1.0)

    # Document Title
    p_header = doc.add_paragraph()
    p_header.paragraph_format.space_before = Pt(0)
    p_header.paragraph_format.space_after = Pt(2)
    p_header.alignment = WD_ALIGN_PARAGRAPH.CENTER
    r_hdr = p_header.add_run("2.3. Thiết kế cơ sở dữ liệu")
    r_hdr.font.name = "Times New Roman"
    r_hdr.font.size = Pt(16)
    r_hdr.font.bold = True
    r_hdr.font.color.rgb = RGBColor(0, 0, 0)

    p_sub = doc.add_paragraph()
    p_sub.paragraph_format.space_before = Pt(0)
    p_sub.paragraph_format.space_after = Pt(12)
    p_sub.alignment = WD_ALIGN_PARAGRAPH.CENTER
    r_sub = p_sub.add_run("(Cơ sở dữ liệu: 36_laravel_job | Chuẩn hóa 3NF | Tổng số: 27 bảng)")
    r_sub.font.name = "Times New Roman"
    r_sub.font.size = Pt(12)
    r_sub.font.italic = True
    r_sub.font.color.rgb = RGBColor(0, 0, 0)

    table_order = [
        'users', 'companies', 'jobs', 'job_types', 'careers',
        'job_applications', 'resumes', 'saved_jobs', 'company_followers',
        'interviews', 'job_invitations', 'job_reports', 'profile_views',
        'cv_reviews', 'mbti_results', 'banners', 'articles',
        'conversations', 'messages', 'support_conversations', 'support_messages',
        'notifications', 'notifications_user', 'notifications_employer',
        'password_reset_tokens', 'migrations', 'user_reports'
    ]

    # MATHEMATICALLY PERFECT COLUMN WIDTHS (Total = 6.27 inches = 9029 dxa):
    # Col 1: Tên trường    = 1.55 in = 2232 dxa (email_verified_at fits with room to spare)
    # Col 2: Kiểu dữ liệu  = 1.35 in = 1944 dxa (varchar(255) fits with 0.37 in room to spare! NEVER WRAPS ')'!)
    # Col 3: Ràng buộc     = 1.35 in = 1944 dxa (Khóa chính (PK), NOT NULL, FK fits cleanly)
    # Col 4: Mô tả ý nghĩa = 2.02 in = 2909 dxa (Generous description column, strictly LEFT aligned)
    # Total = 2232 + 1944 + 1944 + 2909 = 9029 dxa
    dxa_widths = [2232, 1800, 2088, 2909]
    col_widths = [Inches(1.55), Inches(1.25), Inches(1.45), Inches(2.02)]
    total_dxa = sum(dxa_widths)

    for idx, t_name in enumerate(table_order, start=1):
        if t_name not in db_meta:
            continue

        info = TABLE_INFO.get(t_name, {})
        t_title = info.get('title', f"Bảng {t_name}")
        t_desc = info.get('desc', '')
        col_dict = info.get('cols', {})

        # Caption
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

        # 4-Column Table with FIXED TABLE LAYOUT
        tbl = doc.add_table(rows=1, cols=4)
        tbl.alignment = WD_TABLE_ALIGNMENT.LEFT
        tbl.autofit = False

        tblPr = tbl._tbl.tblPr
        # 1. FIXED TABLE LAYOUT: Prevents Word from shrinking columns dynamically!
        tblPr.append(parse_xml(r'<w:tblLayout %s w:type="fixed"/>' % nsdecls('w')))
        
        # 2. Fixed total width
        tblW = tblPr.find(qn('w:tblW'))
        if tblW is not None:
            tblPr.remove(tblW)
        tblPr.append(parse_xml(r'<w:tblW %s w:w="%d" w:type="dxa"/>' % (nsdecls('w'), total_dxa)))

        # 3. Replace tblGrid with exact locked dxa widths
        tblGrid = tbl._tbl.tblGrid
        if tblGrid is not None:
            tbl._tbl.remove(tblGrid)
        grid_xml = '<w:tblGrid %s>' % nsdecls('w')
        for w in dxa_widths:
            grid_xml += f'<w:gridCol w:w="{w}"/>'
        grid_xml += '</w:tblGrid>'
        tbl._tbl.insert(tbl._tbl.index(tblPr) + 1, parse_xml(grid_xml))

        # Header Row
        hdr_cells = tbl.rows[0].cells
        headers = ["Tên trường", "Kiểu dữ liệu", "Ràng buộc", "Mô tả ý nghĩa"]
        for i, text in enumerate(headers):
            cell = hdr_cells[i]
            cell.width = col_widths[i]
            # Set explicit cell width in XML
            tcPr = cell._tc.get_or_add_tcPr()
            tcW = tcPr.find(qn('w:tcW'))
            if tcW is not None:
                tcPr.remove(tcW)
            tcPr.append(parse_xml(r'<w:tcW %s w:w="%d" w:type="dxa"/>' % (nsdecls('w'), dxa_widths[i])))

            cell.vertical_alignment = WD_ALIGN_VERTICAL.CENTER
            format_cell_borders(cell)
            set_cell_margins(cell, top=80, bottom=80, left=50, right=50)

            p = cell.paragraphs[0]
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

            # Simplify enum display in type column to keep it clean
            if c_type.startswith("enum("):
                c_type_display = "enum"
            else:
                c_type_display = c_type

            # Constraints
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

            # If enum, add possible values into description or constraints
            if c_type.startswith("enum(") and "Gồm:" not in c_desc:
                enum_vals = c_type.replace("enum(", "").rstrip(")")
                c_desc = f"{c_desc} (Gồm các giá trị: {enum_vals})"

            row = tbl.add_row()
            trPr = row._tr.get_or_add_trPr()
            trPr.append(parse_xml(r'<w:cantSplit %s/>' % nsdecls('w')))

            row_cells = row.cells
            for i in range(4):
                row_cells[i].width = col_widths[i]
                tcPr = row_cells[i]._tc.get_or_add_tcPr()
                tcW = tcPr.find(qn('w:tcW'))
                if tcW is not None:
                    tcPr.remove(tcW)
                tcPr.append(parse_xml(r'<w:tcW %s w:w="%d" w:type="dxa"/>' % (nsdecls('w'), dxa_widths[i])))

                row_cells[i].vertical_alignment = WD_ALIGN_VERTICAL.CENTER
                format_cell_borders(row_cells[i])
                set_cell_margins(row_cells[i], top=70, bottom=70, left=50, right=50)

            row_data = [c_name, c_type_display, constraints_str, c_desc]
            alignments = [
                WD_ALIGN_PARAGRAPH.LEFT,
                WD_ALIGN_PARAGRAPH.CENTER,
                WD_ALIGN_PARAGRAPH.LEFT,
                WD_ALIGN_PARAGRAPH.LEFT
            ]

            for i, val in enumerate(row_data):
                p = row_cells[i].paragraphs[0]
                p.alignment = alignments[i]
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

    file_name = f"CSDL_TopWork_{suffix}.docx"
    destinations = [
        os.path.join(r"c:\Congnhung\TUYENDUNGVC\TUYENDUNGVIECLAM", file_name),
        os.path.join(r"d:\ảnh dồ ánnnn", file_name),
    ]

    for dest in destinations:
        try:
            doc.save(dest)
            print(f"SUCCESS: Saved to {dest}")
        except Exception as e:
            print(f"FAILED saving to {dest}: {e}")

if __name__ == '__main__':
    # Generate 13pt and 14pt with LOCKED FIXED table layout
    generate_flawless_document(font_size=13.0, suffix="Chuan_Master_13pt")
    generate_flawless_document(font_size=14.0, suffix="Chuan_Master_14pt")
