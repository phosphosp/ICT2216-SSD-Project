<?php
use Alimama\Models\Session;
?>
<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form onsubmit="submitChangePassword(event)" class="modal-content" id="changePasswordForm">
            <div class="modal-header">
                <h5 class="modal-title" id="changePasswordModalLabel">Change Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="user_id" id="user_id" value="<?= htmlspecialchars($user->getid()) ?>">
                <input type="hidden" name="csrf_token" id="cp_csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">
                <!-- Current Password -->
                <div class="mb-3">
                    <label for="currentPassword" class="form-label">Current Password</label>
                    <input type="password" name="current_password" id="currentPassword" class="form-control" required>
                </div>
                <!-- New Password -->
                <div class="mb-3">
                    <label for="newPassword" class="form-label">New Password</label>
                    <input type="password" name="new_password" id="newPassword" class="form-control" required>
                    <small class="form-text text-muted">
                        Must be at least <strong>8 characters</strong> and include at least 
                        <strong>1 uppercase</strong> and <strong>1 lowercase</strong> letter.
                    </small>
                </div>
                <!-- Confirm New Password -->
                <div class="mb-3">
                    <label for="confirmNewPassword" class="form-label">Confirm New Password</label>
                    <input type="password" name="confirm_new_password" id="confirmNewPassword" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Password</button>
            </div>
        </form>
    </div>
</div>
