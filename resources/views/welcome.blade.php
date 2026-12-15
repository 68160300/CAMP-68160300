<!DOCTYPE html>
<html lang="th">
<head>

    <title>Workshop#HTML-FORM</title>
    <link rel="stylesheet" href="css/MyCSS.css"/>
</head>
<body>
    <style>
        h1 {
            color: rgb(24, 131, 29);
        }
    </style>

    <form action="#" method="post" enctype="multipart/form-data">
        <h1>Workshop#HTML-FORM</h1>

        <label for="name">ชื่อ </label>
        <input type="text" name="name" id="name" required><br><br>

        <label for="surname">สกุล </label>
        <input type="text" name="surname" id="surname" required><br><br>

        <label for="birthday">วัน/เดือน/ปี </label>
        <input type="date" name="birthday" id="birthday"><br><br>

        <label for="age">อายุ </label>
        <input type="number" name="age" id="age" min="1" max="120"><br><br>

        <span>เพศ</span><br><br>
        <input type="radio" name="gender" id="male" value="male">
        <label for="male">ชาย</label><br>
        <input type="radio" name="gender" id="female" value="female">
        <label for="female">หญิง</label><br><br>

        <label for="photo">รูปภาพ </label>
        <input type="file" name="photo" id="photo" accept="image/*"><br><br>

        <label for="address">ที่อยู่ </label><br><br>
        <textarea name="address" id="address" cols="30" rows="5"></textarea><br><br>

        <label for="color">สีที่ชอบ </label>
        <select name="color" id="color">
            <option value="red">แดง</option>
            <option value="green">เขียว</option>
            <option value="blue">น้ำเงิน</option>
        </select><br><br>

        <span>แนวเพลงที่ชอบ</span><br><br>
        <input type="checkbox" name="music[]" id="pop" value="pop">
        <label for="pop">เพลงป็อป</label><br>
        <input type="checkbox" name="music[]" id="rock" value="rock">
        <label for="rock">เพลงร็อค</label><br>
        <input type="checkbox" name="music[]" id="jazz" value="jazz">
        <label for="jazz">เพลงแจ๊ส</label><br><br>

        <!-- ยินยอมให้เก็บข้อมูล -->
        <input type="checkbox" name="agree" id="agree" value="Yes" required>
        <label for="agree"><strong>ยินยอมให้เก็บข้อมูล</strong></label><br><br>

        <!-- ปุ่มควบคุมฟอร์ม -->
        <button type="reset">Reset</button>
        <button type="submit">Submit</button>

    </form>

</body>
</html>
