<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Підписка на моніторинг</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <script src="/assets/js/jquery-3.7.1.min.js"></script>
    <script src="/assets/js/script.js"></script>
</head>
<body>
    <div class="form-box">
        <h2>Підписатись на моніторинг цін оголошенень</h2>
        <div id="message" class="message"></div>
        <label>URL оголошення:</label><br>
        <input type="url" name="url" placeholder="https://olx.ua/..." required><br><br>
        <label>Ваш email:</label><br>
        <input type="email" name="email" placeholder="user@gmail.com" required><br><br>
        <button type="submit" onclick="subscribe()">Підписатись</button>
    </div>
</body>
</html>