const LoginView = {
    components: { FormField, FeedbackMessage },
    // Khởi tạo biểu mẫu đăng nhập.
    data() {
        return {
            form: { login: '', password: '' },
            busy: false,
            message: '',
            errors: {},
        };
    },
    methods: {
        // Xác thực tài khoản rồi chuyển tới trang chủ.
        async submit() {
            if (this.busy) {
                return;
            }
            this.busy = true;
            this.message = '';
            this.errors = {};
            try {
                const { data } = await request('login', { method: 'POST', body: this.form });
                session.identity = data.identity;
                session.loginAt = data.login_at;
                this.form.password = '';
                location.hash = 'home';
            } catch (error) {
                this.message = error.message;
                this.errors = error.fields || {};
            } finally {
                this.busy = false;
            }
        },
    },
    template: '#login-view-template',
};
