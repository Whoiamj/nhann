<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Nhập Thông Tin Sinh Viên</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .container {
      background: rgba(255, 255, 255, 0.95);
      max-width: 650px;
      width: 100%;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.3);
      animation: fadeIn 0.8s ease-out;
    }

    .header {
      background: linear-gradient(120deg, #4a90e2, #8e44ad);
      color: white;
      text-align: center;
      padding: 25px 20px;
      font-size: 1.6em;
      font-weight: 600;
    }

    .form-content {
      padding: 35px 40px;
    }

    fieldset {
      border: none;
      border-top: 3px solid #4a90e2;
      padding: 25px 0;
      margin-bottom: 20px;
    }

    legend {
      font-weight: bold;
      font-size: 1.4em;
      color: #4a90e2;
      padding: 0 15px;
    }

    .form-group {
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      flex-wrap: wrap;
    }

    label {
      width: 190px;
      font-weight: 600;
      color: #333;
    }

    input[type="text"],
    input[type="email"],
    input[type="date"],
    input[type="number"] {
      flex: 1;
      padding: 12px 15px;
      border: 2px solid #ddd;
      border-radius: 10px;
      font-size: 1em;
      transition: all 0.3s;
    }

    input[type="number"] {
      width: 120px;
    }

    input:focus {
      outline: none;
      border-color: #4a90e2;
      box-shadow: 0 0 0 4px rgba(74, 144, 226, 0.2);
    }

    .radio-group {
      display: flex;
      gap: 25px;
    }

    .radio-group input[type="radio"] {
      transform: scale(1.2);
      margin-right: 8px;
    }

    .radio-group label {
      width: auto;
      font-weight: normal;
      cursor: pointer;
      color: #555;
    }

    h1 {
      font-size: 1.5em;
      color: #333;
      margin: 30px 0 20px;
      text-align: center;
      position: relative;
    }

    h1::after {
      content: '';
      width: 80px;
      height: 4px;
      background: #4a90e2;
      display: block;
      margin: 10px auto 0;
      border-radius: 2px;
    }

    button {
      display: block;
      width: 250px;
      margin: 30px auto 10px;
      padding: 14px 20px;
      background: linear-gradient(120deg, #4a90e2, #8e44ad);
      color: white;
      border: none;
      border-radius: 50px;
      font-size: 1.2em;
      font-weight: bold;
      cursor: pointer;
      transition: all 0.4s;
      box-shadow: 0 8px 20px rgba(74, 144, 226, 0.4);
    }

    button:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 25px rgba(74, 144, 226, 0.5);
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to   { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="header">
      ĐĂNG KÝ THÔNG TIN SINH VIÊN
    </div>

    <div class="form-content">
      <form action="ketqua.php" method="post">

        <fieldset>
          <legend>Thông tin cá nhân</legend>

          <div class="form-group">
            <label for="hoten">Họ và tên:</label>
            <input required type="text" id="hoten" name="hoten" placeholder="Nguyễn Văn A">
          </div>

          <div class="form-group">
            <label for="email">Email:</label>
            <input required type="email" id="email" name="email" placeholder="example@gmail.com">
          </div>

          <div class="form-group">
            <label for="ngaysinh">Ngày sinh:</label>
            <input required type="date" id="ngaysinh" name="ngaysinh">
          </div>

          <div class="form-group">
            <label>Giới tính:</label>
            <div class="radio-group">
              <label><input type="radio" name="gioitinh" value="Nam" required> Nam</label>
              <label><input type="radio" name="gioitinh" value="Nữ"> Nữ</label>
            </div>
          </div>
        </fieldset>

        <h1>Nhập điểm các môn học (0 → 10)</h1>

        <div class="form-group">
          <label for="mon1">Lập trình cơ bản:</label>
          <input required type="number" id="mon1" name="mon1" min="0" max="10" step="0.1">
        </div>

        <div class="form-group">
          <label for="mon2">Kỹ thuật lập trình:</label>
          <input required type="number" id="mon2" name="mon2" min="0" max="10" step="0.1">
        </div>

        <div class="form-group">
          <label for="mon3">Cơ sở dữ liệu:</label>
          <input required type="number" id="mon3" name="mon3" min="0" max="10" step="0.1">
        </div>

        <button type="submit">GỬI THÔNG TIN</button>
      </form>
    </div>
  </div>

</body>
</html>