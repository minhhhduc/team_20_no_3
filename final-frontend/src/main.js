// Nạp các HTML template rồi khởi tạo ứng dụng Vue.
async function startApp() {
    const templates = [
        ['app-template', './final-frontend/src/App.html'],
        ['app-header-template', './final-frontend/src/components/AppHeader.html'],
        ['avatar-image-template', './final-frontend/src/components/AvatarImage.html'],
        ['feedback-message-template', './final-frontend/src/components/FeedbackMessage.html'],
        ['form-field-template', './final-frontend/src/components/FormField.html'],
        ['home-view-template', './final-frontend/src/views/HomeView.html'],
        ['login-view-template', './final-frontend/src/views/auth/LoginView.html'],
        ['forgot-password-view-template', './final-frontend/src/views/auth/ForgotPasswordView.html'],
        ['register-view-template', './final-frontend/src/views/auth/RegisterView.html'],
        ['activation-view-template', './final-frontend/src/views/auth/ActivationView.html'],
        ['image-dialog-template', './final-frontend/src/components/ImageDialog.html'],
        ['pagination-bar-template', './final-frontend/src/components/PaginationBar.html'],
        ['users-view-template', './final-frontend/src/views/admin/UsersView.html'],
    ];

    try {
        for (const [id, path] of templates) {
            const response = await fetch(path, { cache: 'no-store' });
            if (!response.ok) {
                throw new Error('Không tải được giao diện. Vui lòng tải lại trang.');
            }
            const template = document.createElement('script');
            template.type = 'text/x-template';
            template.id = id;
            template.textContent = await response.text();
            document.body.append(template);
        }
        Vue.createApp(App).mount('#app');
    } catch (error) {
        document.getElementById('app').textContent = error.message || 'Không tải được giao diện. Vui lòng tải lại trang.';
    }
}

startApp();
