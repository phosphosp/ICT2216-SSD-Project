<?php
use Alimama\Models\Session;
?>
<div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="post" action="/deleteuser" class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="deleteAccountModalLabel">Confirm Account Deletion</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <p>Please enter your password to confirm account deletion:</p>
            <input type="hidden" name="user_id" value="<?= htmlspecialchars($user->getid()) ?>">
            <input type="hidden" name="csrf_token" id="ac_csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">
            <div class="mb-3">
            <label for="confirmPassword" class="form-label">Password</label>
            <input type="password" name="password" id="confirmPassword" class="form-control" required>
            </div>
            <p class="text-danger">This action cannot be undone.</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-danger">Delete My Account</button>
        </div>
        </form>
    </div>
</div>