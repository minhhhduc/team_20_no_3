// Nạp các HTML template rồi khởi tạo ứng dụng Vue.
async function startApp() {
    const templates = [
        ['app-template', './frontend/src/App.html'],
        ['app-header-template', './frontend/src/components/AppHeader.html'],
        ['avatar-image-template', './frontend/src/components/AvatarImage.html'],
        ['feedback-message-template', './frontend/src/components/FeedbackMessage.html'],
        ['form-field-template', './frontend/src/components/FormField.html'],
        ['home-view-template', './frontend/src/views/HomeView.html'],
        ['login-view-template', './frontend/src/views/auth/LoginView.html'],
    ];

    try {
        for (const [id, path] of templates) {
            const response = await fetch(path);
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
