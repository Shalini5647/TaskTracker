<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Task Tracker</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; margin: 0; padding: 0; }
        body { background: #f4f6f9; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; background: #fff; padding: 18px 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .header h2 { color: #333; }
        .header .user-info { color: #666; font-size: 14px; }
        .header a { color: #dc3545; text-decoration: none; margin-left: 20px; font-weight: bold; }
        .card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .btn { padding: 10px 20px; background: #007bff; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; margin-bottom: 15px; }
        .btn:hover { background: #0056b3; }
        .btn-success { background: #28a745; }
        .btn-success:hover { background: #218838; }
        .btn-sm { padding: 5px 10px; font-size: 12px; margin: 2px; }
        table.dataTable { width: 100% !important; }
        .alert { padding: 12px; border-radius: 6px; margin-bottom: 15px; display: none; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .alert-success { background: #d4edda; color: #155724; }
        .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); justify-content: center; align-items: center; z-index: 1000; }
        .modal { background: #fff; padding: 25px; border-radius: 10px; width: 500px; max-width: 90%; max-height: 90vh; overflow-y: auto; }
        .modal h3 { margin-bottom: 20px; color: #333; }
        .modal label { display: block; margin: 12px 0 5px; font-weight: bold; color: #555; }
        .modal input, .modal textarea, .modal select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; }
        .modal textarea { resize: vertical; min-height: 80px; }
        .modal-actions { display: flex; gap: 10px; margin-top: 20px; }
        .close-btn { background: #6c757d; }
        .close-btn:hover { background: #545b62; }
    </style>
</head>
<body>

<div class="header">
    <h2>Task Management Dashboard</h2>
    <div>
        <span class="user-info">Welcome, <?= html_escape($user['name']) ?></span>
        <a href="<?= base_url('index.php/auth/logout') ?>">Logout</a>
    </div>
</div>

<div class="card">
    <button class="btn btn-success" onclick="openModal()">+ Add New Task</button>
    <div id="alert" class="alert"></div>
    <table id="tasksTable" class="display" style="width:100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Status</th>
                <th>Due Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<div id="taskModal" class="modal-overlay">
    <div class="modal">
        <h3 id="modalTitle">Add Task</h3>
        <form id="taskForm">
            <input type="hidden" name="id" id="taskId">
            <label>Title *</label>
            <input type="text" name="title" id="title" required>
            <label>Description</label>
            <textarea name="description" id="description"></textarea>
            <label>Status *</label>
            <select name="status" id="status" required>
                <option value="Pending">Pending</option>
                <option value="Completed">Completed</option>
            </select>
            <label>Due Date *</label>
            <input type="date" name="due_date" id="dueDate" min="<?= date('Y-m-d') ?>" required>
            <div class="modal-actions">
                <button type="submit" class="btn btn-success">Save</button>
                <button type="button" class="btn close-btn" onclick="closeModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
$(document).ready(function() {
    var table = $('#tasksTable').DataTable({
        processing: true,
        serverSide: false,
        searching: true,
        ajax: {
            url: '<?= base_url("index.php/dashboard/get_tasks") ?>',
            dataSrc: function(json) {
                if (json.status === 'success') {
                    return json.data;
                }
                return [];
            }
        },
        columns: [
            { data: 'id' },
            { data: 'title' },
            { data: 'description' },
            { data: 'status', render: function(d) {
                return d === 'Completed' ? '<span style="color:green;font-weight:bold">Completed</span>' : '<span style="color:orange;font-weight:bold">Pending</span>';
            }},
            { data: 'due_date' },
            { data: null, searchable: false, render: function(d) {
                return '<button class="btn btn-sm" onclick="editTask(' + d.id + ')">Edit</button>' +
                       '<button class="btn btn-sm btn-success" onclick="toggleStatus(' + d.id + ',\'' + (d.status === 'Completed' ? 'Pending' : 'Completed') + '\')">' + (d.status === 'Completed' ? 'Mark Pending' : 'Mark Complete') + '</button>' +
                       '<button class="btn btn-sm" style="background:#dc3545" onclick="deleteTask(' + d.id + ')">Delete</button>';
            }}
        ],
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
    });
});

function openModal(task) {
    if (task) {
        $('#modalTitle').text('Edit Task');
        $('#taskId').val(task.id);
        $('#title').val(task.title);
        $('#description').val(task.description);
        $('#status').val(task.status);
        $('#dueDate').val(task.due_date);
    } else {
        $('#modalTitle').text('Add Task');
        $('#taskForm')[0].reset();
        $('#taskId').val('');
    }
    $('#taskModal').css('display', 'flex');
}

function closeModal() {
    $('#taskModal').hide();
}

$('#taskForm').on('submit', function(e) {
    e.preventDefault();
    $.ajax({
        url: $('#taskId').val() ? '<?= base_url("index.php/dashboard/update_task/") ?>' + $('#taskId').val() : '<?= base_url("index.php/dashboard/add_task") ?>',
        method: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function(resp) {
            if (resp.status === 'success') {
                showAlert(resp.message, 'success');
                closeModal();
                $('#tasksTable').DataTable().ajax.reload();
            } else {
                showAlert(resp.message, 'error');
            }
        },
        error: function() { showAlert('Server error.', 'error'); }
    });
});

function editTask(id) {
    $.get('<?= base_url("index.php/dashboard/edit_task/") ?>' + id, function(resp) {
        if (resp.status === 'success') {
            openModal(resp.data);
        } else {
            alert(resp.message);
        }
    }, 'json');
}

function deleteTask(id) {
    if (!confirm('Are you sure you want to delete this task?')) return;
    $.post('<?= base_url("index.php/dashboard/delete_task/") ?>' + id, function(resp) {
        if (resp.status === 'success') {
            showAlert(resp.message, 'success');
            $('#tasksTable').DataTable().ajax.reload();
        } else {
            alert(resp.message);
        }
    }, 'json');
}

function toggleStatus(id, newStatus) {
    $.post('<?= base_url("index.php/dashboard/edit_task/") ?>' + id, function(resp) {
        if (resp.status === 'success') {
            openModal(Object.assign(resp.data, {status: newStatus}));
        }
    }, 'json');
}

function showAlert(msg, type) {
    var el = $('#alert').removeClass('alert-error alert-success');
    el.addClass('alert-' + type).text(msg).show();
    setTimeout(function() { el.fadeOut(); }, 5000);
}

$('#taskModal').on('click', function(e) {
    if ($(e.target).is('#taskModal')) closeModal();
});
</script>
</body>
</html>
