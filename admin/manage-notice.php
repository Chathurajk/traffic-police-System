<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Get list of notices
$query = "SELECT * FROM notices ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

// Include header
include '../header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Notices - Admin Dashboard</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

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
        --border-radius: 8px;
        --transition: all 0.3s ease;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: var(--dark-blue);
        color: var(--text-primary);
        line-height: 1.6;
        min-height: 100vh;
        padding-top: 2rem;
    }

    .dashboard-container {
        max-width: 1400px;
        margin: 4rem auto 2rem;
        padding: 2rem;
        position: relative;
    }

    .dashboard-header {
        text-align: center;
        margin-bottom: 3rem;
        padding: 2.5rem;
        background: var(--light-blue);
        border-radius: var(--border-radius);
        box-shadow: 0 10px 30px -10px rgba(2,12,27,0.7);
        border: 1px solid rgba(100,255,218,0.1);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .dashboard-header h2 {
        font-size: 2.5rem;
        color: var(--accent-blue);
        margin-bottom: 0;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .header-actions {
        display: flex;
        gap: 1rem;
    }

    .btn-primary, .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.8rem 1.5rem;
        border-radius: var(--border-radius);
        text-decoration: none;
        transition: var(--transition);
        font-weight: 500;
        cursor: pointer;
        border: none;
    }

    .btn-primary {
        background: rgba(100,255,218,0.1);
        color: var(--accent-blue);
        border: 1px solid var(--accent-blue);
    }

    .btn-primary:hover {
        background: rgba(100,255,218,0.2);
        transform: translateY(-2px);
    }

    .btn-back {
        background: rgba(136,146,176,0.1);
        color: var(--text-secondary);
        border: 1px solid var(--text-secondary);
    }

    .btn-back:hover {
        background: rgba(136,146,176,0.2);
        transform: translateY(-2px);
    }

    .success-message, .error-messages {
        padding: 1rem;
        margin-bottom: 1.5rem;
        border-radius: var(--border-radius);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .success-message {
        background: rgba(76,175,80,0.1);
        color: var(--success);
        border: 1px solid var(--success);
    }

    .error-messages {
        background: rgba(255,93,93,0.1);
        color: var(--danger);
        border: 1px solid var(--danger);
    }

    .table-container {
        background: var(--light-blue);
        border-radius: var(--border-radius);
        padding: 2rem;
        box-shadow: 0 10px 30px -10px rgba(2,12,27,0.7);
        border: 1px solid rgba(100,255,218,0.1);
        overflow-x: auto;
        margin-top: 2rem;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 1rem;
    }

    .data-table th {
        background: rgba(100,255,218,0.1);
        color: var(--accent-blue);
        padding: 1.2rem 1rem;
        text-align: left;
        font-weight: 600;
        font-size: 1rem;
        white-space: nowrap;
    }

    .data-table td {
        padding: 1.2rem 1rem;
        border-bottom: 1px solid rgba(100,255,218,0.1);
        color: var(--text-secondary);
        font-size: 0.95rem;
    }

    .data-table tr:hover td {
        background: rgba(100,255,218,0.05);
        color: var(--text-primary);
    }

    .data-table th i,
    .data-table td i {
        margin-right: 0.5rem;
        font-size: 1.1rem;
        vertical-align: middle;
    }

    .data-table td i {
        color: var(--accent-blue);
    }

    .btn-edit, .btn-delete {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: var(--border-radius);
        font-size: 0.9rem;
        font-weight: 500;
        cursor: pointer;
        transition: var(--transition);
        border: 1px solid;
        margin-right: 0.5rem;
        background: none;
    }

    .btn-edit {
        color: var(--warning);
        border-color: var(--warning);
        background: rgba(255,165,0,0.1);
    }

    .btn-edit:hover {
        background: rgba(255,165,0,0.2);
        transform: translateY(-2px);
    }

    .btn-delete {
        color: var(--danger);
        border-color: var(--danger);
        background: rgba(255,93,93,0.1);
    }

    .btn-delete:hover {
        background: rgba(255,93,93,0.2);
        transform: translateY(-2px);
    }

    /* Modal/Popup Styles */
    .popup-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(10,25,47,0.85);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 1000;
        backdrop-filter: blur(5px);
        padding: 1rem;
    }

    .popup-overlay.active {
        display: flex;
        animation: fadeIn 0.2s ease;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    .popup-box {
        background: var(--light-blue);
        padding: 2.5rem;
        border-radius: var(--border-radius);
        max-width: 550px;
        width: 90%;
        position: relative;
        box-shadow: 0 10px 30px -10px rgba(2,12,27,0.7);
        border: 1px solid rgba(100,255,218,0.1);
        animation: slideIn 0.3s ease;
    }

    @keyframes slideIn {
        from {
            transform: translateY(-20px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .popup-icon {
        background: rgba(100,255,218,0.1);
        width: 70px;
        height: 70px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        box-shadow: 0 5px 15px rgba(100,255,218,0.2);
    }

    .popup-icon i {
        font-size: 2.2rem;
        color: var(--accent-blue);
    }

    .popup-title {
        text-align: center;
        color: var(--text-primary);
        font-size: 1.6rem;
        margin-bottom: 2rem;
        letter-spacing: 0.5px;
    }

    .popup-message {
        text-align: center;
        color: var(--text-secondary);
        margin-bottom: 2rem;
    }

    .popup-buttons {
        display: flex;
        justify-content: center;
        gap: 1rem;
        margin-top: 2rem;
    }

    .popup-btn {
        padding: 0.8rem 1.8rem;
        border-radius: var(--border-radius);
        font-weight: 500;
        cursor: pointer;
        transition: var(--transition);
        border: 1px solid;
        font-size: 1rem;
        min-width: 120px;
        letter-spacing: 0.5px;
    }

    .popup-btn-cancel {
        background: rgba(136,146,176,0.1);
        color: var(--text-secondary);
        border-color: var(--text-secondary);
    }

    .popup-btn-cancel:hover {
        background: rgba(136,146,176,0.2);
        transform: translateY(-2px);
    }

    .popup-btn-confirm {
        background: rgba(100,255,218,0.1);
        color: var(--accent-blue);
        border-color: var(--accent-blue);
    }

    .popup-btn-confirm:hover {
        background: rgba(100,255,218,0.2);
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(100,255,218,0.2);
    }

    .form-group {
        margin-bottom: 1.5rem;
        position: relative;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        color: var(--text-primary);
        font-weight: 500;
    }

    .input-with-icon,
    .textarea-with-icon,
    .select-with-icon {
        position: relative;
    }

    .form-group input, 
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 0.8rem 1rem;
        padding-right: 2.5rem;
        border: 1px solid rgba(100,255,218,0.1);
        border-radius: var(--border-radius);
        background: rgba(100,255,218,0.05);
        color: var(--text-primary);
        font-size: 1rem;
        transition: var(--transition);
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: var(--accent-blue);
        box-shadow: 0 0 0 2px rgba(100,255,218,0.1);
        background: rgba(100,255,218,0.1);
    }

    .form-group textarea {
        min-height: 120px;
        resize: vertical;
    }

    .input-with-icon i,
    .textarea-with-icon i,
    .select-with-icon i {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--accent-blue);
        font-size: 1.2rem;
        pointer-events: none;
    }
    
    .textarea-with-icon i {
        top: 1.5rem;
    }

    @media (max-width: 768px) {
        .dashboard-container {
            margin: 2rem auto 1rem;
            padding: 1rem;
        }

        .dashboard-header {
            padding: 1.5rem;
            flex-direction: column;
            text-align: center;
        }

        .dashboard-header h2 {
            font-size: 2rem;
            margin-bottom: 1rem;
            justify-content: center;
        }

        .header-actions {
            flex-direction: column;
            width: 100%;
        }

        .btn-primary, .btn-back {
            width: 100%;
            justify-content: center;
        }

        .table-container {
            padding: 1rem;
        }

        .data-table th, 
        .data-table td {
            padding: 1rem 0.8rem;
        }

        .popup-box {
            padding: 1.5rem;
            margin: 1rem;
        }
    }

    /* Category badges styling */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 500;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .status-badge.category-regulation {
        background: rgba(24,144,255,0.1);
        color: #1890ff;
        border: 1px solid #1890ff;
    }

    .status-badge.category-penalty {
        background: rgba(250,140,22,0.1);
        color: #fa8c16;
        border: 1px solid #fa8c16;
    }

    .status-badge.category-announcement {
        background: rgba(82,196,26,0.1);
        color: #52c41a;
        border: 1px solid #52c41a;
    }
</style>

<div class="dashboard-container">
    <div class="dashboard-header">
        <h2><i class='bx bxs-bell'></i> Manage Notices</h2>
        <div class="header-actions">
            <button class="btn-primary" onclick="showAddNoticePopup()">
                <i class='bx bx-plus'></i> Add New Notice
            </button>
            <a href="dashboard.php" class="btn-back">
                <i class='bx bx-arrow-back'></i> Back to Dashboard
            </a>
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

    <?php if (isset($_SESSION['error'])): ?>
        <div class="error-messages">
            <?php 
                echo $_SESSION['error'];
                unset($_SESSION['error']);
            ?>
        </div>
    <?php endif; ?>

    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Content</th>
                    <th>Created At</th>
                    <th>Category</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td><?php echo htmlspecialchars(substr($row['content'], 0, 100)) . '...'; ?></td>
                        <td><?php echo date('Y-m-d H:i', strtotime($row['created_at'])); ?></td>
                        <td>
                            <span class="status-badge category-<?php echo $row['category']; ?>">
                                <?php echo ucfirst($row['category']); ?>
                            </span>
                        </td>
                        <td>
                            <button class="btn-edit" onclick="showEditNoticePopup(<?php echo htmlspecialchars(json_encode($row)); ?>)">
                                <i class='bx bxs-edit'></i> Edit
                            </button>
                            <button class="btn-delete" onclick="confirmDeleteNotice(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['title']); ?>')">
                                <i class='bx bxs-trash'></i> Delete
                            </button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add/Edit Notice Popup -->
<div class="popup-overlay" id="notice-popup">
    <div class="popup-box">
        <div class="popup-icon">
            <i class='bx bxs-bell'></i>
        </div>
        <h3 class="popup-title" id="popup-title">Add New Notice</h3>
        <form id="notice-form" action="process-notice.php" method="POST" class="auth-form">
            <input type="hidden" id="notice_id" name="notice_id">
            <input type="hidden" id="action" name="action" value="add">
            
            <div class="form-group">
                <label for="title">Title</label>
                <div class="input-with-icon">
                    <input type="text" id="title" name="title" required>
                    <i class='bx bx-heading'></i>
                </div>
            </div>

            <div class="form-group">
                <label for="content">Content</label>
                <div class="textarea-with-icon">
                    <textarea id="content" name="content" required rows="5"></textarea>
                    <i class='bx bxs-detail'></i>
                </div>
            </div>

            <div class="form-group">
                <label for="category">Category</label>
                <div class="select-with-icon">
                    <select id="category" name="category" required>
                        <option value="regulation">Regulation</option>
                        <option value="penalty">Penalty</option>
                        <option value="announcement">Announcement</option>
                    </select>
                    <i class='bx bx-category'></i>
                </div>
            </div>

            <div class="popup-buttons">
                <button type="button" class="popup-btn popup-btn-cancel" onclick="closeNoticePopup()">Cancel</button>
                <button type="submit" class="popup-btn popup-btn-confirm">Save Notice</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Notice Confirmation Popup -->
<div class="popup-overlay" id="delete-notice-popup">
    <div class="popup-box">
        <div class="popup-icon">
            <i class='bx bxs-trash'></i>
        </div>
        <h3 class="popup-title">Confirm Deletion</h3>
        <p class="popup-message">Are you sure you want to delete notice "<span id="delete-notice-title"></span>"?</p>
        <div class="popup-buttons">
            <button class="popup-btn popup-btn-cancel" onclick="closeDeletePopup()">Cancel</button>
            <form id="delete-notice-form" action="process-notice.php" method="POST" style="display: inline;">
                <input type="hidden" id="delete_notice_id" name="notice_id">
                <input type="hidden" name="action" value="delete">
                <button type="submit" class="popup-btn popup-btn-confirm">Delete Notice</button>
            </form>
        </div>
    </div>
</div>

<script>
function showAddNoticePopup() {
    document.getElementById('popup-title').textContent = 'Add New Notice';
    document.getElementById('notice-form').reset();
    document.getElementById('action').value = 'add';
    document.getElementById('notice-popup').classList.add('active');
}

function showEditNoticePopup(notice) {
    document.getElementById('popup-title').textContent = 'Edit Notice';
    document.getElementById('notice_id').value = notice.id;
    document.getElementById('title').value = notice.title;
    document.getElementById('content').value = notice.content;
    document.getElementById('category').value = notice.category;
    document.getElementById('action').value = 'edit';
    document.getElementById('notice-popup').classList.add('active');
}

function closeNoticePopup() {
    document.getElementById('notice-popup').classList.remove('active');
}

function confirmDeleteNotice(noticeId, noticeTitle) {
    document.getElementById('delete_notice_id').value = noticeId;
    document.getElementById('delete-notice-title').textContent = noticeTitle;
    document.getElementById('delete-notice-popup').classList.add('active');
}

function closeDeletePopup() {
    document.getElementById('delete-notice-popup').classList.remove('active');
}

// Close popups when clicking outside
document.querySelectorAll('.popup-overlay').forEach(popup => {
    popup.addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.remove('active');
        }
    });
});

// Close popups on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.popup-overlay').forEach(popup => {
            popup.classList.remove('active');
        });
    }
});
</script>

<?php include '../footer.php'; ?>
</body>
</html> 