const RegisterView = {
    components: { FormField, FeedbackMessage },
    // Khởi tạo dữ liệu và các bước đăng ký.
    data() {
        return {
            form: {
                email: '',
                name: '',
                password: '',
                password_confirmation: '',
            },
            step: 1,
            busy: false,
            errors: {},
            message: '',
            avatar: null,
            preview: '',
        };
    },
    // Thu hồi đường dẫn ảnh xem trước khi rời trang.
    beforeUnmount() {
        if (this.preview) {
            URL.revokeObjectURL(this.preview);
        }
    },
    methods: {
        // Lưu ảnh đã chọn và tạo đường dẫn xem trước.
        chooseAvatar(event) {
            if (this.preview) {
                URL.revokeObjectURL(this.preview);
            }
            this.avatar = event.target.files[0] || null;
            this.preview = this.avatar ? URL.createObjectURL(this.avatar) : '';
        },
        // Kiểm tra dữ liệu trước bước xác nhận đăng ký.
        async confirm() {
            if (this.busy) {
                return;
            }
            this.busy = true;
            this.errors = {};
            this.message = '';
            try {
                if (this.avatar) {
                    const body = new FormData();
                    body.append('avatar', this.avatar);
                    await request('registration_avatar_preview', { method: 'POST', body });
                }
                await request('registration_preview', { method: 'POST', body: { ...this.form } });
                this.step = 2;
            } catch (error) {
                this.message = error.message;
                this.errors = error.fields || {};
            } finally {
                this.busy = false;
            }
        },
        // Gửi đăng ký và chuyển sang bước hoàn tất.
        async register() {
            if (this.busy) {
                return;
            }
            this.busy = true;
            this.message = '';
            try {
                const body = new FormData();
                if (this.avatar) {
                    body.append('avatar', this.avatar);
                }
                const result = await request('register', { method: 'POST', body });
                this.form.password = '';
                this.form.password_confirmation = '';
                this.message = result.message;
                this.step = 3;
            } catch (error) {
                this.message = error.message;
                this.errors = error.fields || {};
            } finally {
                this.busy = false;
            }
        },
        // Quay lại bước nhập thông tin đăng ký.
        edit() {
            this.step = 1;
            this.message = '';
        },
    },
    template: '#register-view-template',
};
