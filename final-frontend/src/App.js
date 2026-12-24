const App = {
    template: '#app-template',
    components: { AppHeader, FeedbackMessage, LoginView, ForgotPasswordView, HomeView, RegisterView, ActivationView, UsersView },
    // Khởi tạo phiên, điều hướng và trạng thái tải trang.
    data() {
        return {
            session,
            hash: location.hash.slice(1) || 'home',
            error: '',
            loading: true,
        };
    },
    computed: {
        // Đọc tên màn hình từ hash URL.
        route() {
            return this.hash.split('?')[0];
        },
        // Đọc token từ liên kết kích hoạt.
        token() {
            return new URLSearchParams(this.hash.split('?')[1] || '').get('token') || '';
        },
        // Chọn màn hình theo phiên và đường dẫn.
        screen() {
            if (this.route === 'activate') {
                return 'activate';
            }
            if (this.session.identity) {
                if (this.route === 'users' && this.session.identity.role === 'admin') {
                    return 'users';
                }
                return 'home';
            }
            if (this.route === 'forgot') {
                return 'forgot';
            }
            return this.route === 'register' ? 'register' : 'login';
        },
        // Chọn tiêu đề cho màn hình hiện tại.
        title() {
            return {
                home: 'TRANG CHỦ',
                login: 'ĐĂNG NHẬP',
                register: 'ĐĂNG KÝ TÀI KHOẢN',
                activate: 'KÍCH HOẠT EMAIL',
                forgot: 'QUÊN MẬT KHẨU',
                users: 'QUẢN LÝ USER',
            }[this.screen];
        },
    },
    methods: {
        // Cập nhật điều hướng khi hash URL thay đổi.
        readRoute() {
            this.hash = location.hash.slice(1) || 'home';
            this.error = '';
        },
        // Tải phiên đăng nhập từ máy chủ.
        async initialize() {
            this.loading = true;
            this.error = '';
            try {
                await loadSession();
            } catch (error) {
                this.error = error.message;
            } finally {
                this.loading = false;
            }
        },
    },
    // Đọc phiên và lắng nghe thay đổi đường dẫn.
    mounted() {
        window.addEventListener('hashchange', this.readRoute);
        this.initialize();
    },
    // Hủy lắng nghe khi đóng ứng dụng.
    beforeUnmount() {
        window.removeEventListener('hashchange', this.readRoute);
    },
};
