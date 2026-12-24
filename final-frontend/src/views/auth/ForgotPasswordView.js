const ForgotPasswordView = {
    components: { FormField, FeedbackMessage },
    // Khởi tạo biểu mẫu yêu cầu cấp lại mật khẩu.
    data() {
        return {
            email: '',
            busy: false,
            message: '',
            failed: false,
            errors: {},
        };
    },
    methods: {
        // Gửi email tài khoản để ghi nhận yêu cầu cấp lại mật khẩu.
        async requestReset() {
            if (this.busy) {
                return;
            }
            this.busy = true;
            this.message = '';
            this.failed = false;
            this.errors = {};
            try {
                const result = await request('forgot_password', {
                    method: 'POST',
                    body: { email: this.email },
                });
                this.message = result.message;
            } catch (error) {
                this.failed = true;
                this.message = error.message;
                this.errors = error.fields || {};
            } finally {
                this.busy = false;
            }
        },
    },
    template: '#forgot-password-view-template',
};
