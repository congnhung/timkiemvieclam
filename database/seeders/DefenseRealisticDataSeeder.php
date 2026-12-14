<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Interview;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\JobOffer;
use App\Models\Resume;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DefenseRealisticDataSeeder extends Seeder
{
    public function run(): void
    {
        $passwordHash = Hash::make('12345678');

        $this->command?->info('1/4 Updating real logos for existing major companies...');
        $this->updateExistingCompanyLogos();

        $this->command?->info('2/4 Seeding 24 real companies and ~96 real jobs across industries...');
        $this->seedRealCompaniesAndJobs($passwordHash);

        $this->command?->info('3/4 Seeding dedicated 1-company / 1-job / 120-CV load-test scenario...');
        $this->seedDefense120ApplicantsScenario($passwordHash);

        $this->command?->info('4/4 Seeding 40 additional multi-industry candidates & CVs...');
        $this->seedMultiIndustryCandidates($passwordHash);

        $this->command?->info('DefenseRealisticDataSeeder completed successfully!');
    }

    private function updateExistingCompanyLogos(): void
    {
        $existingLogos = [
            'FPT' => ['logo_fpt.png', 'Thành phố Hà Nội', 'Tòa nhà FPT Tower, Số 10 Phạm Văn Bạch, Cầu Giấy, Hà Nội'],
            'Viettel' => ['logo_viettel.png', null, null],
            'VNG' => ['logo_vng.png', null, null],
            'Techcombank' => ['logo_techcombank.png', null, null],
            'Shopee' => ['logo_shopee.png', null, null],
            'Vingroup' => ['logo_vingroup.png', null, null],
            'Grab' => ['logo_grab.png', null, null],
            'MB Bank' => ['logo_mbbank.png', null, null],
            'MISA' => ['logo_misa.png', null, null],
            'VNPT' => ['logo_vnpt.png', null, null],
            'Tiki' => ['logo_tiki.png', null, null],
            'KMS' => ['logo_kms.png', null, null],
            'Masan' => ['logo_masan.png', null, null],
            'Vinamilk' => ['logo_vinamilk.png', null, null],
            'Bosch' => ['logo_bosch.png', null, null],
            'Sun Group' => ['logo_sungroup.png', null, null],
            'Sanofi' => ['logo_sanofi.png', null, null],
            'SSI' => ['logo_ssi.png', null, null],
            'Giao Hàng Nhanh' => ['logo_ghn.png', null, null],
            'Central Retail' => ['logo_centralretail.png', null, null],
            'Vietnam Post' => ['logo_vnpost.png', null, null],
            'DOJI' => ['logo_doji.png', null, null],
        ];

        foreach ($existingLogos as $keyword => [$logoFile, $fixProvince, $fixAddress]) {
            $company = Company::where('company_name', 'LIKE', "%{$keyword}%")->first();
            if (!$company) {
                continue;
            }
            $update = ['image' => $logoFile];
            if ($fixProvince !== null) {
                $update['province'] = $fixProvince;
                $update['location_detail'] = $fixAddress;
            }
            User::where('id', $company->user_id)->update($update);
        }
    }

    private function seedRealCompaniesAndJobs(string $passwordHash): void
    {
        $companies = [
            [
                'email' => 'hr.vietcombank@topwork.vn',
                'fullname' => 'Ban Tổ chức và Nhân sự Vietcombank',
                'mobile' => '02439343137',
                'image' => 'logo_vietcombank.png',
                'province' => 'Thành phố Hà Nội',
                'district' => 'Quận Hoàn Kiếm',
                'wards' => 'Phường Lý Thái Tổ',
                'address' => '198 Trần Quang Khải, Hoàn Kiếm, Hà Nội',
                'company_name' => 'Ngân hàng TMCP Ngoại thương Việt Nam (Vietcombank)',
                'tax_code' => '0100112437',
                'website' => 'https://www.vietcombank.com.vn',
                'size' => '1000+ nhân viên',
                'industry' => 'Ngân hàng / Tài chính',
                'description' => 'Vietcombank là ngân hàng thương mại hàng đầu tại Việt Nam với mạng lưới rộng khắp, tiên phong chuyển đổi số ngân hàng và dịch vụ tài chính hiện đại.',
                'jobs' => [
                    ['Chuyên viên Quan hệ Khách hàng Doanh nghiệp', 32, 'Phòng Kinh doanh / Sales', 1, '18.000.000 - 30.000.000 VNĐ', 'Nhân viên', '2', 5, 1],
                    ['Kỹ sư Phát triển Hệ thống Core Banking (Java / Spring)', 13, 'Khối Công nghệ & IT', 1, '25.000.000 - 45.000.000 VNĐ', 'Chuyên viên', '3', 4, 1],
                    ['Chuyên viên Thẩm định Rủi ro Tín dụng', 45, 'Phòng Tài chính - Kế toán', 1, '20.000.000 - 32.000.000 VNĐ', 'Chuyên viên', '2', 3, 0],
                    ['Giao dịch viên Ngân hàng (Chấp nhận sinh viên mới ra trường)', 32, 'Phòng Chăm sóc Khách hàng', 1, '12.000.000 - 18.000.000 VNĐ', 'Nhân viên', '0', 10, 0],
                ],
            ],
            [
                'email' => 'hr.bidv@topwork.vn',
                'fullname' => 'Ban Quản lý Nhân lực BIDV',
                'mobile' => '02422205544',
                'image' => 'logo_bidv.png',
                'province' => 'Thành phố Hà Nội',
                'district' => 'Quận Hoàn Kiếm',
                'wards' => 'Phường Lý Thái Tổ',
                'address' => 'Tháp BIDV, 194 Trần Quang Khải, Hoàn Kiếm, Hà Nội',
                'company_name' => 'Ngân hàng TMCP Đầu tư và Phát triển Việt Nam (BIDV)',
                'tax_code' => '0100150619',
                'website' => 'https://www.bidv.com.vn',
                'size' => '1000+ nhân viên',
                'industry' => 'Ngân hàng / Tài chính',
                'description' => 'BIDV là định chế tài chính lâu đời và có quy mô tổng tài sản lớn nhất Việt Nam, dẫn đầu trong đầu tư phát triển hạ tầng và ngân hàng số.',
                'jobs' => [
                    ['Chuyên viên Phân tích Dữ liệu Ngân hàng số (Data Analyst)', 13, 'Khối Công nghệ & IT', 1, '22.000.000 - 35.000.000 VNĐ', 'Chuyên viên', '2', 3, 1],
                    ['Chuyên viên Quản lý Khách hàng Cá nhân', 32, 'Phòng Kinh doanh / Sales', 1, '15.000.000 - 25.000.000 VNĐ', 'Nhân viên', '1', 8, 0],
                    ['Chuyên viên Pháp chế Ngân hàng & Xử lý nợ', 39, 'Khối Nghiệp vụ & Chuyên môn', 1, '18.000.000 - 28.000.000 VNĐ', 'Chuyên viên', '2', 3, 0],
                    ['Chuyên viên Kế toán Tổng hợp Chi nhánh', 25, 'Phòng Tài chính - Kế toán', 1, '16.000.000 - 24.000.000 VNĐ', 'Nhân viên', '2', 4, 0],
                ],
            ],
            [
                'email' => 'hr.vpbank@topwork.vn',
                'fullname' => 'Khối Quản trị Nguồn nhân lực VPBank',
                'mobile' => '02439288869',
                'image' => 'logo_vpbank.png',
                'province' => 'Thành phố Hà Nội',
                'district' => 'Quận Đống Đa',
                'wards' => 'Phường Láng Hạ',
                'address' => '89 Láng Hạ, Đống Đa, Hà Nội',
                'company_name' => 'Ngân hàng TMCP Việt Nam Thịnh Vượng (VPBank)',
                'tax_code' => '0100233583',
                'website' => 'https://www.vpbank.com.vn',
                'size' => '1000+ nhân viên',
                'industry' => 'Ngân hàng / Tài chính',
                'description' => 'VPBank nằm trong nhóm ngân hàng tư nhân lớn nhất Việt Nam với chiến lược ngân hàng số VPBank NEO và văn hóa làm việc năng động.',
                'jobs' => [
                    ['Senior Backend Engineer (Java / Microservices / Kafka)', 13, 'Khối Công nghệ & IT', 1, '30.000.000 - 50.000.000 VNĐ', 'Senior', '3', 4, 1],
                    ['Chuyên viên Digital Marketing Thẻ tín dụng', 49, 'Phòng Marketing & Truyền thông', 1, '16.000.000 - 26.000.000 VNĐ', 'Chuyên viên', '2', 3, 0],
                    ['Chuyên viên Tư vấn Tài chính Cá nhân (RM)', 32, 'Phòng Kinh doanh / Sales', 1, '14.000.000 - 28.000.000 VNĐ', 'Nhân viên', '1', 10, 0],
                    ['Chuyên viên Kiểm toán Nội bộ CNTT', 25, 'Phòng Tài chính - Kế toán', 1, '22.000.000 - 35.000.000 VNĐ', 'Chuyên viên', '3', 2, 0],
                ],
            ],
            [
                'email' => 'hr.acb@topwork.vn',
                'fullname' => 'Phòng Thu hút Nhân tài ACB',
                'mobile' => '02839290999',
                'image' => 'logo_acb.png',
                'province' => 'Thành phố Hồ Chí Minh',
                'district' => 'Quận 3',
                'wards' => 'Phường Võ Thị Sáu',
                'address' => '442 Nguyễn Thị Minh Khai, Phường 5, Quận 3, TP.HCM',
                'company_name' => 'Ngân hàng TMCP Á Châu (ACB)',
                'tax_code' => '0301452923',
                'website' => 'https://acb.com.vn',
                'size' => '1000+ nhân viên',
                'industry' => 'Ngân hàng / Tài chính',
                'description' => 'Ngân hàng TMCP Á Châu (ACB) nổi bật với chất lượng dịch vụ khách hàng xuất sắc, quản trị rủi ro an toàn và nền tảng ngân hàng số ACB ONE.',
                'jobs' => [
                    ['Kỹ sư Mobile App (Flutter / React Native - ACB ONE)', 13, 'Khối Công nghệ & IT', 1, '24.000.000 - 40.000.000 VNĐ', 'Chuyên viên', '2', 3, 1],
                    ['Chuyên viên Chăm sóc Khách hàng Ưu tiên (ACB Privilege)', 16, 'Phòng Chăm sóc Khách hàng', 1, '15.000.000 - 25.000.000 VNĐ', 'Chuyên viên', '1', 6, 0],
                    ['Chuyên viên Tài trợ Thương mại & Thanh toán Quốc tế', 32, 'Khối Nghiệp vụ & Chuyên môn', 1, '18.000.000 - 28.000.000 VNĐ', 'Chuyên viên', '2', 3, 0],
                    ['Thực tập sinh Ngân hàng Tài năng ACB NextGen', 31, 'Phòng Nhân sự - Hành chính', 2, '5.000.000 - 7.000.000 VNĐ', 'Thực tập sinh', '0', 15, 0],
                ],
            ],
            [
                'email' => 'hr.momo@topwork.vn',
                'fullname' => 'MoMo Talent Acquisition',
                'mobile' => '02854147666',
                'image' => 'logo_momo.png',
                'province' => 'Thành phố Hồ Chí Minh',
                'district' => 'Quận 7',
                'wards' => 'Phường Tân Phú',
                'address' => 'Tòa nhà Phú Mỹ Hưng, Số 8 Hoàng Văn Thái, Quận 7, TP.HCM',
                'company_name' => 'Công ty Cổ phần Dịch vụ Di động Trực tuyến (MoMo)',
                'tax_code' => '0305289153',
                'website' => 'https://momo.vn',
                'size' => '1000+ nhân viên',
                'industry' => 'Công nghệ tài chính (Fintech)',
                'description' => 'MoMo là siêu ứng dụng tài chính hàng đầu Việt Nam phục vụ hơn 30 triệu người dùng, tiên phong ứng dụng AI và dữ liệu lớn trong thanh toán số.',
                'jobs' => [
                    ['Senior Product Designer (UI/UX Fintech)', 33, 'Phòng Thiết kế & Sáng tạo', 1, '28.000.000 - 45.000.000 VNĐ', 'Senior', '3', 2, 1],
                    ['AI / Machine Learning Engineer (Credit Scoring)', 13, 'Khối Công nghệ & IT', 1, '35.000.000 - 60.000.000 VNĐ', 'Senior', '3', 3, 1],
                    ['QA Automation Engineer (Mobile & API)', 41, 'Khối Công nghệ & IT', 1, '20.000.000 - 32.000.000 VNĐ', 'Chuyên viên', '2', 4, 0],
                    ['Growth Marketing Specialist', 49, 'Phòng Marketing & Truyền thông', 1, '18.000.000 - 28.000.000 VNĐ', 'Chuyên viên', '2', 3, 0],
                ],
            ],
            [
                'email' => 'hr.cmc@topwork.vn',
                'fullname' => 'Ban Nhân sự Tập đoàn Công nghệ CMC',
                'mobile' => '02437958668',
                'image' => 'logo_cmc.png',
                'province' => 'Thành phố Hà Nội',
                'district' => 'Quận Cầu Giấy',
                'wards' => 'Phường Dịch Vọng Hậu',
                'address' => 'Tòa nhà CMC, Số 11 Duy Tân, Cầu Giấy, Hà Nội',
                'company_name' => 'Tập đoàn Công nghệ CMC (CMC Corporation)',
                'tax_code' => '0100244112',
                'website' => 'https://www.cmc.com.vn',
                'size' => '1000+ nhân viên',
                'industry' => 'Công nghệ thông tin & Viễn thông',
                'description' => 'Tập đoàn Công nghệ CMC là một trong những doanh nghiệp CNTT - Viễn thông hàng đầu Việt Nam trong lĩnh vực hạ tầng số, điện toán đám mây và phần mềm quốc tế.',
                'jobs' => [
                    ['Kỹ sư Hệ thống Cloud / DevOps (AWS / Kubernetes)', 12, 'Khối Công nghệ & IT', 1, '25.000.000 - 42.000.000 VNĐ', 'Senior', '3', 4, 1],
                    ['Lập trình viên Backend PHP / Laravel (Global Delivery)', 13, 'Khối Công nghệ & IT', 1, '18.000.000 - 30.000.000 VNĐ', 'Chuyên viên', '2', 6, 1],
                    ['Kỹ sư Hạ tầng Mạng & Bảo mật (CCNP / Fortinet)', 54, 'Khối Công nghệ & IT', 1, '20.000.000 - 32.000.000 VNĐ', 'Chuyên viên', '2', 3, 0],
                    ['Chuyên viên Kinh doanh Giải pháp Doanh nghiệp B2B', 3, 'Phòng Kinh doanh / Sales', 1, '16.000.000 - 35.000.000 VNĐ', 'Chuyên viên', '2', 5, 0],
                ],
            ],
            [
                'email' => 'hr.rikkeisoft@topwork.vn',
                'fullname' => 'Phòng Tuyển dụng Rikkeisoft',
                'mobile' => '02436231685',
                'image' => 'logo_rikkeisoft.png',
                'province' => 'Thành phố Hà Nội',
                'district' => 'Quận Nam Từ Liêm',
                'wards' => 'Phường Mễ Trì',
                'address' => 'Tầng 21, Tòa nhà Handico, Phạm Hùng, Nam Từ Liêm, Hà Nội',
                'company_name' => 'Công ty Cổ phần Rikkeisoft',
                'tax_code' => '0105850693',
                'website' => 'https://rikkeisoft.com',
                'size' => '1000+ nhân viên',
                'industry' => 'CNTT - Phần mềm',
                'description' => 'Rikkeisoft là công ty công nghệ hàng đầu Việt Nam chuyên cung cấp dịch vụ phát triển phần mềm, chuyển đổi số và AI cho thị trường Nhật Bản, Mỹ và Châu Âu.',
                'jobs' => [
                    ['Kỹ sư Cầu nối Tiếng Nhật (BrSE - N2 trở lên)', 10, 'Khối Công nghệ & IT', 1, '35.000.000 - 60.000.000 VNĐ', 'Senior', '3', 5, 1],
                    ['Lập trình viên Frontend ReactJS / Next.js', 13, 'Khối Công nghệ & IT', 1, '18.000.000 - 32.000.000 VNĐ', 'Chuyên viên', '2', 6, 1],
                    ['Chuyên viên Kiểm thử Phần mềm (Manual / Automation Tester)', 41, 'Khối Công nghệ & IT', 1, '14.000.000 - 24.000.000 VNĐ', 'Nhân viên', '1', 5, 0],
                    ['Chuyên viên Tuyển dụng CNTT (IT Recruiter)', 35, 'Phòng Nhân sự - Hành chính', 1, '13.000.000 - 22.000.000 VNĐ', 'Chuyên viên', '1', 3, 0],
                ],
            ],
            [
                'email' => 'hr.nashtech@topwork.vn',
                'fullname' => 'NashTech Vietnam Recruitment',
                'mobile' => '02838106200',
                'image' => 'logo_nashtech.png',
                'province' => 'Thành phố Hồ Chí Minh',
                'district' => 'Quận Tân Bình',
                'wards' => 'Phường 13',
                'address' => 'Tòa nhà Etown 1, 364 Cộng Hòa, Tân Bình, TP.HCM',
                'company_name' => 'Công ty TNHH NashTech Việt Nam',
                'tax_code' => '0302226681',
                'website' => 'https://www.nashtechglobal.com',
                'size' => '1000+ nhân viên',
                'industry' => 'CNTT - Phần mềm',
                'description' => 'NashTech là tập đoàn công nghệ quốc tế đến từ Anh Quốc chuyên cung cấp giải pháp phần mềm, dữ liệu, AI và quy trình kinh doanh toàn cầu.',
                'jobs' => [
                    ['Senior .NET / C# Software Engineer (Azure Cloud)', 13, 'Khối Công nghệ & IT', 1, '30.000.000 - 50.000.000 VNĐ', 'Senior', '3', 5, 1],
                    ['QA Lead / Automation Test Engineer (Playwright / Selenium)', 41, 'Khối Công nghệ & IT', 1, '26.000.000 - 42.000.000 VNĐ', 'Trưởng nhóm', '4', 2, 0],
                    ['Business Analyst (Tiếng Anh tốt - Dự án UK/US)', 13, 'Khối Công nghệ & IT', 1, '22.000.000 - 38.000.000 VNĐ', 'Chuyên viên', '2', 4, 0],
                    ['UI/UX Designer (Enterprise Web Apps)', 33, 'Phòng Thiết kế & Sáng tạo', 1, '20.000.000 - 34.000.000 VNĐ', 'Chuyên viên', '2', 2, 0],
                ],
            ],
            [
                'email' => 'hr.zalopay@topwork.vn',
                'fullname' => 'ZaloPay Talent Team',
                'mobile' => '02839623888',
                'image' => 'logo_zalopay.png',
                'province' => 'Thành phố Hồ Chí Minh',
                'district' => 'Quận 7',
                'wards' => 'Phường Tân Thuận Đông',
                'address' => 'VNG Campus, Z06 Đường số 13, KCX Tân Thuận, Quận 7, TP.HCM',
                'company_name' => 'Công ty Cổ phần Zion (ZaloPay)',
                'tax_code' => '0304287483',
                'website' => 'https://zalopay.vn',
                'size' => '500 - 1000 nhân viên',
                'industry' => 'Công nghệ tài chính (Fintech)',
                'description' => 'ZaloPay là nền tảng thanh toán điện tử hàng đầu Việt Nam trực thuộc hệ sinh thái VNG, cung cấp giải pháp thanh toán QR đa năng và tài chính cá nhân.',
                'jobs' => [
                    ['Backend Software Engineer (Go / Java - High Traffic)', 13, 'Khối Công nghệ & IT', 1, '28.000.000 - 48.000.000 VNĐ', 'Senior', '3', 4, 1],
                    ['Chuyên viên Đối soát & Vận hành Thanh toán', 45, 'Phòng Tài chính - Kế toán', 1, '14.000.000 - 20.000.000 VNĐ', 'Nhân viên', '1', 3, 0],
                    ['Performance Marketing Executive', 49, 'Phòng Marketing & Truyền thông', 1, '16.000.000 - 25.000.000 VNĐ', 'Chuyên viên', '2', 3, 0],
                    ['Chuyên viên Hỗ trợ Đối tác Thương mại (Merchant Support)', 16, 'Phòng Chăm sóc Khách hàng', 1, '12.000.000 - 17.000.000 VNĐ', 'Nhân viên', '1', 5, 0],
                ],
            ],
            [
                'email' => 'hr.samsung@topwork.vn',
                'fullname' => 'Phòng Tuyển dụng Samsung Việt Nam',
                'mobile' => '02223696888',
                'image' => 'logo_samsung.png',
                'province' => 'Tỉnh Bắc Ninh',
                'district' => 'Huyện Yên Phong',
                'wards' => 'Xã Yên Trung',
                'address' => 'Khu công nghiệp Yên Phong, Bắc Ninh',
                'company_name' => 'Công ty TNHH Samsung Electronics Việt Nam',
                'tax_code' => '2300325764',
                'website' => 'https://www.samsungcareers.com.vn',
                'size' => '1000+ nhân viên',
                'industry' => 'Điện tử / Sản xuất công nghệ cao',
                'description' => 'Samsung Electronics Việt Nam là tổ hợp sản xuất và nghiên cứu phát triển (R&D) thiết bị di động, điện tử công nghệ cao lớn nhất của tập đoàn Samsung toàn cầu.',
                'jobs' => [
                    ['Kỹ sư Điện - Điện tử / Tự động hóa Dây chuyền', 20, 'Khối Sản xuất & Kỹ thuật', 1, '18.000.000 - 28.000.000 VNĐ', 'Chuyên viên', '1', 10, 1],
                    ['Kỹ sư Quản lý Chất lượng Sản xuất (QA/QC Engineer)', 41, 'Khối Sản xuất & Kỹ thuật', 1, '16.000.000 - 25.000.000 VNĐ', 'Nhân viên', '1', 8, 0],
                    ['Kỹ sư Cơ khí Chế tạo Khuôn mẫu (CNC)', 28, 'Khối Sản xuất & Kỹ thuật', 1, '17.000.000 - 26.000.000 VNĐ', 'Chuyên viên', '2', 6, 0],
                    ['Kỹ sư Phần mềm Nhúng C/C++ (Samsung R&D)', 13, 'Khối Công nghệ & IT', 1, '22.000.000 - 38.000.000 VNĐ', 'Chuyên viên', '1', 8, 1],
                ],
            ],
            [
                'email' => 'hr.tgdd@topwork.vn',
                'fullname' => 'Ban Tuyển dụng Thế Giới Di Động (MWG)',
                'mobile' => '02838125960',
                'image' => 'logo_tgdd.png',
                'province' => 'Thành phố Hồ Chí Minh',
                'district' => 'Thành phố Thủ Đức',
                'wards' => 'Phường Tân Phú',
                'address' => 'Tòa nhà MWG, Lô T2-1.2 Đường D1, Khu Công nghệ cao, TP. Thủ Đức, TP.HCM',
                'company_name' => 'Công ty Cổ phần Đầu tư Thế Giới Di Động (MWG)',
                'tax_code' => '0306731335',
                'website' => 'https://vieclam.thegioididong.com',
                'size' => '1000+ nhân viên',
                'industry' => 'Bán lẻ / Thương mại',
                'description' => 'Thế Giới Di Động (MWG) là nhà bán lẻ số 1 Việt Nam sở hữu các chuỗi Thegioididong.com, Điện máy XANH, Bách hóa XANH và An Khang.',
                'jobs' => [
                    ['Quản lý Cửa hàng Điện máy XANH / TGDĐ', 4, 'Phòng Kinh doanh / Sales', 1, '16.000.000 - 26.000.000 VNĐ', 'Trưởng nhóm', '2', 10, 1],
                    ['Lập trình viên Fullstack .NET / ReactJS (Hệ thống ERP Bán lẻ)', 13, 'Khối Công nghệ & IT', 1, '20.000.000 - 35.000.000 VNĐ', 'Chuyên viên', '2', 5, 0],
                    ['Nhân viên Tư vấn Bán hàng Công nghệ', 3, 'Phòng Kinh doanh / Sales', 1, '9.000.000 - 15.000.000 VNĐ', 'Nhân viên', '0', 25, 0],
                    ['Chuyên viên Chăm sóc Khách hàng Tổng đài', 16, 'Phòng Chăm sóc Khách hàng', 1, '10.000.000 - 14.000.000 VNĐ', 'Nhân viên', '0', 12, 0],
                ],
            ],
            [
                'email' => 'hr.pnj@topwork.vn',
                'fullname' => 'Khối Nhân sự PNJ',
                'mobile' => '02839951703',
                'image' => 'logo_pnj.png',
                'province' => 'Thành phố Hồ Chí Minh',
                'district' => 'Quận Phú Nhuận',
                'wards' => 'Phường 9',
                'address' => '170E Phan Đăng Lưu, Phường 3, Quận Phú Nhuận, TP.HCM',
                'company_name' => 'Công ty Cổ phần Vàng bạc Đá quý Phú Nhuận (PNJ)',
                'tax_code' => '0300521758',
                'website' => 'https://tuyendung.pnj.com.vn',
                'size' => '1000+ nhân viên',
                'industry' => 'Bán lẻ / Trang sức',
                'description' => 'PNJ là thương hiệu chế tác và bán lẻ trang sức hàng đầu châu Á với hệ thống hơn 400 cửa hàng toàn quốc và năng lực thiết kế sáng tạo vượt trội.',
                'jobs' => [
                    ['Chuyên viên Thiết kế Trang sức 3D (Rhino / Matrix)', 33, 'Phòng Thiết kế & Sáng tạo', 1, '16.000.000 - 26.000.000 VNĐ', 'Chuyên viên', '2', 4, 1],
                    ['Chuyên viên Quản trị Thương hiệu (Brand Executive)', 49, 'Phòng Marketing & Truyền thông', 1, '18.000.000 - 28.000.000 VNĐ', 'Chuyên viên', '2', 3, 0],
                    ['Tư vấn viên Trang sức Cao cấp tại Showroom', 4, 'Phòng Kinh doanh / Sales', 1, '11.000.000 - 18.000.000 VNĐ', 'Nhân viên', '0', 15, 0],
                    ['Chuyên viên Kế toán Chi phí & Giá thành', 25, 'Phòng Tài chính - Kế toán', 1, '15.000.000 - 22.000.000 VNĐ', 'Chuyên viên', '2', 3, 0],
                ],
            ],
            [
                'email' => 'hr.highlands@topwork.vn',
                'fullname' => 'Bộ phận Tuyển dụng Highlands Coffee',
                'mobile' => '02835127355',
                'image' => 'logo_highlands.png',
                'province' => 'Thành phố Hồ Chí Minh',
                'district' => 'Quận 1',
                'wards' => 'Phường Đa Kao',
                'address' => '125-127 Nguyễn Cơ Thạch, TP. Thủ Đức, TP.HCM',
                'company_name' => 'Công ty Cổ phần Dịch vụ Cà phê Cao Nguyên (Highlands Coffee)',
                'tax_code' => '0309965814',
                'website' => 'https://www.highlandscoffee.com.vn',
                'size' => '1000+ nhân viên',
                'industry' => 'Nhà hàng / F&B',
                'description' => 'Highlands Coffee là chuỗi cà phê thương hiệu Việt lớn nhất toàn quốc với hơn 750 cửa hàng và hệ thống vận hành chuẩn quốc tế.',
                'jobs' => [
                    ['Cửa hàng trưởng (Store Manager - F&B)', 34, 'Khối Vận hành & Logistics', 1, '14.000.000 - 22.000.000 VNĐ', 'Trưởng nhóm', '2', 12, 1],
                    ['Chuyên viên Đào tạo & Phát triển Nhân sự (L&D)', 35, 'Phòng Nhân sự - Hành chính', 1, '15.000.000 - 22.000.000 VNĐ', 'Chuyên viên', '2', 3, 0],
                    ['Chuyên viên Chuỗi cung ứng & Điều phối Kho lạnh', 51, 'Khối Vận hành & Logistics', 1, '14.000.000 - 20.000.000 VNĐ', 'Chuyên viên', '1', 4, 0],
                    ['Nhân viên Pha chế & Phục vụ (Toàn/Bán thời gian)', 34, 'Phòng Chăm sóc Khách hàng', 2, '6.500.000 - 9.500.000 VNĐ', 'Nhân viên', '0', 30, 0],
                ],
            ],
            [
                'email' => 'hr.coteccons@topwork.vn',
                'fullname' => 'Ban Nhân sự Coteccons',
                'mobile' => '02835142255',
                'image' => 'logo_coteccons.png',
                'province' => 'Thành phố Hồ Chí Minh',
                'district' => 'Quận Bình Thạnh',
                'wards' => 'Phường 17',
                'address' => '236/6 Điện Biên Phủ, Phường 17, Bình Thạnh, TP.HCM',
                'company_name' => 'Công ty Cổ phần Xây dựng Coteccons',
                'tax_code' => '0303443233',
                'website' => 'https://www.coteccons.vn',
                'size' => '1000+ nhân viên',
                'industry' => 'Xây dựng / Kiến trúc',
                'description' => 'Coteccons là tổng thầu xây dựng hàng đầu Việt Nam, đơn vị kiến tạo hàng loạt công trình biểu tượng như Landmark 81 và các khu công nghiệp chuẩn xanh ESG.',
                'jobs' => [
                    ['Kỹ sư Giám sát Thi công Xây dựng Dân dụng', 53, 'Khối Sản xuất & Kỹ thuật', 1, '18.000.000 - 30.000.000 VNĐ', 'Chuyên viên', '2', 8, 1],
                    ['Kỹ sư BIM / Kiến trúc sư Triển khai Revit', 27, 'Phòng Thiết kế & Sáng tạo', 1, '17.000.000 - 28.000.000 VNĐ', 'Chuyên viên', '2', 5, 0],
                    ['Chuyên viên An toàn Lao động Công trường (HSE)', 2, 'Khối Sản xuất & Kỹ thuật', 1, '15.000.000 - 24.000.000 VNĐ', 'Chuyên viên', '2', 6, 0],
                    ['Kỹ sư QS (Bóc tách khối lượng & Thanh quyết toán)', 53, 'Phòng Tài chính - Kế toán', 1, '18.000.000 - 28.000.000 VNĐ', 'Chuyên viên', '2', 4, 0],
                ],
            ],
            [
                'email' => 'hr.hoaphat@topwork.vn',
                'fullname' => 'Ban Tổ chức Tập đoàn Hòa Phát',
                'mobile' => '02462848666',
                'image' => 'logo_hoaphat.png',
                'province' => 'Thành phố Hà Nội',
                'district' => 'Quận Hai Bà Trưng',
                'wards' => 'Phường Nguyễn Du',
                'address' => '66 Nguyễn Du, Hai Bà Trưng, Hà Nội',
                'company_name' => 'Tập đoàn Hòa Phát (Hoa Phat Group)',
                'tax_code' => '0900189284',
                'website' => 'https://www.hoaphat.com.vn',
                'size' => '1000+ nhân viên',
                'industry' => 'Sản xuất công nghiệp / Thép',
                'description' => 'Tập đoàn Hòa Phát là nhà sản xuất thép lớn nhất Đông Nam Á, hoạt động đa ngành trong lĩnh vực gang thép, sản phẩm thép, nông nghiệp và bất động sản công nghiệp.',
                'jobs' => [
                    ['Kỹ sư Cơ khí Bảo trì Thiết bị Nhà máy Thép', 28, 'Khối Sản xuất & Kỹ thuật', 1, '16.000.000 - 26.000.000 VNĐ', 'Chuyên viên', '2', 10, 1],
                    ['Chuyên viên Xuất nhập khẩu & Thu mua Nguyên liệu Quốc tế', 56, 'Khối Vận hành & Logistics', 1, '18.000.000 - 28.000.000 VNĐ', 'Chuyên viên', '2', 4, 0],
                    ['Quản đốc Phân xưởng Sản xuất Công nghiệp', 44, 'Khối Sản xuất & Kỹ thuật', 1, '25.000.000 - 40.000.000 VNĐ', 'Quản lý', '5', 2, 0],
                    ['Chuyên viên Kế toán Thuế Tập đoàn', 25, 'Phòng Tài chính - Kế toán', 1, '16.000.000 - 24.000.000 VNĐ', 'Chuyên viên', '2', 3, 0],
                ],
            ],
            [
                'email' => 'hr.vinhomes@topwork.vn',
                'fullname' => 'Ban Nhân sự Vinhomes',
                'mobile' => '02439749350',
                'image' => 'logo_vinhomes.png',
                'province' => 'Thành phố Hà Nội',
                'district' => 'Quận Long Biên',
                'wards' => 'Phường Phúc Lợi',
                'address' => 'Tòa nhà văn phòng Symphony, Vinhomes Riverside, Long Biên, Hà Nội',
                'company_name' => 'Công ty Cổ phần Vinhomes',
                'tax_code' => '0102671977',
                'website' => 'https://vinhomes.vn',
                'size' => '1000+ nhân viên',
                'industry' => 'Bất động sản',
                'description' => 'Vinhomes là thương hiệu bất động sản số 1 Việt Nam, phát triển các đại đô thị thông minh đẳng cấp quốc tế trên khắp cả nước.',
                'jobs' => [
                    ['Chuyên viên Kinh doanh Bất động sản Dự án Đại đô thị', 8, 'Phòng Kinh doanh / Sales', 1, '15.000.000 - 50.000.000 VNĐ', 'Nhân viên', '1', 15, 1],
                    ['Chuyên viên Pháp lý Dự án Bất động sản', 39, 'Khối Nghiệp vụ & Chuyên môn', 1, '20.000.000 - 32.000.000 VNĐ', 'Chuyên viên', '2', 3, 0],
                    ['Chuyên viên Truyền thông Sự kiện & Marketing Dự án', 49, 'Phòng Marketing & Truyền thông', 1, '17.000.000 - 26.000.000 VNĐ', 'Chuyên viên', '2', 4, 0],
                    ['Trưởng Ban Quản lý Vận hành Khu đô thị', 42, 'Khối Vận hành & Logistics', 1, '28.000.000 - 42.000.000 VNĐ', 'Quản lý', '5', 2, 0],
                ],
            ],
            [
                'email' => 'hr.vietnamairlines@topwork.vn',
                'fullname' => 'Ban Tổ chức Nhân lực Vietnam Airlines',
                'mobile' => '02438732732',
                'image' => 'logo_vietnamairlines.png',
                'province' => 'Thành phố Hà Nội',
                'district' => 'Quận Long Biên',
                'wards' => 'Phường Bồ Đề',
                'address' => '200 Nguyễn Sơn, Phường Bồ Đề, Long Biên, Hà Nội',
                'company_name' => 'Tổng Công ty Hàng không Việt Nam (Vietnam Airlines)',
                'tax_code' => '0100107518',
                'website' => 'https://www.vietnamairlines.com',
                'size' => '1000+ nhân viên',
                'industry' => 'Hàng không / Du lịch',
                'description' => 'Vietnam Airlines là Hãng hàng không Quốc gia Việt Nam đạt tiêu chuẩn quốc tế 4 sao, kết nối hơn 100 đường bay nội địa và quốc tế.',
                'jobs' => [
                    ['Chuyên viên Điều hành Khai thác Bay & Mặt đất', 51, 'Khối Vận hành & Logistics', 1, '18.000.000 - 28.000.000 VNĐ', 'Chuyên viên', '2', 5, 1],
                    ['Nhân viên Phục vụ Hành khách Mặt đất (Sân bay Nội Bài)', 16, 'Phòng Chăm sóc Khách hàng', 1, '13.000.000 - 20.000.000 VNĐ', 'Nhân viên', '0', 12, 0],
                    ['Kỹ sư Bảo dưỡng Tàu bay (Cơ khí Hàng không)', 28, 'Khối Sản xuất & Kỹ thuật', 1, '22.000.000 - 38.000.000 VNĐ', 'Chuyên viên', '2', 6, 0],
                    ['Chuyên viên Phát triển Sản phẩm Du lịch & Bán vé Quốc tế', 18, 'Phòng Kinh doanh / Sales', 1, '16.000.000 - 25.000.000 VNĐ', 'Chuyên viên', '2', 4, 0],
                ],
            ],
            [
                'email' => 'hr.vietjet@topwork.vn',
                'fullname' => 'Vietjet Air Careers',
                'mobile' => '02835471866',
                'image' => 'logo_vietjet.png',
                'province' => 'Thành phố Hồ Chí Minh',
                'district' => 'Quận Tân Bình',
                'wards' => 'Phường 2',
                'address' => '60A Trường Sơn, Phường 2, Tân Bình, TP.HCM',
                'company_name' => 'Công ty Cổ phần Hàng không Vietjet (Vietjet Air)',
                'tax_code' => '0102325399',
                'website' => 'https://careers.vietjetair.com',
                'size' => '1000+ nhân viên',
                'industry' => 'Hàng không / Du lịch',
                'description' => 'Vietjet Air là hãng hàng không thế hệ mới năng động hàng đầu châu Á - Thái Bình Dương với mạng bay rộng khắp và dịch vụ số hóa hiện đại.',
                'jobs' => [
                    ['Tiếp viên Hàng không (Cabin Crew - Không yêu cầu kinh nghiệm)', 18, 'Phòng Chăm sóc Khách hàng', 1, '20.000.000 - 35.000.000 VNĐ', 'Nhân viên', '0', 20, 1],
                    ['Chuyên viên Thương mại Điện tử & Đặt vé Trực tuyến', 49, 'Phòng Marketing & Truyền thông', 1, '16.000.000 - 26.000.000 VNĐ', 'Chuyên viên', '2', 4, 0],
                    ['Kỹ sư Phát triển Ứng dụng Đặt vé (NodeJS / React)', 13, 'Khối Công nghệ & IT', 1, '22.000.000 - 38.000.000 VNĐ', 'Chuyên viên', '2', 4, 0],
                    ['Chuyên viên Chăm sóc Khách hàng Đa ngôn ngữ', 16, 'Phòng Chăm sóc Khách hàng', 1, '12.000.000 - 18.000.000 VNĐ', 'Nhân viên', '1', 10, 0],
                ],
            ],
            [
                'email' => 'hr.pharmacity@topwork.vn',
                'fullname' => 'Phòng Tuyển dụng Pharmacity',
                'mobile' => '02873001800',
                'image' => 'logo_pharmacity.png',
                'province' => 'Thành phố Hồ Chí Minh',
                'district' => 'Quận 3',
                'wards' => 'Phường Võ Thị Sáu',
                'address' => '248A Nơ Trang Long, Phường 12, Bình Thạnh, TP.HCM',
                'company_name' => 'Công ty Cổ phần Dược phẩm Pharmacity',
                'tax_code' => '0311770883',
                'website' => 'https://www.pharmacity.vn',
                'size' => '1000+ nhân viên',
                'industry' => 'Dược phẩm / Chăm sóc sức khỏe',
                'description' => 'Pharmacity là chuỗi nhà thuốc bán lẻ hiện đại hàng đầu Việt Nam với hơn 900 nhà thuốc đạt chuẩn GPP phục vụ chăm sóc sức khỏe cộng đồng.',
                'jobs' => [
                    ['Dược sĩ Bán hàng Nhà thuốc (Chuẩn GPP)', 19, 'Khối Nghiệp vụ & Chuyên môn', 1, '10.000.000 - 16.000.000 VNĐ', 'Nhân viên', '0', 20, 1],
                    ['Quản lý Khu vực Chuỗi Nhà thuốc (Area Manager)', 4, 'Khối Vận hành & Logistics', 1, '25.000.000 - 38.000.000 VNĐ', 'Quản lý', '3', 3, 0],
                    ['Chuyên viên Quản lý Kho Dược phẩm GSP', 51, 'Khối Vận hành & Logistics', 1, '13.000.000 - 19.000.000 VNĐ', 'Chuyên viên', '1', 5, 0],
                    ['Chuyên viên Tuyển dụng Khối Bán lẻ & Dược sĩ', 35, 'Phòng Nhân sự - Hành chính', 1, '12.000.000 - 18.000.000 VNĐ', 'Chuyên viên', '1', 3, 0],
                ],
            ],
            [
                'email' => 'hr.vinmec@topwork.vn',
                'fullname' => 'Phòng Nhân sự Hệ thống Y tế Vinmec',
                'mobile' => '02439743556',
                'image' => 'logo_vinmec.png',
                'province' => 'Thành phố Hà Nội',
                'district' => 'Quận Hai Bà Trưng',
                'wards' => 'Phường Vĩnh Tuy',
                'address' => '458 Minh Khai, Hai Bà Trưng, Hà Nội',
                'company_name' => 'Hệ thống Y tế Vinmec (Bệnh viện Đa khoa Quốc tế Vinmec)',
                'tax_code' => '0106050554',
                'website' => 'https://www.vinmec.com',
                'size' => '1000+ nhân viên',
                'industry' => 'Y tế / Chăm sóc sức khỏe',
                'description' => 'Hệ thống Y tế Vinmec đạt chứng chỉ quốc tế JCI với đội ngũ bác sĩ chuyên gia đầu ngành và trang thiết bị y khoa tối tân.',
                'jobs' => [
                    ['Điều dưỡng Đa khoa Nội trú (Chứng chỉ hành nghề)', 58, 'Khối Nghiệp vụ & Chuyên môn', 1, '14.000.000 - 22.000.000 VNĐ', 'Chuyên viên', '1', 12, 1],
                    ['Bác sĩ Chẩn đoán Hình ảnh / Nội tổng quát', 11, 'Khối Nghiệp vụ & Chuyên môn', 1, '35.000.000 - 65.000.000 VNĐ', 'Chuyên gia', '3', 4, 1],
                    ['Dược sĩ Lâm sàng Bệnh viện', 19, 'Khối Nghiệp vụ & Chuyên môn', 1, '16.000.000 - 25.000.000 VNĐ', 'Chuyên viên', '2', 4, 0],
                    ['Chuyên viên Chăm sóc Khách hàng Quốc tế (Tiếng Anh)', 16, 'Phòng Chăm sóc Khách hàng', 1, '13.000.000 - 19.000.000 VNĐ', 'Nhân viên', '1', 6, 0],
                ],
            ],
            [
                'email' => 'hr.thtruemilk@topwork.vn',
                'fullname' => 'Ban Nhân sự Tập đoàn TH (TH true MILK)',
                'mobile' => '02383881888',
                'image' => 'logo_thtruemilk.png',
                'province' => 'Tỉnh Nghệ An',
                'district' => 'Thị xã Thái Hòa',
                'wards' => 'Xã Nghĩa Sơn',
                'address' => 'Xã Nghĩa Sơn, Huyện Nghĩa Đàn, Tỉnh Nghệ An',
                'company_name' => 'Công ty Cổ phần Thực phẩm Sữa TH (TH true MILK)',
                'tax_code' => '2901053027',
                'website' => 'https://www.thmilk.vn',
                'size' => '1000+ nhân viên',
                'industry' => 'Thực phẩm & Đồ uống / Nông nghiệp công nghệ cao',
                'description' => 'Tập đoàn TH tiên phong trong nông nghiệp công nghệ cao tại Nghệ An với thương hiệu sữa tươi sạch TH true MILK đạt chuẩn quốc tế.',
                'jobs' => [
                    ['Kỹ sư Công nghệ Thực phẩm & Kiểm định Chất lượng Sữa', 24, 'Khối Sản xuất & Kỹ thuật', 1, '15.000.000 - 24.000.000 VNĐ', 'Chuyên viên', '2', 5, 1],
                    ['Kỹ sư Nông nghiệp Công nghệ cao (Trang trại Nghĩa Đàn)', 37, 'Khối Sản xuất & Kỹ thuật', 1, '14.000.000 - 22.000.000 VNĐ', 'Chuyên viên', '1', 8, 0],
                    ['Giám sát Kinh doanh Kênh GT/MT Khu vực Bắc Trung Bộ', 3, 'Phòng Kinh doanh / Sales', 1, '18.000.000 - 30.000.000 VNĐ', 'Trưởng nhóm', '2', 4, 0],
                    ['Kỹ sư Vận hành Dây chuyền Tự động hóa Nhà máy', 44, 'Khối Sản xuất & Kỹ thuật', 1, '15.000.000 - 23.000.000 VNĐ', 'Chuyên viên', '2', 6, 0],
                ],
            ],
            [
                'email' => 'hr.thaco@topwork.vn',
                'fullname' => 'Ban Nhân sự Tập đoàn THACO AUTO',
                'mobile' => '02353567161',
                'image' => 'logo_thaco.png',
                'province' => 'Thành phố Đà Nẵng',
                'district' => 'Huyện Núi Thành',
                'wards' => 'Xã Tam Hiệp',
                'address' => 'Khu Công nghiệp Chu Lai, Đà Nẵng',
                'company_name' => 'Công ty Cổ phần Tập đoàn Trường Hải (THACO AUTO)',
                'tax_code' => '3600252847',
                'website' => 'https://thacogroup.vn',
                'size' => '1000+ nhân viên',
                'industry' => 'Ô tô / Cơ khí chế tạo',
                'description' => 'THACO AUTO là tập đoàn sản xuất, lắp ráp và phân phối ô tô hàng đầu Việt Nam với các thương hiệu KIA, Mazda, Peugeot, BMW và xe thương mại.',
                'jobs' => [
                    ['Kỹ sư Thiết kế & Cải tiến Kết cấu Ô tô (CAD/SolidWorks)', 38, 'Khối Sản xuất & Kỹ thuật', 1, '17.000.000 - 28.000.000 VNĐ', 'Chuyên viên', '2', 6, 1],
                    ['Kỹ thuật viên Sửa chữa & Chẩn đoán Điện Ô tô', 7, 'Khối Sản xuất & Kỹ thuật', 1, '12.000.000 - 20.000.000 VNĐ', 'Nhân viên', '1', 12, 0],
                    ['Tư vấn Bán hàng Showroom Ô tô KIA / Mazda', 3, 'Phòng Kinh doanh / Sales', 1, '12.000.000 - 30.000.000 VNĐ', 'Nhân viên', '1', 10, 0],
                    ['Kỹ sư Cơ khí Tự động hóa Dây chuyền Hàn - Sơn', 28, 'Khối Sản xuất & Kỹ thuật', 1, '16.000.000 - 25.000.000 VNĐ', 'Chuyên viên', '2', 5, 0],
                ],
            ],
            [
                'email' => 'hr.viettelpost@topwork.vn',
                'fullname' => 'Phòng Tuyển dụng Viettel Post',
                'mobile' => '02462660306',
                'image' => 'logo_viettelpost.png',
                'province' => 'Thành phố Hà Nội',
                'district' => 'Quận Cầu Giấy',
                'wards' => 'Phường Yên Hòa',
                'address' => 'Tòa nhà Viettel Post, Km2 Đại lộ Thăng Long, Nam Từ Liêm, Hà Nội',
                'company_name' => 'Tổng Công ty Cổ phần Bưu chính Viettel (Viettel Post)',
                'tax_code' => '0104093672',
                'website' => 'https://viettelpost.com.vn',
                'size' => '1000+ nhân viên',
                'industry' => 'Vận chuyển / Logistics',
                'description' => 'Viettel Post là doanh nghiệp chuyển phát nhanh và logistics thông minh hàng đầu Việt Nam với hệ thống chia chọn tự động bằng robot và mạng lưới 63 tỉnh thành.',
                'jobs' => [
                    ['Chuyên viên Điều phối Vận tải & Quản lý Kho thông minh', 51, 'Khối Vận hành & Logistics', 1, '15.000.000 - 24.000.000 VNĐ', 'Chuyên viên', '2', 6, 1],
                    ['Kỹ sư Phần mềm Logistics (Java / Spring Boot / GIS)', 13, 'Khối Công nghệ & IT', 1, '22.000.000 - 38.000.000 VNĐ', 'Chuyên viên', '2', 4, 0],
                    ['Chuyên viên Kinh doanh Dịch vụ Logistics B2B', 3, 'Phòng Kinh doanh / Sales', 1, '14.000.000 - 28.000.000 VNĐ', 'Nhân viên', '1', 8, 0],
                    ['Chuyên viên Chăm sóc Khách hàng Doanh nghiệp TMĐT', 16, 'Phòng Chăm sóc Khách hàng', 1, '11.000.000 - 16.000.000 VNĐ', 'Nhân viên', '1', 6, 0],
                ],
            ],
            [
                'email' => 'hr.intech@topwork.vn',
                'fullname' => 'Hồ Sỹ Long - Bộ phận Kỹ thuật Intech',
                'mobile' => '0912388668',
                'image' => 'logo_intech.png',
                'province' => 'Tỉnh Nghệ An',
                'district' => 'Thành phố Vinh',
                'wards' => 'Phường Thành Vinh',
                'address' => 'Số 31, ngõ 20, đường Nguyễn Đức Cảnh, Phường Thành Vinh, Tỉnh Nghệ An',
                'company_name' => 'Công ty Cổ phần Đầu tư và Phát triển Intech',
                'tax_code' => '2901851225',
                'website' => 'https://intech.vn',
                'size' => '50 - 100 nhân viên',
                'industry' => 'CNTT - Hạ tầng mạng & Phần mềm',
                'description' => 'Công ty Cổ phần Đầu tư và Phát triển Intech (thành lập 30/05/2016 tại Nghệ An) chuyên thi công hạ tầng mạng doanh nghiệp, cung cấp thiết bị CNTT, camera giám sát và giải pháp chuyển đổi số.',
                'jobs' => [
                    ['Kỹ sư Triển khai Hệ thống Mạng Doanh nghiệp (LAN / Wi-Fi / Firewall)', 12, 'Khối Công nghệ & IT', 1, '12.000.000 - 20.000.000 VNĐ', 'Chuyên viên', '1', 4, 1],
                    ['Lập trình viên Web PHP / Laravel (Fulltime tại TP. Vinh)', 13, 'Khối Công nghệ & IT', 1, '12.000.000 - 22.000.000 VNĐ', 'Nhân viên', '1', 3, 1],
                    ['Kỹ thuật viên Lắp đặt & Bảo trì Máy tính - Camera Giám sát', 7, 'Khối Sản xuất & Kỹ thuật', 1, '9.000.000 - 15.000.000 VNĐ', 'Nhân viên', '0', 5, 0],
                    ['Nhân viên Kinh doanh Thiết bị CNTT & Giải pháp Mạng', 3, 'Phòng Kinh doanh / Sales', 1, '10.000.000 - 20.000.000 VNĐ', 'Nhân viên', '1', 4, 0],
                ],
            ],
        ];

        $now = Carbon::now();
        foreach ($companies as $cIdx => $c) {
            $user = User::updateOrCreate(
                ['email' => $c['email']],
                [
                    'fullname' => $c['fullname'],
                    'password' => $passwordHash,
                    'image' => $c['image'],
                    'province' => $c['province'],
                    'district' => $c['district'],
                    'wards' => $c['wards'],
                    'location_detail' => $c['address'],
                    'mobile' => $c['mobile'],
                    'role' => 'employer',
                    'status' => 1,
                    'is_open_to_work' => 0,
                    'email_verified_at' => $now,
                ]
            );

            Company::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'company_name' => $c['company_name'],
                    'tax_code' => $c['tax_code'],
                    'company_website' => $c['website'],
                    'company_description' => $c['description'],
                    'company_size' => $c['size'],
                    'company_industry' => $c['industry'],
                ]
            );

            foreach ($c['jobs'] as $jIdx => $j) {
                [$title, $careerId, $dept, $jobTypeId, $salary, $level, $exp, $vacancy, $featured] = $j;
                Job::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'title' => $title,
                    ],
                    [
                        'career_id' => $careerId,
                        'department' => $dept,
                        'job_type_id' => $jobTypeId,
                        'vacancy' => $vacancy,
                        'salary' => $salary,
                        'job_level' => $level,
                        'experience' => $exp,
                        'company_name' => $c['company_name'],
                        'province' => $c['province'],
                        'district' => $c['district'],
                        'wards' => $c['wards'],
                        'location_detail' => $c['address'],
                        'company_website' => $c['website'],
                        'expiration_date' => $now->copy()->addDays(45 + (($cIdx * 3 + $jIdx * 7) % 60))->toDateString(),
                        'status' => 1,
                        'isFeatured' => $featured,
                        'allow_no_cv' => $exp === '0' ? 1 : 0,
                        'description' => "<p><strong>{$c['company_name']}</strong> đang tìm kiếm ứng viên tài năng cho vị trí <strong>{$title}</strong> làm việc tại {$c['province']}.</p>"
                            . "<ul>"
                            . "<li>Tham gia trực tiếp vào các dự án trọng điểm thuộc {$dept} của doanh nghiệp.</li>"
                            . "<li>Phối hợp chặt chẽ cùng đội ngũ chuyên môn nhằm đảm bảo tiến độ, chất lượng và tiêu chuẩn dịch vụ.</li>"
                            . "<li>Đề xuất giải pháp cải tiến quy trình, nâng cao hiệu suất công việc hàng quý.</li>"
                            . "</ul>",
                        'responsibility' => "<ul>"
                            . "<li>Thực hiện đầy đủ nhiệm vụ chuyên môn của vị trí {$title} theo kế hoạch bộ phận.</li>"
                            . "<li>Báo cáo tiến độ định kỳ cho quản lý trực tiếp và phối hợp liên phòng ban hiệu quả.</li>"
                            . "<li>Tuân thủ quy định bảo mật thông tin, quy chuẩn chất lượng của {$c['company_name']}.</li>"
                            . "</ul>",
                        'qualifications' => "<ul>"
                            . "<li>Tốt nghiệp Cao đẳng/Đại học chuyên ngành liên quan tới lĩnh vực {$c['industry']}.</li>"
                            . "<li>Kinh nghiệm làm việc thực tế: " . ($exp === '0' ? 'Chấp nhận sinh viên mới ra trường, được đào tạo bài bản.' : "Từ {$exp} năm trở lên ở vị trí tương đương.") . "</li>"
                            . "<li>Kỹ năng giao tiếp, làm việc nhóm, tư duy giải quyết vấn đề và tinh thần trách nhiệm cao.</li>"
                            . "</ul>",
                        'benefits' => "<ul>"
                            . "<li>Thu nhập hấp dẫn: <strong>{$salary}</strong> + thưởng tháng 13, thưởng hiệu quả công việc.</li>"
                            . "<li>Đóng đầy đủ BHXH, BHYT, BHTN và gói bảo hiểm sức khỏe cao cấp cho nhân viên.</li>"
                            . "<li>Lộ trình thăng tiến rõ ràng, hỗ trợ đào tạo chuyên sâu và du lịch thường niên.</li>"
                            . "</ul>",
                        'keywords' => "{$title}, {$c['company_name']}, {$c['industry']}, {$c['province']}",
                        'created_at' => $now->copy()->subDays(($cIdx + $jIdx) % 14),
                    ]
                );
            }
        }
    }

    /**
     * Tạo riêng 1 Công ty (ntd.test100@topwork.vn / 12345678) -> 1 Công việc -> 120 Ứng viên + 120 CV trực tuyến cùng ứng tuyển!
     */
    private function seedDefense120ApplicantsScenario(string $passwordHash): void
    {
        $now = Carbon::now();

        // 1. Dedicated Load-Test Employer
        $employer = User::updateOrCreate(
            ['email' => 'ntd.test100@topwork.vn'],
            [
                'fullname' => 'Trưởng phòng Tuyển dụng VNTech',
                'password' => $passwordHash,
                'image' => 'logo_vntech_demo.png',
                'province' => 'Thành phố Hà Nội',
                'district' => 'Quận Cầu Giấy',
                'wards' => 'Phường Dịch Vọng Hậu',
                'location_detail' => 'Tầng 12, Tòa nhà VNTech Tower, Số 68 Duy Tân, Cầu Giấy, Hà Nội',
                'mobile' => '02473098888',
                'role' => 'employer',
                'status' => 1,
                'is_open_to_work' => 0,
                'email_verified_at' => $now,
            ]
        );

        Company::updateOrCreate(
            ['user_id' => $employer->id],
            [
                'company_name' => 'Công ty Cổ phần Công nghệ Số VNTech Solutions',
                'tax_code' => '0109887766',
                'company_website' => 'https://vntechsolutions.vn',
                'company_description' => 'VNTech Solutions là doanh nghiệp công nghệ chuyên phát triển hệ thống web quy mô lớn, nền tảng SaaS doanh nghiệp và giải pháp chuyển đổi số ứng dụng trí tuệ nhân tạo tại Hà Nội.',
                'company_size' => '200 - 500 nhân viên',
                'company_industry' => 'CNTT - Phần mềm',
            ]
        );

        // 2. Exactly 1 flagship job for this employer
        $job = Job::updateOrCreate(
            [
                'user_id' => $employer->id,
                'title' => 'Kỹ sư Phần mềm Fullstack (PHP / Laravel / VueJS)',
            ],
            [
                'career_id' => 13, // CNTT - Phần mềm
                'department' => 'Khối Công nghệ & IT',
                'job_type_id' => 1, // Toàn thời gian
                'vacancy' => 15,
                'salary' => '18.000.000 - 32.000.000 VNĐ',
                'job_level' => 'Chuyên viên',
                'experience' => '2',
                'company_name' => 'Công ty Cổ phần Công nghệ Số VNTech Solutions',
                'province' => 'Thành phố Hà Nội',
                'district' => 'Quận Cầu Giấy',
                'wards' => 'Phường Dịch Vọng Hậu',
                'location_detail' => 'Tầng 12, Tòa nhà VNTech Tower, Số 68 Duy Tân, Cầu Giấy, Hà Nội',
                'company_website' => 'https://vntechsolutions.vn',
                'expiration_date' => '2027-03-31',
                'status' => 1,
                'isFeatured' => 1,
                'allow_no_cv' => 0,
                'description' => '<p>Tham gia phát triển nền tảng SaaS quản trị doanh nghiệp và hệ thống tuyển dụng thông minh sử dụng <strong>PHP 8.2, Laravel 10, MySQL, Redis và Vue.js</strong>.</p>'
                    . '<ul><li>Thiết kế kiến trúc RESTful API, tối ưu truy vấn cơ sở dữ liệu MySQL quy mô lớn.</li>'
                    . '<li>Xây dựng giao diện hiện đại với Vue.js / Bootstrap 5, tích hợp WebSocket thời gian thực.</li>'
                    . '<li>Tham gia review code, viết unit test và triển khai hệ thống qua Docker / CI-CD.</li></ul>',
                'responsibility' => '<ul><li>Phát triển tính năng mới và tối ưu hiệu năng hệ thống backend Laravel.</li>'
                    . '<li>Phối hợp với Product Owner, QA và DevOps đảm bảo tiến độ Sprint.</li>'
                    . '<li>Đảm bảo bảo mật web (CSRF, XSS, SQL Injection, RBAC).</li></ul>',
                'qualifications' => '<ul><li>Có từ 2 năm kinh nghiệm lập trình PHP / Laravel và cơ sở dữ liệu MySQL.</li>'
                    . '<li>Thành thạo HTML5, CSS3, JavaScript (ES6+), Vue.js hoặc ReactJS.</li>'
                    . '<li>Có kinh nghiệm sử dụng Git, Docker, Redis, Queue và RESTful API là lợi thế lớn.</li>'
                    . '<li>Tư duy giải quyết vấn đề tốt, đọc hiểu tài liệu kỹ thuật tiếng Anh.</li></ul>',
                'benefits' => '<ul><li>Mức lương cạnh tranh 18 – 32 triệu VNĐ + thưởng tháng 13, thưởng dự án.</li>'
                    . '<li>Xét tăng lương 2 lần/năm, cấp MacBook Pro làm việc.</li>'
                    . '<li>BHXH full lương, khám sức khỏe định kỳ, teambuilding hàng năm.</li></ul>',
                'keywords' => 'PHP, Laravel, MySQL, VueJS, RESTful API, Docker, Redis, Fullstack, Git',
            ]
        );

        // 3. Generate 120 distinct realistic Vietnamese candidates + 120 rich CVs + 120 simultaneous applications
        $surnames = ['Nguyễn', 'Trần', 'Lê', 'Phạm', 'Hoàng', 'Huỳnh', 'Phan', 'Vũ', 'Võ', 'Đặng', 'Bùi', 'Đỗ', 'Hồ', 'Ngô', 'Dương', 'Lý'];
        $middleMale = ['Văn', 'Minh', 'Quang', 'Đức', 'Anh', 'Hoàng', 'Thành', 'Hữu', 'Công', 'Tuấn', 'Gia', 'Xuân'];
        $middleFemale = ['Thị', 'Ngọc', 'Thu', 'Thanh', 'Phương', 'Minh', 'Khánh', 'Hồng', 'Thùy', 'Bảo'];
        $givenMale = ['Hùng', 'Dũng', 'Tuấn', 'Kiên', 'Nam', 'Long', 'Phong', 'Đạt', 'Sơn', 'Tùng', 'Hiếu', 'Khoa', 'Cường', 'Việt', 'Hải', 'Quân', 'Bình', 'Thịnh', 'Khánh', 'Huy'];
        $givenFemale = ['Anh', 'Linh', 'Hương', 'Trang', 'Thảo', 'Hà', 'Ngân', 'Lan', 'Vy', 'Nhi', 'My', 'Phương', 'Yến', 'Ngọc', 'Mai', 'Dung', 'Huyền', 'Tâm'];

        $universities = [
            'Đại học Bách Khoa Hà Nội',
            'Đại học Công nghệ - ĐHQGHN',
            'Học viện Công nghệ Bưu chính Viễn thông',
            'Đại học Vinh',
            'Đại học FPT Hà Nội',
            'Đại học Công nghiệp Hà Nội',
            'Đại học Bách Khoa TP.HCM',
            'Đại học Khoa học Tự nhiên TP.HCM',
            'Đại học Bách Khoa Đà Nẵng',
            'Đại học Giao thông Vận tải',
        ];
        $provinces = ['Thành phố Hà Nội', 'Thành phố Hồ Chí Minh', 'Thành phố Đà Nẵng', 'Tỉnh Nghệ An', 'Thành phố Hải Phòng', 'Tỉnh Bắc Ninh'];
        $templates = ['modern', 'classic', 'minimal', 'creative', 'executive'];
        $colors = ['#00b14f', '#2563eb', '#0f766e', '#7c3aed', '#dc2626', '#1e293b'];

        $pastCompanies = [
            'Công ty Cổ phần Phần mềm MISA',
            'FPT Software',
            'Công ty Cổ phần Rikkeisoft',
            'Công ty TNHH Giải pháp Phần mềm VNPAY',
            'Công ty Cổ phần Công nghệ Sapo',
            'Công ty Cổ phần Base Enterprise',
            'Công ty TNHH KMS Technology',
            'Công ty Cổ phần Haravan',
            'Công ty Cổ phần Teko Việt Nam',
            'Công ty Cổ phần Công nghệ Intech',
        ];

        for ($i = 1; $i <= 120; $i++) {
            $isFemale = ($i % 3 === 0);
            $sur = $surnames[($i * 3) % count($surnames)];
            $mid = $isFemale
                ? $middleFemale[($i * 5) % count($middleFemale)]
                : $middleMale[($i * 7) % count($middleMale)];
            $giv = $isFemale
                ? $givenFemale[($i * 11) % count($givenFemale)]
                : $givenMale[($i * 13) % count($givenMale)];
            $fullName = "{$sur} {$mid} {$giv}";
            $email = sprintf('ungvien%03d@topwork.vn', $i);
            $phone = sprintf('09%08d', 12000000 + $i * 731);
            $province = $provinces[$i % count($provinces)];
            $uni = $universities[$i % count($universities)];
            $pastCo = $pastCompanies[$i % count($pastCompanies)];

            // Tiered realistic competency for convincing AI Match distribution:
            // 1..30: Tier 1 (84-96%), 31..70: Tier 2 (68-83%), 71..100: Tier 3 (48-67%), 101..120: Tier 4 (26-47%)
            if ($i <= 30) {
                $score = 84 + (($i * 7) % 13); // 84..96
                $matchLevel = 'Rất phù hợp';
                $candTitle = ($i % 2 === 0) ? 'Senior Fullstack Developer (PHP / Laravel / VueJS)' : 'Middle Backend Developer (PHP 8 / Laravel / MySQL)';
                $expYears = 3 + ($i % 4);
                $skills = [
                    ['name' => 'PHP 8.x / Laravel Framework', 'level' => '92'],
                    ['name' => 'MySQL / Query Optimization / Redis', 'level' => '88'],
                    ['name' => 'Vue.js / JavaScript ES6+ / Bootstrap 5', 'level' => '85'],
                    ['name' => 'RESTful API / WebSocket / Pusher', 'level' => '86'],
                    ['name' => 'Docker / Git / Linux CI-CD', 'level' => '80'],
                ];
                $strengths = [
                    "Kinh nghiệm {$expYears} năm thực chiến PHP/Laravel và tối ưu hệ thống MySQL vượt yêu cầu JD.",
                    'Thành thạo đầy đủ công nghệ cốt lõi: Laravel, MySQL, Vue.js, Redis, Docker và RESTful API.',
                    'Có kinh nghiệm xây dựng hệ thống nhiều người dùng và làm việc theo quy trình Agile/Scrum.',
                ];
                $missing = [
                    'Có thể trao đổi thêm về kinh nghiệm xử lý kiến trúc Microservices ở quy mô hàng triệu request.',
                ];
                $expData = [
                    [
                        'position' => $candTitle,
                        'company' => $pastCo,
                        'period' => '03/2023 - Hiện tại',
                        'description' => "• Phát triển và tối ưu hệ thống Core API bằng PHP 8.2, Laravel 10 và MySQL phục vụ hơn 80.000 người dùng.\n• Xây dựng giao diện quản trị SPA bằng Vue.js, tích hợp Redis Queue và WebSocket.\n• Review code, tối ưu chỉ mục SQL giảm 60% thời gian phản hồi trang.",
                    ],
                    [
                        'position' => 'Web Developer (PHP / MySQL)',
                        'company' => $pastCompanies[($i + 3) % count($pastCompanies)],
                        'period' => '06/2021 - 02/2023',
                        'description' => "• Tham gia xây dựng website thương mại điện tử và cổng quản lý khách hàng CRM.\n• Tích hợp thanh toán VietQR, VNPAY và đăng nhập Google OAuth 2.0.",
                    ],
                ];
            } elseif ($i <= 70) {
                $score = 68 + (($i * 5) % 16); // 68..83
                $matchLevel = 'Phù hợp tốt';
                $candTitle = ($i % 2 === 0) ? 'Junior Fullstack Web Developer (PHP / Laravel)' : 'Web Developer (Laravel / JavaScript / MySQL)';
                $expYears = 1 + ($i % 2);
                $skills = [
                    ['name' => 'PHP / Laravel MVC', 'level' => '80'],
                    ['name' => 'MySQL / Eloquent ORM', 'level' => '78'],
                    ['name' => 'HTML5 / CSS3 / Bootstrap 5 / JavaScript', 'level' => '82'],
                    ['name' => 'Git / GitHub / REST API', 'level' => '75'],
                ];
                $strengths = [
                    "Nắm vững nền tảng PHP, Laravel, MySQL và đã có {$expYears} năm kinh nghiệm dự án thực tế.",
                    'Thành thạo phát triển giao diện Responsive với Bootstrap 5 và JavaScript.',
                ];
                $missing = [
                    'Cần bổ sung thêm kinh nghiệm thực tế với Redis Cache, Docker và tối ưu truy vấn tải cao.',
                    'Kinh nghiệm Vue.js ở mức cơ bản, cần đào tạo thêm khi vào dự án lớn.',
                ];
                $expData = [
                    [
                        'position' => $candTitle,
                        'company' => $pastCo,
                        'period' => '05/2024 - Hiện tại',
                        'description' => "• Xây dựng các mô-đun quản lý sản phẩm, đơn hàng và báo cáo thống kê bằng Laravel & MySQL.\n• Thiết kế giao diện người dùng thân thiện trên di động với Bootstrap 5 và jQuery/Vue.",
                    ],
                ];
            } elseif ($i <= 100) {
                $score = 48 + (($i * 3) % 20); // 48..67
                $matchLevel = 'Tương đối phù hợp';
                $candTitle = ($i % 2 === 0) ? 'Fresher Backend Developer (Java / NodeJS)' : 'Thực tập sinh Lập trình Web (CNTT)';
                $expYears = 0;
                $skills = [
                    ['name' => 'Java / NodeJS / Cơ bản PHP', 'level' => '68'],
                    ['name' => 'SQL / MySQL cơ bản', 'level' => '70'],
                    ['name' => 'HTML / CSS / JavaScript', 'level' => '74'],
                    ['name' => 'Git cơ bản', 'level' => '65'],
                ];
                $strengths = [
                    'Đúng chuyên ngành Công nghệ thông tin, nền tảng lập trình hướng đối tượng và SQL tốt.',
                    'Tinh thần học hỏi nhanh, đã hoàn thành đồ án web thực tế tại trường.',
                ];
                $missing = [
                    'Chưa đạt mốc 2 năm kinh nghiệm thực tế theo yêu cầu của JD.',
                    'Cần bổ sung kỹ năng chuyên sâu về Laravel, Vue.js, Redis và Docker.',
                ];
                $expData = [
                    [
                        'position' => 'Thực tập sinh Phát triển Phần mềm',
                        'company' => $pastCo,
                        'period' => '06/2025 - 11/2025',
                        'description' => "• Tham gia hỗ trợ phát triển tính năng CRUD, kiểm thử API và sửa lỗi giao diện.\n• Học hỏi quy trình GitFlow và thiết kế cơ sở dữ liệu quan hệ.",
                    ],
                ];
            } else {
                $score = 26 + (($i * 7) % 22); // 26..47
                $matchLevel = 'Cần cân nhắc';
                $candTitle = ($i % 2 === 0) ? 'Manual Tester / QA Engineer' : 'Nhân viên IT Helpdesk / Hỗ trợ Kỹ thuật';
                $expYears = 1;
                $skills = [
                    ['name' => 'Kiểm thử phần mềm / Test Case', 'level' => '80'],
                    ['name' => 'Tin học văn phòng / SQL truy vấn cơ bản', 'level' => '72'],
                    ['name' => 'Hỗ trợ kỹ thuật hệ thống / Mạng LAN', 'level' => '78'],
                ];
                $strengths = [
                    'Có hiểu biết chung về quy trình phát triển phần mềm và môi trường CNTT.',
                ];
                $missing = [
                    'Hồ sơ thiên về kiểm thử / hỗ trợ kỹ thuật, chưa có kinh nghiệm lập trình PHP/Laravel.',
                    'Thiếu các kỹ năng bắt buộc của vị trí Fullstack: Laravel, Vue.js, RESTful API, Docker.',
                ];
                $expData = [
                    [
                        'position' => $candTitle,
                        'company' => $pastCo,
                        'period' => '01/2024 - Hiện tại',
                        'description' => "• Viết kịch bản kiểm thử chức năng, ghi nhận lỗi trên Jira và hỗ trợ vận hành hệ thống nội bộ.",
                    ],
                ];
            }

            $candUser = User::updateOrCreate(
                ['email' => $email],
                [
                    'fullname' => $fullName,
                    'password' => $passwordHash,
                    'province' => $province,
                    'mobile' => $phone,
                    'role' => 'user',
                    'status' => 1,
                    'is_open_to_work' => 1,
                    'email_verified_at' => $now,
                ]
            );

            $resume = Resume::updateOrCreate(
                ['user_id' => $candUser->id, 'title' => "CV {$fullName} - {$candTitle}"],
                [
                    'fullname' => $fullName,
                    'candidate_title' => $candTitle,
                    'email' => $email,
                    'phone' => $phone,
                    'birthday' => sprintf('%02d/%02d/%d', 1 + ($i % 28), 1 + ($i % 12), 1995 + ($i % 9)),
                    'gender' => $isFemale ? 'Nữ' : 'Nam',
                    'address' => $province,
                    'website' => 'https://github.com/uv' . sprintf('%03d', $i),
                    'theme_color' => $colors[$i % count($colors)],
                    'template' => $templates[$i % count($templates)],
                    'objective' => "Mong muốn ứng tuyển vị trí {$candTitle} tại môi trường chuyên nghiệp để phát huy kỹ năng lập trình, tối ưu hệ thống và đồng hành phát triển sản phẩm công nghệ chất lượng cao.",
                    'experience_data' => $expData,
                    'education_data' => [
                        [
                            'school' => $uni,
                            'major' => 'Công nghệ Thông tin - Kỹ thuật Phần mềm',
                            'period' => '2019 - 2023',
                            'description' => 'Tốt nghiệp loại Khá/Giỏi (GPA: ' . number_format(3.0 + (($i % 8) * 0.1), 1) . '/4.0).',
                        ],
                    ],
                    'skills_data' => $skills,
                    'projects_data' => [
                        [
                            'type' => 'project',
                            'name' => 'Hệ thống Quản lý Thương mại & Đặt lịch trực tuyến',
                            'role' => 'Fullstack Developer',
                            'period' => '01/2025 - 08/2025',
                            'description' => 'Thiết kế CSDL MySQL, xây dựng API RESTful và giao diện quản trị người dùng với tốc độ tải nhanh.',
                        ],
                    ],
                    'certifications_data' => [
                        [
                            'name' => 'Chứng chỉ Tiếng Anh TOEIC ' . (600 + ($i % 6) * 45),
                            'organization' => 'IIG Việt Nam',
                            'year' => '2024',
                        ],
                    ],
                    'is_default' => true,
                ]
            );

            // Realistic ATS status distribution across all 120 applications:
            // 1..10: status=3 (Trúng tuyển + Offer)
            // 11..26: status=2 (Mời phỏng vấn + Interview rounds)
            // 27..46: status=1 (Đã tiếp nhận)
            // 47..111: status=0 (Chờ duyệt — 65 hồ sơ mới nộp!)
            // 112..120: status=4 (Chưa phù hợp — 9 hồ sơ điểm thấp)
            if ($i <= 10) {
                $status = 3;
                $viewedAt = $now->copy()->subDays(5)->addMinutes($i * 15);
                $hrNote = 'Ứng viên xuất sắc, chuyên môn PHP/Laravel vững, pass cả 2 vòng phỏng vấn, đã gửi Offer.';
            } elseif ($i <= 26) {
                $status = 2;
                $viewedAt = $now->copy()->subDays(3)->addMinutes($i * 10);
                $hrNote = 'Hồ sơ khớp tốt kỹ năng Laravel & MySQL, đã đặt lịch phỏng vấn chuyên môn cùng Tech Lead.';
            } elseif ($i <= 46) {
                $status = 1;
                $viewedAt = $now->copy()->subDays(2)->addMinutes($i * 8);
                $hrNote = 'Đã xem CV, đang chuyển Trưởng phòng IT đánh giá để lên lịch phỏng vấn.';
            } elseif ($i <= 111) {
                $status = 0;
                $viewedAt = null;
                $hrNote = null;
            } else {
                $status = 4;
                $viewedAt = $now->copy()->subDays(1)->addMinutes($i * 5);
                $hrNote = 'Chưa đáp ứng yêu cầu kinh nghiệm lập trình PHP/Laravel thực tế của vị trí.';
            }

            $appliedAt = $now->copy()->subHours(120 - $i + 1);
            $aiData = [
                'score' => $score,
                'match_level' => $matchLevel,
                'strengths' => $strengths,
                'missing_skills' => $missing,
                'summary' => "Ứng viên {$fullName} đạt mức độ {$matchLevel} ({$score}%) với vị trí Kỹ sư Phần mềm Fullstack (PHP / Laravel / VueJS).",
                'source' => 'ai_analysis',
            ];

            $app = JobApplication::updateOrCreate(
                [
                    'job_id' => $job->id,
                    'user_id' => $candUser->id,
                ],
                [
                    'employer_id' => $employer->id,
                    'applied_date' => $appliedAt,
                    'viewed_at' => $viewedAt,
                    'ai_match_score' => $score,
                    'ai_match_data' => $aiData,
                    'cv_path' => 'online:' . $resume->id,
                    'resume_id' => $resume->id,
                    'cv_type' => 'online',
                    'cover_letter' => "Kính gửi Bộ phận Tuyển dụng VNTech Solutions, em là {$fullName}, rất ấn tượng với vị trí Kỹ sư Phần mềm Fullstack của công ty và mong muốn được đóng góp năng lực chuyên môn vào các dự án sắp tới.",
                    'hr_note' => $hrNote,
                    'status' => $status,
                ]
            );

            // Seed real Interview records for status 2 (Mời phỏng vấn) & status 3 (Trúng tuyển)
            if ($status === 2) {
                if ($i % 3 === 0) {
                    Interview::updateOrCreate(
                        ['job_application_id' => $app->id, 'round_number' => 1],
                        [
                            'round_name' => 'Vòng 1: Phỏng vấn Nhân sự & Sơ loại',
                            'result' => 'passed',
                            'interview_date' => $now->copy()->subDays(3)->setTime(10, 0),
                            'interview_type' => 'online',
                            'interview_location' => 'https://meet.google.com/vnt-v1-' . sprintf('%03d', $i),
                            'interview_contact' => 'Ms. Lan Anh (HR) - 02473098888',
                            'interview_notes' => 'Đạt yêu cầu vòng 1, mời tiếp vào vòng 2 chuyên môn.',
                            'candidate_response' => 'confirmed',
                            'responded_at' => $now->copy()->subDays(4),
                        ]
                    );
                    Interview::updateOrCreate(
                        ['job_application_id' => $app->id, 'round_number' => 2],
                        [
                            'round_name' => 'Vòng 2: Phỏng vấn Chuyên môn Kỹ thuật',
                            'result' => 'pending',
                            'interview_date' => $now->copy()->addDays(2 + ($i % 7))->setTime(9 + ($i % 6), 30),
                            'interview_type' => ($i % 2 === 0) ? 'online' : 'offline',
                            'interview_location' => ($i % 2 === 0)
                                ? 'https://meet.google.com/vnt-demo-' . sprintf('%03d', $i)
                                : 'Phòng họp Tầng 12, VNTech Tower, 68 Duy Tân, Cầu Giấy, Hà Nội',
                            'interview_contact' => 'Mr. Hoàng Tuấn (Tech Lead) - 02473098888',
                            'interview_notes' => 'Đánh giá kiến trúc Laravel, tối ưu truy vấn MySQL và giải bài toán thực tế.',
                            'candidate_response' => 'pending',
                            'responded_at' => null,
                        ]
                    );
                } else {
                    Interview::updateOrCreate(
                        ['job_application_id' => $app->id, 'round_number' => 1],
                        [
                            'round_name' => 'Vòng 1: Phỏng vấn Nhân sự & Kỹ thuật',
                            'result' => 'pending',
                            'interview_date' => $now->copy()->addDays(2 + ($i % 7))->setTime(9 + ($i % 6), 30),
                            'interview_type' => ($i % 2 === 0) ? 'online' : 'offline',
                            'interview_location' => ($i % 2 === 0)
                                ? 'https://meet.google.com/vnt-demo-' . sprintf('%03d', $i)
                                : 'Phòng họp Tầng 12, VNTech Tower, 68 Duy Tân, Cầu Giấy, Hà Nội',
                            'interview_contact' => 'Ms. Lan Anh (HR) - 02473098888',
                            'interview_notes' => 'Vui lòng chuẩn bị laptop cá nhân hoặc portfolio dự án đã thực hiện.',
                            'candidate_response' => 'confirmed',
                            'responded_at' => $now->copy()->subHours(6),
                        ]
                    );
                }
            } elseif ($status === 3) {
                Interview::updateOrCreate(
                    ['job_application_id' => $app->id, 'round_number' => 1],
                    [
                        'round_name' => 'Vòng 1: Phỏng vấn Chuyên môn & Văn hóa',
                        'result' => 'passed',
                        'evaluation_notes' => 'Nắm chắc Laravel, tối ưu truy vấn tốt, giao tiếp tự tin.',
                        'interview_date' => $now->copy()->subDays(4)->setTime(10, 0),
                        'interview_type' => 'offline',
                        'interview_location' => 'Phòng họp Tầng 12, VNTech Tower, 68 Duy Tân, Hà Nội',
                        'interview_contact' => 'Ms. Lan Anh (HR) - 02473098888',
                        'candidate_response' => 'confirmed',
                        'responded_at' => $now->copy()->subDays(5),
                    ]
                );

                JobOffer::updateOrCreate(
                    ['job_application_id' => $app->id],
                    [
                        'start_date' => $now->copy()->addDays(10 + $i)->setTime(8, 30),
                        'salary' => (22 + ($i % 8)) . '.000.000 VNĐ/tháng (Gross)',
                        'probation' => '2 tháng (85% lương chính thức)',
                        'location' => 'Tầng 12, VNTech Tower, 68 Duy Tân, Cầu Giấy, Hà Nội',
                        'contact' => 'Ms. Lan Anh (HR Manager) - 02473098888',
                        'notes' => 'Chào mừng gia nhập đội ngũ kỹ thuật VNTech Solutions!',
                        'candidate_response' => ($i <= 6) ? 'accepted' : 'pending',
                        'responded_at' => ($i <= 6) ? $now->copy()->subHours(12) : null,
                    ]
                );
            }
        }
    }

    /**
     * Tạo thêm 40 Ứng viên + 40 CV trực tuyến đa ngành cho Kho CV ("Tìm ứng viên")
     */
    private function seedMultiIndustryCandidates(string $passwordHash): void
    {
        $now = Carbon::now();
        $profiles = [
            ['Chuyên viên Digital Marketing & SEO', 'Đại học Kinh tế Quốc dân', ['Google Ads / Facebook Ads', 'SEO / Content Marketing', 'Google Analytics 4', 'Quản trị Fanpage']],
            ['Kế toán Tổng hợp & Thuế', 'Học viện Tài chính', ['MISA AMIS / FAST', 'Kê khai Thuế GTGT & TNDN', 'Lập Báo cáo Tài chính', 'Excel nâng cao']],
            ['Chuyên viên Quan hệ Khách hàng Ngân hàng', 'Học viện Ngân hàng', ['Thẩm định Tín dụng', 'Tư vấn Tài chính', 'Chăm sóc Khách hàng VIP', 'Đàm phán hợp đồng']],
            ['Chuyên viên Kinh doanh B2B (Sales Executive)', 'Đại học Thương mại', ['Tìm kiếm khách hàng B2B', 'CRM / Quản lý phễu bán hàng', 'Đàm phán & Chốt hợp đồng', 'Thuyết trình']],
            ['UI/UX Product Designer', 'Đại học Kiến trúc Hà Nội', ['Figma / Prototyping', 'Design System', 'User Research / Wireframe', 'Adobe Illustrator']],
            ['Chuyên viên Nhân sự & Tuyển dụng (HRBP)', 'Đại học Lao động - Xã hội', ['Tuyển dụng đa kênh', 'Luật Lao động & C&B', 'Đào tạo & Gắn kết nhân sự', 'Phỏng vấn hành vi']],
            ['Kỹ sư Xây dựng Dân dụng & BIM', 'Đại học Xây dựng Hà Nội', ['AutoCAD / Revit BIM', 'Quản lý tiến độ MS Project', 'Bóc tách khối lượng QS', 'Giám sát thi công']],
            ['Kỹ sư Cơ khí Tự động hóa', 'Đại học Bách Khoa TP.HCM', ['SolidWorks / AutoCAD', 'PLC Siemens / Mitsubishi', 'Bảo trì dây chuyền sản xuất', 'An toàn lao động']],
            ['Chuyên viên Xuất nhập khẩu & Logistics', 'Đại học Ngoại thương', ['Khai báo Hải quan VNACCS', 'Incoterms 2020 / L/C', 'Điều phối vận tải quốc tế', 'Tiếng Anh thương mại']],
            ['Dược sĩ Lâm sàng & Quản lý Nhà thuốc', 'Đại học Dược Hà Nội', ['Tư vấn sử dụng thuốc GPP', 'Quản lý kho dược GSP', 'Dược lý lâm sàng', 'Chăm sóc bệnh nhân']],
        ];

        $surnames = ['Nguyễn', 'Trần', 'Lê', 'Phạm', 'Hoàng', 'Vũ', 'Phan', 'Bùi', 'Đặng', 'Đỗ'];
        $names = ['Minh Thư', 'Quốc Bảo', 'Ngọc Diệp', 'Gia Huy', 'Phương Linh', 'Đức Anh', 'Thanh Hằng', 'Hoàng Nam', 'Khánh Vân', 'Tuấn Kiệt', 'Thu Trang', 'Quang Minh', 'Bảo Ngọc', 'Trung Kiên', 'Thùy Dương', 'Văn Khánh', 'Hồng Nhung', 'Anh Tuấn', 'Mỹ Linh', 'Thành Đạt'];
        $provinces = ['Thành phố Hà Nội', 'Thành phố Hồ Chí Minh', 'Thành phố Đà Nẵng', 'Tỉnh Nghệ An', 'Thành phố Hải Phòng'];
        $templates = ['modern', 'classic', 'minimal', 'creative', 'executive'];
        $colors = ['#00b14f', '#2563eb', '#0f766e', '#d97706', '#dc2626'];

        for ($k = 1; $k <= 40; $k++) {
            $idx = 120 + $k;
            $prof = $profiles[($k - 1) % count($profiles)];
            $fullName = $surnames[$k % count($surnames)] . ' ' . $names[$k % count($names)];
            $email = sprintf('ungvien%03d@topwork.vn', $idx);
            $phone = sprintf('03%08d', 55000000 + $k * 919);
            $province = $provinces[$k % count($provinces)];

            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'fullname' => $fullName,
                    'password' => $passwordHash,
                    'province' => $province,
                    'mobile' => $phone,
                    'role' => 'user',
                    'status' => 1,
                    'is_open_to_work' => 1,
                    'email_verified_at' => $now,
                ]
            );

            $skillsJson = array_map(fn($s, $si) => ['name' => $s, 'level' => (string) (90 - $si * 4)], $prof[2], array_keys($prof[2]));

            Resume::updateOrCreate(
                ['user_id' => $user->id, 'title' => "CV {$fullName} - {$prof[0]}"],
                [
                    'fullname' => $fullName,
                    'candidate_title' => $prof[0],
                    'email' => $email,
                    'phone' => $phone,
                    'birthday' => sprintf('%02d/%02d/%d', 1 + ($k % 28), 1 + ($k % 12), 1994 + ($k % 8)),
                    'gender' => ($k % 2 === 0) ? 'Nữ' : 'Nam',
                    'address' => $province,
                    'theme_color' => $colors[$k % count($colors)],
                    'template' => $templates[$k % count($templates)],
                    'objective' => "Có hơn " . (2 + ($k % 4)) . " năm kinh nghiệm trong lĩnh vực {$prof[0]}, mong muốn tìm kiếm môi trường chuyên nghiệp để đóng góp giá trị bền vững cho doanh nghiệp.",
                    'experience_data' => [
                        [
                            'position' => $prof[0],
                            'company' => 'Doanh nghiệp hàng đầu lĩnh vực ' . explode(' ', $prof[0])[0],
                            'period' => '04/2023 - Hiện tại',
                            'description' => "• Trực tiếp triển khai và tối ưu các mục tiêu KPI chuyên môn đạt 115% kế hoạch năm.\n• Phối hợp liên phòng ban và xây dựng quy trình chuẩn hóa công việc.",
                        ],
                    ],
                    'education_data' => [
                        [
                            'school' => $prof[1],
                            'major' => $prof[0],
                            'period' => '2018 - 2022',
                            'description' => 'Tốt nghiệp loại Giỏi.',
                        ],
                    ],
                    'skills_data' => $skillsJson,
                    'projects_data' => [],
                    'certifications_data' => [
                        ['name' => 'Chứng chỉ chuyên môn ngành & TOEIC 700+', 'organization' => 'Hiệp hội chuyên ngành', 'year' => '2024'],
                    ],
                    'is_default' => true,
                ]
            );
        }
    }
}
