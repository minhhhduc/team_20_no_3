const LoginView = {
    components: { FormField, FeedbackMessage },
    props: { forgot: Boolean },
    // Khởi tạo biểu mẫu đăng nhập và quên mật khẩu.
    data() {
        return {
            form: {
                login: '',
                password: '',
                email: '',
            },
            busy: false,
            message: '',
            failed: false,
            errors: {},
        };
    },
    methods: {
        // Gửi đăng nhập hoặc yêu cầu cấp lại mật khẩu.
        async submit() {
            if (this.busy) {
                return;
            }
            this.busy = true;
            this.message = '';
            this.errors = {};
            this.failed = false;
            try {
                let action = 'login';
                let body = { login: this.form.login, password: this.form.password };
                if (this.forgot) {
                    action = 'forgot_password';
                    body = { email: this.form.email };
                }
                const result = await request(action, { method: 'POST', body });
                if (this.forgot) {
                    this.message = result.message;
                }
                else {
                    session.identity = result.data.identity;
                    session.loginAt = result.data.login_at;
                    this.form.password = '';
                    location.hash = 'home';
                }
            } catch (error) {
                this.failed = true;
                this.message = error.message;
                this.errors = error.fields || {};
            } finally {
                this.busy = false;
            }
        },
    },
    template: '#login-view-template',
};
