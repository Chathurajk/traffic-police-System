<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Fetch all notices
$query = "SELECT * FROM notices ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Notices - Admin Dashboard</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <style>
        :root {
            --dark-blue: #0A192F;
            --light-blue: #112240;
            --accent-blue: #64FFDA;
            --text-primary: #CCD6F6;
            --text-secondary: #8892B0;
            --danger: #FF5D5D;
            --success: #4CAF50;
            --warning: #FFA500;
            --border-radius: 12px;
            --transition: all 0.3s ease;
            --shadow: 0 10px 30px -10px rgba(2,12,27,0.7);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background-color: var(--dark-blue);
            color: var(--text-primary);
            line-height: 1.6;
            min-height: 100vh;
            padding-top: 80px;  /* Add padding for header space */
        }

        .main-container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .dashboard-header {
            margin-bottom: 3rem;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 2rem;
            align-items: center;
            background: var(--light-blue);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            border: 1px solid rgba(100,255,218,0.1);
            position: relative;
            overflow: hidden;
        }

        .header-content {
            padding: 3rem;
            text-align: left;
        }

        .header-action {
            padding: 3rem;
            background: rgba(100,255,218,0.02);
            border-left: 1px solid rgba(100,255,218,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .header-action::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 1px;
            height: 100%;
            background: linear-gradient(to bottom, transparent, var(--accent-blue), transparent);
            opacity: 0.3;
        }

        .dashboard-header h2 {
            font-size: 3.5rem;
            color: var(--accent-blue);
            margin-bottom: 1.5rem;
            display: inline-flex;
            align-items: center;
            gap: 1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            line-height: 1.2;
            position: relative;
        }

        .dashboard-header h2 i {
            font-size: 2.5rem;
            background: rgba(100,255,218,0.1);
            padding: 1rem;
            border-radius: 50%;
            color: var(--accent-blue);
            box-shadow: 0 0 20px rgba(100,255,218,0.2);
        }

        .dashboard-header p {
            color: var(--text-secondary);
            font-size: 1rem;
            max-width: 500px;
            line-height: 1.8;
            position: relative;
            padding-left: 1.5rem;
            border-left: 2px solid rgba(100,255,218,0.2);
        }

        .dashboard-header .btn-primary {
            padding: 1rem 2rem;
            font-size: 1rem;
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
            background: rgba(100,255,218,0.1);
            border: 1px solid var(--accent-blue);
            color: var(--accent-blue);
            border-radius: var(--border-radius);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .dashboard-header .btn-primary::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(100,255,218,0.2) 0%, transparent 50%);
            opacity: 0;
            transition: all 0.6s ease;
            transform: translate(-50%, -50%) rotate(45deg);
        }

        .dashboard-header .btn-primary:hover::after {
            opacity: 1;
            transform: translate(-50%, -50%) rotate(45deg) scale(1.5);
        }

        .dashboard-header .btn-primary i {
            font-size: 1.2rem;
            transition: transform 0.3s ease;
        }

        .dashboard-header .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(100,255,218,0.15);
        }

        .dashboard-header .btn-primary:hover i {
            transform: rotate(90deg);
        }

        .notices-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .notice-card {
            background: var(--light-blue);
            border-radius: var(--border-radius);
            padding: 2rem;
            border: 1px solid rgba(100,255,218,0.1);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .notice-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--accent-blue), transparent);
            opacity: 0;
            transition: var(--transition);
        }

        .notice-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow);
        }

        .notice-card:hover::before {
            opacity: 1;
        }

        .notice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(100,255,218,0.1);
        }

        .notice-title {
            color: var(--accent-blue);
            font-size: 1.3rem;
            font-weight: 600;
            margin-right: 1rem;
            line-height: 1.4;
        }

        .notice-actions {
            display: flex;
            gap: 0.8rem;
        }

        .notice-content {
            color: var(--text-secondary);
            margin-bottom: 1.5rem;
            font-size: 1rem;
            line-height: 1.8;
            max-height: 150px;
            overflow: hidden;
            position: relative;
            padding: 0.5rem;
        }

        .notice-content p {
            margin-bottom: 1rem;
        }

        .notice-content img {
            display: none;
        }

        .notice-content::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 80px;
            background: linear-gradient(transparent, var(--light-blue));
            pointer-events: none;
        }

        .notice-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.9rem;
            color: var(--text-secondary);
            margin-top: 1.5rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(100,255,218,0.1);
        }

        .notice-footer span {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
            padding: 1rem 2rem;
            border-radius: var(--border-radius);
            text-decoration: none;
            transition: var(--transition);
            font-weight: 500;
            cursor: pointer;
            border: none;
            font-size: 1rem;
            letter-spacing: 0.5px;
        }

        .btn-primary {
            background: rgba(100,255,218,0.1);
            color: var(--accent-blue);
            border: 1px solid var(--accent-blue);
        }

        .btn-primary:hover {
            background: rgba(100,255,218,0.2);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(100,255,218,0.1);
        }

        .btn-icon {
            padding: 0.8rem;
            font-size: 1.3rem;
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: var(--transition);
            background: rgba(100,255,218,0.05);
            border: 1px solid transparent;
            color: var(--text-secondary);
        }

        .btn-icon:hover {
            color: var(--accent-blue);
            transform: translateY(-2px);
            border-color: var(--accent-blue);
            background: rgba(100,255,218,0.1);
        }

        .btn-delete:hover {
            color: var(--danger);
            border-color: var(--danger);
            background: rgba(255,93,93,0.1);
        }

        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(10,25,47,0.9);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            backdrop-filter: blur(8px);
        }

        .modal-overlay.active {
            display: flex;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal-content {
            background: var(--light-blue);
            padding: 2.5rem;
            border-radius: var(--border-radius);
            max-width: 800px;
            width: 90%;
            position: relative;
            box-shadow: var(--shadow);
            border: 1px solid rgba(100,255,218,0.1);
            animation: slideIn 0.4s ease;
        }

        @keyframes slideIn {
            from {
                transform: translateY(-30px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(100,255,218,0.1);
        }

        .modal-title {
            color: var(--accent-blue);
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            letter-spacing: 0.5px;
        }

        .modal-close {
            background: none;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            font-size: 1.8rem;
            padding: 0.5rem;
            transition: var(--transition);
            border-radius: 50%;
        }

        .modal-close:hover {
            color: var(--danger);
            transform: rotate(90deg);
            background: rgba(255,93,93,0.1);
        }

        .form-group {
            margin-bottom: 2rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.8rem;
            color: var(--text-primary);
            font-size: 1.1rem;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 1rem 1.2rem;
            border: 1px solid rgba(100,255,218,0.1);
            border-radius: var(--border-radius);
            background: rgba(100,255,218,0.05);
            color: var(--text-primary);
            font-size: 1rem;
            transition: var(--transition);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 3px rgba(100,255,218,0.1);
        }

        .editor-container {
            height: 300px;
            margin-bottom: 1.5rem;
            border-radius: var(--border-radius);
            overflow: hidden;
        }

        .ql-toolbar {
            background: var(--dark-blue) !important;
            border-color: rgba(100,255,218,0.1) !important;
            border-top-left-radius: var(--border-radius);
            border-top-right-radius: var(--border-radius);
        }

        .ql-container {
            background: rgba(100,255,218,0.05);
            border-color: rgba(100,255,218,0.1) !important;
            color: var(--text-primary) !important;
            height: 250px !important;
            border-bottom-left-radius: var(--border-radius);
            border-bottom-right-radius: var(--border-radius);
        }

        .ql-editor {
            color: var(--text-primary) !important;
            font-size: 1rem;
            line-height: 1.8;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 2.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(100,255,218,0.1);
        }

        .btn-secondary {
            background: rgba(136,146,176,0.1);
            color: var(--text-secondary);
            border: 1px solid var(--text-secondary);
        }

        .btn-secondary:hover {
            background: rgba(136,146,176,0.2);
            transform: translateY(-2px);
        }

        .btn-danger {
            background: rgba(255,93,93,0.1);
            color: var(--danger);
            border: 1px solid var(--danger);
        }

        .btn-danger:hover {
            background: rgba(255,93,93,0.2);
            transform: translateY(-2px);
        }

        .success-message {
            background: rgba(76,175,80,0.1);
            color: var(--success);
            padding: 1rem 1.5rem;
            border-radius: var(--border-radius);
            margin-bottom: 2rem;
            border: 1px solid var(--success);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        @media (max-width: 968px) {
            .dashboard-header {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .header-content, .header-action {
                padding: 2rem;
                text-align: center;
            }

            .header-action {
                border-left: none;
                border-top: 1px solid rgba(100,255,218,0.1);
            }

            .header-action::before {
                width: 100%;
                height: 1px;
                top: 0;
                left: 0;
                background: linear-gradient(to right, transparent, var(--accent-blue), transparent);
            }

            .dashboard-header h2 {
                font-size: 2.5rem;
                justify-content: center;
            }

            .dashboard-header p {
                margin: 0 auto;
                padding: 1rem 0;
                border-left: none;
                border-top: 2px solid rgba(100,255,218,0.2);
            }
        }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>

    <div class="main-container">
        <div class="dashboard-header">
            <div class="header-content">
                <h2><i class='bx bxs-notification'></i>Manage Notices</h2>
                <p>Create and manage traffic regulations, penalty notices, and important announcements for road users</p>
            </div>
            <div class="header-action">
                <button class="btn btn-primary" onclick="showAddNoticeModal()">
                    <i class='bx bx-plus-circle'></i> Create New Notice
                </button>
            </div>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="success-message">
                <?php 
                    echo $_SESSION['success'];
                    unset($_SESSION['success']);
                ?>
            </div>
        <?php endif; ?>

        <div class="notices-grid">
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="notice-card">
                    <div class="notice-header">
                        <h3 class="notice-title"><?php echo htmlspecialchars($row['title']); ?></h3>
                        <div class="notice-actions">
                            <button class="btn-icon" onclick="editNotice(<?php echo $row['id']; ?>)">
                                <i class='bx bxs-edit'></i>
                            </button>
                            <button class="btn-icon btn-delete" onclick="deleteNotice(<?php echo $row['id']; ?>)">
                                <i class='bx bxs-trash'></i>
                            </button>
                        </div>
                    </div>
                    <div class="notice-content">
                        <?php 
                            $content = strip_tags($row['content'], '<p><br><ul><li>');
                            echo nl2br($content);
                        ?>
                    </div>
                    <div class="notice-footer">
                        <span><i class='bx bxs-calendar'></i> <?php echo date('M d, Y', strtotime($row['created_at'])); ?></span>
                        <span class="notice-category"><i class='bx bxs-category'></i> <?php echo ucfirst(htmlspecialchars($row['category'])); ?></span>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- Add/Edit Notice Modal -->
    <div class="modal-overlay" id="noticeModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="modalTitle">
                    <i class='bx bxs-plus-circle'></i> Add New Notice
                </h3>
                <button class="modal-close" onclick="closeModal('noticeModal')">
                    <i class='bx bx-x'></i>
                </button>
            </div>
            <form id="noticeForm" onsubmit="handleSubmit(event)">
                <input type="hidden" id="notice_id" name="notice_id">
                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" class="form-control" id="title" name="title" required>
                </div>
                <div class="form-group">
                    <label for="category">Category</label>
                    <select class="form-control" id="category" name="category" required>
                        <option value="">Select Category</option>
                        <option value="regulation">Traffic Regulation</option>
                        <option value="penalty">Penalty Notice</option>
                        <option value="announcement">General Announcement</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="content">Content</label>
                    <div id="editor" class="editor-container"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('noticeModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Notice</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal-overlay" id="deleteConfirmModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">
                    <i class='bx bxs-trash'></i> Confirm Delete
                </h3>
                <button class="modal-close" onclick="closeModal('deleteConfirmModal')">
                    <i class='bx bx-x'></i>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this notice? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeModal('deleteConfirmModal')">Cancel</button>
                <button class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>

    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <script>
        let quill = new Quill('#editor', {
            theme: 'snow',
            placeholder: 'Write your notice content here...',
            modules: {
                toolbar: [
                    ['bold', 'italic', 'underline', 'strike'],
                    ['blockquote', 'code-block'],
                    [{ 'header': 1 }, { 'header': 2 }],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    [{ 'script': 'sub'}, { 'script': 'super' }],
                    [{ 'indent': '-1'}, { 'indent': '+1' }],
                    [{ 'direction': 'rtl' }],
                    [{ 'size': ['small', false, 'large', 'huge'] }],
                    [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                    [{ 'color': [] }, { 'background': [] }],
                    [{ 'font': [] }],
                    [{ 'align': [] }],
                    ['clean']
                ]
            }
        });

        function showAddNoticeModal() {
            document.getElementById('modalTitle').innerHTML = '<i class="bx bxs-plus-circle"></i> Add New Notice';
            document.getElementById('notice_id').value = '';
            document.getElementById('title').value = '';
            document.getElementById('category').value = '';
            quill.root.innerHTML = '';
            document.getElementById('noticeModal').classList.add('active');
        }

        function editNotice(id) {
            // Fetch notice details and populate the form
            fetch(`get-notice.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('modalTitle').innerHTML = '<i class="bx bxs-edit"></i> Edit Notice';
                    document.getElementById('notice_id').value = data.id;
                    document.getElementById('title').value = data.title;
                    document.getElementById('category').value = data.category;
                    quill.root.innerHTML = data.content;
                    document.getElementById('noticeModal').classList.add('active');
                });
        }

        function deleteNotice(id) {
            document.getElementById('confirmDeleteBtn').onclick = function() {
                fetch('process-delete-notice.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        notice_id: id
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
                closeModal('deleteConfirmModal');
            };
            document.getElementById('deleteConfirmModal').classList.add('active');
        }

        function handleSubmit(event) {
            event.preventDefault();
            const formData = {
                id: document.getElementById('notice_id').value,
                title: document.getElementById('title').value,
                category: document.getElementById('category').value,
                content: quill.root.innerHTML
            };

            fetch('process-notice.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            });
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
        }

        // Close modals when clicking outside
        document.querySelectorAll('.modal-overlay').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('active');
                }
            });
        });

        // Close modals on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.modal-overlay').forEach(modal => {
                    modal.classList.remove('active');
                });
            }
        });
    </script>
</body>
</html> 