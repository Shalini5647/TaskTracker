<!DOCTYPE html>
<html>
<head>
    <title>Register - Task Tracker</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; margin: 0; padding: 0; }
        body { background: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .box { background: #fff; padding: 40px; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); width: 380px; }
        h2 { text-align: center; color: #333; margin-bottom: 25px; }
        input[type="text"], input[type="email"], input[type="password"] { width: 100%; padding: 12px; margin: 8px 0; border: 1px solid #ccc; border-radius: 6px; }
        button { width: 100%; padding: 12px; background: #28a745; color: #fff; border: none; border-radius: 6px; cursor: pointer; margin-top: 10px; font-size: 15px; }
        button:hover { background: #218838; }
        .alert { padding: 12px; border-radius: 6px; margin-bottom: 15px; display: none; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .alert-success { background: #d4edda; color: #155724; }
        a { display: block; text-align: center; margin-top: 15px; color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
<div class="box">
    <h2>Register</h2>
    <div id="alert" class="alert"></div>
    <form id="registerForm">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password (min 8 chars: uppercase, lowercase, number, symbol)" required minlength="8">
        <button type="submit">Register</button>
    </form>
    <a href="<?= base_url('index.php/auth/login') ?>">Already have an account? Login</a>
</div>

<script>
$('#registerForm').on('submit', function(e) {
    e.preventDefault();
    $.ajax({
        url: '<?= base_url("index.php/auth/storeUser") ?>',
        method: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function(resp) {
            if (resp.status === 'success') {
                window.location.href = '<?= base_url("index.php/auth/login") ?>';
            } else {
                showAlert(resp.message, 'error');
            }
        },
        error: function() { showAlert('Server error. Please try again.', 'error'); }
    });
});

function showAlert(msg, type) {
    var el = $('#alert').removeClass('alert-error alert-success');
    el.addClass('alert-' + type).html(msg).show();
}
</script>
</body>
</html>
