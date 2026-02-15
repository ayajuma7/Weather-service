<!DOCTYPE html>
<html>
<head>
    <title>Weather Service - PHP</title>
    <meta charset="UTF-8">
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
            justify-content: center;
            align-items: center;
        }
        .container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 40px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .search-box {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
        }
        input {
            flex: 1;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            outline: none;
            transition: border-color 0.3s;
        }
        input:focus {
            border-color: #667eea;
        }
        button {
            padding: 15px 30px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover {
            background: #42b4f1;
        }
        .weather-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            border: 1px solid #e0e0e0;
        }
        .city-name {
            font-size: 28px;
            color: #333;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .temperature {
            font-size: 48px;
            color: #667eea;
            margin-bottom: 15px;
            font-weight: bold;
        }
        .condition {
            font-size: 20px;
            color: #666;
            margin-bottom: 15px;
            text-transform: capitalize;
        }
        .timestamp {
            color: #999;
            font-size: 14px;
            border-top: 1px solid #e0e0e0;
            padding-top: 15px;
        }
        .error {
            background: #fee;
            color: #c33;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            border: 1px solid #fcc;
        }
        .loading {
            text-align: center;
            color: #2e64c1;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1> Weather Service</h1>
        <div class="subtitle">تطبيق  لمعرفة الطقس في أي مدينة</div>
       
        <form method="GET" action="" class="search-box">
            <input type="text" name="city" placeholder="أدخل اسم المدينة (مثال: Gaza, London, Paris)"
                   value="<?php echo isset($_GET['city']) ? htmlspecialchars($_GET['city']) : 'Gaza'; ?>" required>
            <button type="submit">بحث</button>
        </form>

        <?php
        if (isset($_GET['city']) && !empty($_GET['city'])) {
            $city = urlencode($_GET['city']);
           
$api_key = "66bde197deaa371db0bf6ac8a471adda";



            $url = "https://api.openweathermap.org/data/2.5/weather?q={$city}&appid={$api_key}&units=metric";
           
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            $response = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
           
            if ($http_code == 200) {
                $data = json_decode($response, true);
               
                if ($data && $data['cod'] == 200) {
                    $city_name = $data['name'];
                    $temp = round($data['main']['temp']);
                    $condition = $data['weather'][0]['description'];
                    $icon = $data['weather'][0]['icon'];
                    $timestamp = date('Y-m-d H:i:s');
                    ?>
                   
                    <div class="weather-card">
                        <div class="city-name"><?php echo $city_name; ?></div>
                        <div class="temperature"><?php echo $temp; ?>°C</div>
                        <div class="condition"><?php echo ucfirst($condition); ?></div>
                        <div class="timestamp"> <?php echo $timestamp; ?></div>
                    </div>
                   
                    <?php
                } else {
                    echo '<div class="error">حدث خطأ في قراءة بيانات الطقس</div>';
                }
            } else {
                echo '<div class="error"> المدينة غير موجودة. تأكد من الاسم وحاول مرة أخرى</div>';
            }
        } else {
            ?>
            <div class="weather-card">
                <div style="text-align: center; color: #156de8; padding: 20px;">
                    <div style="font-size: 48px; margin-bottom: 20px;"></div>
                    <div style="font-size: 18px;">أدخل اسم المدينة لعرض الطقس</div>
                </div>
            </div>
            <?php
        }
        ?>
       
        <div style="text-align: center; margin-top: 20px; color: #666; font-size: 12px;">
            <?php echo date('Y'); ?> - Weather Service PHP
        </div>
    </div>
</body>
</html>