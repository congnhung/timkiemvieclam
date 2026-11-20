<?php

namespace Database\Seeders;

use App\Models\MbtiQuestion;
use Illuminate\Database\Seeder;

class MbtiQuestionSeeder extends Seeder
{
    public function run(): void
    {
        $questions = [
            // E vs I (4 câu)
            [
                'axis' => 'EI',
                'question' => 'Sau một tuần làm việc hoặc học tập căng thẳng, bạn nạp lại năng lượng bằng cách nào?',
                'option_a_text' => 'Gặp gỡ bạn bè, đi cà phê, tham gia hoạt động tập thể sôi nổi.',
                'option_a_value' => 'E',
                'option_b_text' => 'Ở một mình, đọc sách, nghe nhạc hoặc làm điều mình thích trong không gian yên tĩnh.',
                'option_b_value' => 'I',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'axis' => 'EI',
                'question' => 'Trong các buổi họp nhóm hay thuyết trình dự án, bạn thường:',
                'option_a_text' => 'Chủ động phát biểu ý kiến đầu tiên, thích trao đổi qua lại liên tục.',
                'option_a_value' => 'E',
                'option_b_text' => 'Lắng nghe, suy ngẫm kỹ lưỡng rồi mới trình bày quan điểm chốt lại.',
                'option_b_value' => 'I',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'axis' => 'EI',
                'question' => 'Khi bước vào một môi trường công ty mới, bạn sẽ:',
                'option_a_text' => 'Nhanh chóng làm quen, bắt chuyện với nhiều đồng nghiệp ở các phòng ban khác.',
                'option_a_value' => 'E',
                'option_b_text' => 'Quan sát trước và ưu tiên xây dựng mối quan hệ sâu sắc với vài đồng nghiệp gần gũi.',
                'option_b_value' => 'I',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'axis' => 'EI',
                'question' => 'Môi trường làm việc lý tưởng giúp bạn đạt hiệu suất cao nhất là:',
                'option_a_text' => 'Năng động, nhiều tương tác khách hàng / đối tác và thảo luận nhóm.',
                'option_a_value' => 'E',
                'option_b_text' => 'Tập trung chuyên sâu, ít bị gián đoạn để nghiên cứu và giải quyết bài toán độc lập.',
                'option_b_value' => 'I',
                'sort_order' => 4,
                'is_active' => true,
            ],

            // S vs N (4 câu)
            [
                'axis' => 'SN',
                'question' => 'Khi tiếp nhận một công việc hay dự án mới, bạn chú trọng điều gì trước tiên?',
                'option_a_text' => 'Số liệu thực tế, quy trình cụ thể, các bước triển khai rõ ràng từng phần.',
                'option_a_value' => 'S',
                'option_b_text' => 'Bức tranh tổng thể, tầm nhìn dài hạn và các ý tưởng đột phá mới mẻ.',
                'option_b_value' => 'N',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'axis' => 'SN',
                'question' => 'Bạn tin tưởng loại thông tin nào hơn khi ra quyết định công việc?',
                'option_a_text' => 'Kinh nghiệm thực tiễn đã được kiểm chứng và bằng chứng đo lường được.',
                'option_a_value' => 'S',
                'option_b_text' => 'Trực giác, xu hướng tương lai và các khả năng tiềm ẩn chưa ai khai phá.',
                'option_b_value' => 'N',
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'axis' => 'SN',
                'question' => 'Khi học một kỹ năng mới, bạn thấy dễ tiếp thu hơn khi:',
                'option_a_text' => 'Thực hành ngay theo hướng dẫn từng bước và ví dụ thực tế.',
                'option_a_value' => 'S',
                'option_b_text' => 'Hiểu bản chất lý thuyết, nguyên lý cốt lõi rồi tự sáng tạo cách áp dụng.',
                'option_b_value' => 'N',
                'sort_order' => 7,
                'is_active' => true,
            ],
            [
                'axis' => 'SN',
                'question' => 'Trong công việc hàng ngày, bạn thường được đồng nghiệp khen là người:',
                'option_a_text' => 'Cẩn thận, chỉn chu, bám sát chi tiết và ít khi sai sót.',
                'option_a_value' => 'S',
                'option_b_text' => 'Sáng tạo, nhiều ý tưởng mới và giỏi kết nối các vấn đề phức tạp.',
                'option_b_value' => 'N',
                'sort_order' => 8,
                'is_active' => true,
            ],

            // T vs F (4 câu)
            [
                'axis' => 'TF',
                'question' => 'Khi nhóm xảy ra bất đồng quan điểm về phương án làm việc, bạn ưu tiên:',
                'option_a_text' => 'Phân tích logic, chi phí – lợi ích và chọn phương án tối ưu nhất bất kể ai đề xuất.',
                'option_a_value' => 'T',
                'option_b_text' => 'Lắng nghe cảm xúc của mọi người để giữ hòa khí và tìm điểm dung hòa tốt nhất.',
                'option_b_value' => 'F',
                'sort_order' => 9,
                'is_active' => true,
            ],
            [
                'axis' => 'TF',
                'question' => 'Bạn thích nhận phản hồi (feedback) từ sếp theo kiểu nào?',
                'option_a_text' => 'Thẳng thắn, chỉ rõ điểm sai và số liệu cần cải thiện ngay.',
                'option_a_value' => 'T',
                'option_b_text' => 'Khéo léo, ghi nhận nỗ lực trước rồi góp ý nhẹ nhàng mang tính động viên.',
                'option_b_value' => 'F',
                'sort_order' => 10,
                'is_active' => true,
            ],
            [
                'axis' => 'TF',
                'question' => 'Điều gì khiến bạn tự hào nhất khi hoàn thành một dự án?',
                'option_a_text' => 'Giải quyết trọn vẹn bài toán khó và vượt chỉ tiêu KPI đề ra.',
                'option_a_value' => 'T',
                'option_b_text' => 'Mang lại giá trị tích cực cho khách hàng và gắn kết cả tập thể.',
                'option_b_value' => 'F',
                'sort_order' => 11,
                'is_active' => true,
            ],
            [
                'axis' => 'TF',
                'question' => 'Khi đánh giá một cơ hội nghề nghiệp, yếu tố quyết định với bạn là:',
                'option_a_text' => 'Mức lương thưởng minh bạch, lộ trình thăng tiến và bài toán chuyên môn xứng tầm.',
                'option_a_value' => 'T',
                'option_b_text' => 'Văn hóa doanh nghiệp tử tế, đồng nghiệp thân thiện và công việc có ý nghĩa xã hội.',
                'option_b_value' => 'F',
                'sort_order' => 12,
                'is_active' => true,
            ],

            // J vs P (4 câu)
            [
                'axis' => 'JP',
                'question' => 'Phong cách quản lý deadline và lịch trình của bạn là:',
                'option_a_text' => 'Lập kế hoạch chi tiết từ sớm và cố gắng hoàn thành trước hạn để yên tâm.',
                'option_a_value' => 'J',
                'option_b_text' => 'Linh hoạt điều chỉnh theo tình huống và thường bùng nổ năng lượng sát deadline.',
                'option_b_value' => 'P',
                'sort_order' => 13,
                'is_active' => true,
            ],
            [
                'axis' => 'JP',
                'question' => 'Khi kế hoạch công việc đột ngột thay đổi vào phút chót, bạn cảm thấy:',
                'option_a_text' => 'Khá khó chịu vì phá vỡ lịch trình đã sắp xếp khoa học từ trước.',
                'option_a_value' => 'J',
                'option_b_text' => 'Thoải mái ứng biến, coi đó là thử thách thú vị để tìm hướng đi mới.',
                'option_b_value' => 'P',
                'sort_order' => 14,
                'is_active' => true,
            ],
            [
                'axis' => 'JP',
                'question' => 'Không gian làm việc / bàn máy tính của bạn thường trông như thế nào?',
                'option_a_text' => 'Ngăn nắp, thư mục phân loại rõ ràng, có danh sách to-do list mỗi ngày.',
                'option_a_value' => 'J',
                'option_b_text' => 'Hơi ngẫu hứng nhưng bạn vẫn biết chính xác thứ mình cần nằm ở đâu.',
                'option_b_value' => 'P',
                'sort_order' => 15,
                'is_active' => true,
            ],
            [
                'axis' => 'JP',
                'question' => 'Bạn thích mô tả công việc (JD) có tính chất như thế nào?',
                'option_a_text' => 'Rõ ràng mục tiêu, tiêu chuẩn đánh giá cụ thể và quy trình bài bản.',
                'option_a_value' => 'J',
                'option_b_text' => 'Đa dạng nhiệm vụ, tự do sáng tạo và không bị gò bó khuôn mẫu.',
                'option_b_value' => 'P',
                'sort_order' => 16,
                'is_active' => true,
            ],
        ];

        foreach ($questions as $q) {
            MbtiQuestion::updateOrCreate(
                [
                    'axis' => $q['axis'],
                    'question' => $q['question'],
                ],
                $q
            );
        }
    }
}
