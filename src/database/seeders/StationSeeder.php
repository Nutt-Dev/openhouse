<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Station;

class StationSeeder extends Seeder
{
    public function run(): void
    {
        $stations = [
            [
                'station_code' => 'STATION 01',
                'fac_id' => '08', // คณะเทคโนโลยีสารสนเทศ
                'name' => 'ดาวเคราะห์ AI & Cyberverse',
                'category' => 'tech',
                'description' => 'ทดลองสร้างโมเดล AI ตรวจจับภาพ เวิร์กชอปเขียนโค้ดเกมเบื้องต้น และทดสอบแว่น VR จำลองโลกเสมือนจริง',
                'location' => 'อาคารปฏิบัติการคอมพิวเตอร์ ชั้น 1',
                'schedule_info' => '09:30 น. เปิดลงทะเบียน | 11:00 น. เวิร์กชอป AI | 13:30 น. ทดสอบ VR',
                'is_highlight' => false,
            ],
            [
                'station_code' => 'STATION 02',
                'fac_id' => '06', // คณะวิศวกรรมศาสตร์
                'name' => 'สถานีอวกาศหุ่นยนต์อัตโนมัติ',
                'category' => 'tech',
                'description' => 'ชมการแข่งขันหุ่นยนต์กู้ภัย บังคับแขนกลอุตสาหกรรม และพูดคุยกับทีมนักศึกษาแชมป์หุ่นยนต์ระดับประเทศ',
                'location' => 'ลานอเนกประสงค์ อาคารวิศวกรรม',
                'schedule_info' => '09:00 - 16:00 น. เปิดให้ทดลองบังคับหุ่นยนต์ตลอดวัน',
                'is_highlight' => false,
            ],
            [
                'station_code' => 'STATION 03',
                'fac_id' => '07', // คณะวิทยาศาสตร์
                'name' => 'ห้องแล็บสสารและดาราศาสตร์',
                'category' => 'science',
                'description' => 'ส่องกล้องโทรทรรศน์ดูจุดดับบนดวงอาทิตย์ ทดลองเคมีเรืองแสงในความมืด และสกัด DNA จากผลไม้ด้วยตนเอง',
                'location' => 'อาคารศูนย์วิทยาศาสตร์ ชั้น 2',
                'schedule_info' => '09:30 น. โชว์เคมีเรืองแสง | 11:00 น. ส่องกล้องดาราศาสตร์ | 13:30 น. สกัด DNA',
                'is_highlight' => false,
            ],
            [
                'station_code' => 'STATION 04',
                'fac_id' => '04', // คณะพาณิชยศาสตร์และการบัญชี
                'name' => 'ยานจำลองธุรกิจ Startup ยุคใหม่',
                'category' => 'business',
                'description' => 'จำลองการบริหารพอร์ตการลงทุน เกมวางแผนการตลาดดิจิทัล และออกบูธจำหน่ายสินค้าจริงจากนักศึกษา',
                'location' => 'อาคารเรียนรวม ชั้น 1 โซน A',
                'schedule_info' => '10:00 น. แข่งเกมจำลองการลงทุน | 13:00 น. เสวนาปั้นแบรนด์ | 14:30 น. Pitching',
                'is_highlight' => false,
            ],
            [
                'station_code' => 'STATION 05',
                'fac_id' => '10', // คณะอักษรศาสตร์
                'name' => 'จักรวาลภาษาและวัฒนธรรมโลก',
                'category' => 'business',
                'description' => 'ทดลองพากย์เสียงภาพยนตร์ 4 ภาษา ชงชาสไตล์ญี่ปุ่น และพูดคุยแลกเปลี่ยนประสบการณ์กับนักศึกษาต่างชาติ',
                'location' => 'อาคารมนุษยศาสตร์ ชั้น 1',
                'schedule_info' => '10:30 น. เวิร์กชอปพากย์เสียง | 13:30 น. พิธีชงชาญี่ปุ่น | 15:00 น. เกมตอบคำถาม',
                'is_highlight' => false,
            ],
            [
                'station_code' => 'MAIN STAGE',
                'fac_id' => null, // ส่วนกลางไม่สังกัดคณะ
                'name' => 'เวทีกลาง & แนะแนว TCAS 69',
                'category' => 'stage',
                'description' => 'เจาะลึกเกณฑ์การรับสมัคร TCAS ทุกรอบ เทคนิคทำ Portfolio ให้โดนใจกรรมการ และมินิคอนเสิร์ตจากชมรมดนตรี',
                'location' => 'หอประชุมใหญ่ ชั้น 1',
                'schedule_info' => '09:00 น. พิธีเปิดงาน | 10:30 น. เจาะลึก TCAS69 | 14:00 น. Talk Show | 15:30 น. คอนเสิร์ต',
                'is_highlight' => true,
            ],
        ];

        foreach ($stations as $station) {
            Station::updateOrCreate(['station_code' => $station['station_code']], $station);
        }
    }
}
