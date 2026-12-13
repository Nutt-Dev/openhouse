document.addEventListener('DOMContentLoaded', function() {
    // 1. จับคู่ตัวแปรกับ Element ในหน้า HTML ด้วย id
    const participantSelect = document.getElementById('participant_type');
    const schoolSection = document.getElementById('school_section');

    // 2. เช็กก่อนว่าหน้าเว็บที่เปิดอยู่มี Element 2 ตัวนี้จริงไหม (ป้องกัน Error เวลาเปิดหน้าอื่น)
    if(participantSelect&&schoolSection){
        // 3. สั่งให้คอยดักฟังเหตุการณ์ 'change' (เมื่อผู้ใช้เปลี่ยนตัวเลือกใน Dropdown)
        participantSelect.addEventListener('change', function () {
            if (this.value === 'parent' || this.value === 'general') {
                schoolSection.style.display = 'none'; // สั่งซ่อนกล่องโรงเรียน
            } else {
                schoolSection.style.display = 'flex'; // สั่งแสดงกล่องโรงเรียน (ใช้ flex เพราะเป็น class="row")
            }
        });
    }
});