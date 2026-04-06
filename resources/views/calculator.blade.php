<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tính toán & Giải phương trình</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
        }
        .container {
            background: #ffffff;
            padding: 35px 45px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            width: 500px;
        }
        h2 {
            margin-top: 0;
            font-size: 26px;
            margin-bottom: 25px;
            text-align: center;
            color: #1a1a1a;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }
        .row .form-group {
            flex: 1;
            margin-bottom: 0;
        }
        label.lbl-title {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        input[type="text"] {
            width: 100%;
            padding: 12px 15px;
            background: #f8f9fa;
            border: 2px solid transparent;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        input[type="text"]:focus {
            border-color: #e73c7e;
            outline: none;
            background: #fff;
            box-shadow: 0 0 10px rgba(231, 60, 126, 0.2);
        }
        .error-msg {
            color: #e74c3c;
            font-size: 13px;
            font-weight: 600;
            display: block;
            margin-top: 6px;
        }
        .radio-group {
            margin-bottom: 25px;
            padding: 15px 20px;
            background: rgba(0, 0, 0, 0.03);
            border-radius: 12px;
            border: 1px solid rgba(0,0,0,0.05);
        }
        .radio-group b {
            display: block;
            margin-bottom: 12px;
            color: #222;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .radio-group label {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            font-size: 15px;
            cursor: pointer;
            color: #444;
            font-weight: 500;
            transition: color 0.2s;
        }
        .radio-group label:hover {
            color: #e73c7e;
        }
        .radio-group input[type="radio"] {
            margin-right: 10px;
            transform: scale(1.3);
            accent-color: #e73c7e;
        }
        .btn-group {
            display: flex;
            gap: 15px;
        }
        button[type="submit"] {
            flex: 2;
            padding: 12px 0;
            background: linear-gradient(45deg, #e73c7e, #ee7752);
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 15px rgba(231, 60, 126, 0.4);
        }
        button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(231, 60, 126, 0.6);
        }
        button[type="submit"]:active {
            transform: translateY(0);
        }
        .btn-reset {
            flex: 1;
            padding: 12px 0;
            background: #f1f3f5;
            border: 2px solid #e2e6ea;
            color: #495057;
            font-size: 16px;
            border-radius: 10px;
            font-weight: bold;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-reset:hover {
            background: #e2e6ea;
            color: #212529;
        }
        .result {
            margin-top: 25px;
            padding: 20px;
            background: linear-gradient(135deg, rgba(35, 166, 213, 0.1), rgba(35, 213, 171, 0.2));
            border-left: 5px solid #23d5ab;
            color: #0f5132;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
        }
        .result-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .result-item {
            background: rgba(255, 255, 255, 0.7);
            padding: 8px 10px;
            border-radius: 6px;
            text-align: center;
            border: 1px dashed rgba(35, 213, 171, 0.6);
            font-size: 14px;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Chương Trình Tính Toán</h2>
        
        <form action="/calculator" method="POST">
            @csrf 
            
            <div class="row">
                <div class="form-group">
                    <label class="lbl-title">Nhập số a: </label>
                    <input type="text" id="inputA" name="a" value="{{ old('a', $a ?? '') }}" placeholder="VD: 5" autofocus>
                    @error('a')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="lbl-title">Nhập số b: </label>
                    <input type="text" id="inputB" name="b" value="{{ old('b', $b ?? '') }}" placeholder="VD: 10">
                    @error('b')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="radio-group">
                <b>Chọn chức năng:</b>
                @error('operation')
                    <span class="error-msg" style="margin-left: 0; margin-bottom: 5px;">{{ $message }}</span>
                @enderror
                <label><input type="radio" name="operation" value="ptb1" {{ (old('operation', $operation ?? '') == 'ptb1') ? 'checked' : '' }}> Giải PT: $ax + b = 0$</label>
                <label><input type="radio" name="operation" value="calc" {{ (old('operation', $operation ?? '') == 'calc') ? 'checked' : '' }}> Bảng tính (Cộng, Trừ, Nhân, Chia)</label>
            </div>

            <div class="btn-group">
                <button type="submit">Tính</button>
                <button type="button" class="btn-reset" onclick="resetForm()">Reset</button>
            </div>
        </form>

        @if(isset($result))
            <div class="result">
                <div style="margin-bottom: 12px; color: #1a1a1a; text-transform: uppercase; font-size: 13px;">Kết quả tính toán:</div>
                @if(is_array($result))
                    <div class="result-grid">
                        @foreach($result as $res)
                            <div class="result-item">{{ $res }}</div>
                        @endforeach
                    </div>
                @else
                    {{ $result }}
                @endif
            </div>
        @endif
    </div>

    <script>
        function resetForm() {
            document.getElementById('inputA').value = '';
            document.getElementById('inputB').value = '';
            
            let radios = document.querySelectorAll('input[name="operation"]');
            radios.forEach(r => r.checked = false);
            
            let errors = document.querySelectorAll('.error-msg');
            errors.forEach(e => e.style.display = 'none');
            
            let resultDiv = document.querySelector('.result');
            if (resultDiv) resultDiv.style.display = 'none';
            
            document.getElementById('inputA').focus();
        }
    </script>
</body>
</html>