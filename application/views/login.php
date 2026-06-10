<!DOCTYPE html>
<html>
<head>
    <title>Login - Task Tracker</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; margin: 0; padding: 0; }
        body { background: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .box { background: #fff; padding: 40px; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); width: 380px; }
        h2 { text-align: center; color: #333; margin-bottom: 25px; }
        input[type="text"], input[type="email"], input[type="password"] { width: 100%; padding: 12px; margin: 8px 0; border: 1px solid #ccc; border-radius: 6px; }
        button { width: 100%; padding: 12px; background: #007bff; color: #fff; border: none; border-radius: 6px; cursor: pointer; margin-top: 10px; font-size: 15px; }
        button:hover { background: #0056b3; }
        .alert { padding: 12px; border-radius: 6px; margin-bottom: 15px; display: none; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .alert-success { background: #d4edda; color: #155724; }
        a { display: block; text-align: center; margin-top: 15px; color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
<div class="box">
    <h2>Login</h2>
    <div id="alert" class="alert"></div>
    <form id="loginForm">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
    <a href="<?= base_url('index.php/auth/register') ?>">Don't have an account? Register</a>
</div>

<script>
$('#loginForm').on('submit', function(e) {
    e.preventDefault();
    $.ajax({
        url: '<?= base_url("index.php/auth/checkLogin") ?>',
        method: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function(resp) {
            if (resp.status === 'success') {
                window.location.href = '<?= base_url("index.php/dashboard") ?>';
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
