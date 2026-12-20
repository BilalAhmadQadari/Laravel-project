<!DOCTYPE html>
<html lang="ps" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>نوی محصول اضافه کړئ</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f5f9;
            color: #263247;
            padding: 40px 20px;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 27px;
            margin-bottom: 8px;
        }

        .header p {
            color: #7b8494;
        }

        .form-card {
            background: white;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(0,0,0,.06);
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 9px;
        }

        input, textarea, select {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #dce1e9;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
            background: #fff;
        }

        input:focus, textarea:focus, select:focus {
            border-color: #2563eb;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .image-preview {
            display: none;
            max-width: 180px;
            max-height: 160px;
            margin-top: 15px;
            border-radius: 10px;
            object-fit: cover;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        .alert {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            padding: 13px 25px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
        }

        .save-btn {
            background: #2563eb;
            color: white;
        }

        .save-btn:hover {
            background: #1d4ed8;
        }

        .cancel-btn {
            background: #e5e7eb;
            color: #374151;
        }

        @media(max-width: 600px) {
            .form-card {
                padding: 22px;
            }

            .buttons {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>نوی محصول اضافه کړئ</h1>
        <p>د خپل آنلاین پلورنځي لپاره نوی محصول ثبت کړئ.</p>
    </div>

    <div class="form-card">

        @if($errors->any())
            <div class="alert">
                مهرباني وکړئ ټولې تېروتنې اصلاح کړئ.
            </div>
        @endif

        <form method="POST"
              action="{{ route('admin.products.store') }}"
              enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label>د محصول نوم</label>
                <input type="text" name="name"
                       value="{{ old('name') }}"
                       placeholder="د محصول نوم ولیکئ">

                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>بیه</label>
                <input type="number" name="price"
                       step="0.01" min="0"
                       value="{{ old('price') }}"
                       placeholder="د محصول بیه">

                @error('price')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>د محصول کټګوري</label>

                <select name="category_id">
                    <option value="">کټګوري انتخاب کړئ</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                @error('category_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>د محصول توضیحات</label>

                <textarea name="description"
                          placeholder="د محصول په اړه معلومات ولیکئ...">{{ old('description') }}</textarea>

                @error('description')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>د محصول عکس</label>

                <input type="file"
                       name="image"
                       id="image"
                       accept="image/*">

                <img id="preview"
                     class="image-preview"
                     alt="Product preview">

                @error('image')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="buttons">
                <button type="submit" class="btn save-btn">
                    محصول ثبت کړئ
                </button>

                <a href="{{ route('admin.products.index') }}"
                   class="btn cancel-btn">
                    بېرته لاړ شئ
                </a>
            </div>

        </form>
    </div>
</div>

<script>
    document.getElementById('image').addEventListener('change', function(event) {
        const preview = document.getElementById('preview');
        const file = event.target.files[0];

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
        }
    });
</script>

</body>
</html>
