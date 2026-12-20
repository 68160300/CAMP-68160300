<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop#HTML-FORM</title>
    <link rel="stylesheet" href="css/MyCSS.css">
</head>
<body>

    <!-- พื้นหลังคลื่นและปูประดับ -->
    <div class="beach-wave-bg"></div>

    <form action="#" method="post" enctype="multipart/form-data">
        <h1>Workshop#HTML-FORM</h1>

        <div class="field">
            <label for="name">ชื่อ</label>
            <input type="text" name="name" id="name" required>
        </div>

        <div class="field">
            <label for="surname">สกุล</label>
            <input type="text" name="surname" id="surname" required>
        </div>

        <div class="field">
            <label for="birthday">วัน/เดือน/ปี</label>
            <input type="date" name="birthday" id="birthday" min="1900-01-01" max="2026-12-31">
        </div>

        <div class="field">
            <label for="age">อายุ</label>
            <input type="number" name="age" id="age" min="1" max="120">
        </div>

        <div class="field">
            <span class="group-label">เพศ</span>
            <div class="option-group" role="group" aria-label="เพศ">
                <div class="option-item">
                    <input type="radio" name="gender" id="male" value="male">
                    <label for="male">ชาย</label>
                </div>
                <div class="option-item">
                    <input type="radio" name="gender" id="female" value="female">
                    <label for="female">หญิง</label>
                </div>
            </div>
        </div>

        <div class="field">
            <label for="photo">รูปภาพ</label>
            <input type="file" name="photo" id="photo" accept="image/*">
        </div>

        <div class="field">
            <label for="address">ที่อยู่</label>
            <textarea name="address" id="address" cols="30" rows="5"></textarea>
        </div>

        <div class="field">
            <label for="color">สีที่ชอบ</label>
            <select name="color" id="color">
                <option value="red">แดง</option>
                <option value="green">เขียว</option>
                <option value="blue">น้ำเงิน</option>
            </select>
        </div>

        <div class="field">
            <span class="group-label">แนวเพลงที่ชอบ</span>
            <div class="option-group" role="group" aria-label="แนวเพลงที่ชอบ">
                <div class="option-item">
                    <input type="checkbox" name="music[]" id="pop" value="pop">
                    <label for="pop">เพื่อชีวิต</label>
                </div>
                <div class="option-item">
                    <input type="checkbox" name="music[]" id="rock" value="rock">
                    <label for="rock">ลูกทุ่ง</label>
                </div>
                <div class="option-item">
                    <input type="checkbox" name="music[]" id="jazz" value="jazz">
                    <label for="jazz">อื่นๆ</label>
                </div>
            </div>
        </div>

        <!-- ยินยอมให้เก็บข้อมูล -->
        <div class="consent">
            <input type="checkbox" name="agree" id="agree" value="Yes" required>
            <label for="agree"><strong>ยินยอมให้เก็บข้อมูล</strong></label>
        </div>

        <!-- ปุ่มควบคุมฟอร์ม -->
        <div class="actions">
            <button type="reset">Reset</button>
            <button type="submit">Submit</button>
        </div>
    </form>

    <script>
        const birthdayInput = document.getElementById("birthday");
        if (birthdayInput && typeof birthdayInput.showPicker === "function") {
            birthdayInput.addEventListener("click", () => {
                try {
                    birthdayInput.showPicker();
                } catch (_) {}
            });
        }
    </script>

</body>
</html>
